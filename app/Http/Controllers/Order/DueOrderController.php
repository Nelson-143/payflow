<?php

namespace app\Http\Controllers\Order;

use app\Models\Customer;
use app\Models\Order;
use app\Models\OrderDetails;
use app\Models\Product;
use app\Models\User;
use app\Http\Controllers\Controller;
use app\Mail\StockAlert;
use Illuminate\Http\Request;

class DueOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('account_id', auth()->user()->account_id)
            ->where('due', '>', '0')
            ->latest()
            ->with('customer')
            ->get();

        return view('due.index', [
            'orders' => $orders
        ]);
    }

    public function show($orderUuid)
    {
        $order = $this->findOrder($orderUuid);
        $order->loadMissing(['customer', 'details']);

        return view('due.show', [
           'order' => $order
        ]);
    }

    public function edit($orderUuid)
    {
        $order = $this->findOrder($orderUuid);
        $order->loadMissing(['customer', 'details']);

        $customers = Customer::where('account_id', auth()->user()->account_id)
            ->select(['id', 'name'])
            ->get();

        return view('due.edit', [
            'order' => $order,
            'customers' => $customers
        ]);
    }

    public function update($orderUuid, Request $request)
    {
        $order = $this->findOrder($orderUuid);

        $rules = [
            'pay' => 'required|numeric'
        ];

        $validatedData = $request->validate($rules);

        $mainPay = $order->pay;
        $mainDue = $order->due;

        $paidDue = $mainDue - $validatedData['pay'];
        $paidPay = $mainPay + $validatedData['pay'];

        $order->update([
            'due' => $paidDue,
            'pay' => $paidPay
        ]);
        // no more due
        if ($paidDue == 0) {
            $order->update([
                'order_status' => 1
            ]);
            $products = OrderDetails::where('order_id', $order->id)->get();

            $stockAlertProducts = [];

            foreach ($products as $product) {
                $productEntity = Product::where('account_id', auth()->user()->account_id)
                    ->where('id', $product->product_id)
                    ->firstOrFail();
                $newQty = $productEntity->quantity - $product->quantity;
                if ($newQty < $productEntity->quantity_alert) {
                    $stockAlertProducts[] = $productEntity;
                }
                $productEntity->update(['quantity' => $newQty]);
            }

            if (count($stockAlertProducts) > 0) {
                $listAdmin = [];
                foreach (User::where('account_id', auth()->user()->account_id)->get(['email']) as $admin) {
                    $listAdmin [] = $admin->email;
                }
                Mail::to($listAdmin)->send(new StockAlert($stockAlertProducts));
            }
        }

        return redirect()
            ->route('due.index')
            ->with('success', 'Due amount has been updated!');
    }

    private function findOrder(string $orderUuid): Order
    {
        return Order::where('uuid', $orderUuid)
            ->where('account_id', auth()->user()->account_id)
            ->firstOrFail();
    }
}
