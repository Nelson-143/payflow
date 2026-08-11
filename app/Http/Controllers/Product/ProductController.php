<?php

namespace app\Http\Controllers\Product;

use app\Http\Controllers\Controller;
use app\Http\Requests\Product\StoreProductRequest;
use app\Http\Requests\Product\UpdateProductRequest;
use app\Models\Category;
use app\Models\Product;
use app\Models\Unit;
use app\Models\Supplier;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensure authentication
    }

    public function index()
    {
        // Temporarily remove pagination for debugging
        $products = Product::with(['category', 'unit', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->get();
    
        Log::debug('All products without pagination', [
            'count' => $products->count(),
            'items' => $products->pluck('id')
        ]);
    
        return view('products.index', ['products' => $products]);
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        $units = Unit::all();
        $suppliers = Supplier::all();

        return view('products.create', compact('categories', 'units', 'suppliers'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['uuid'] = Str::uuid();
        $data['user_id'] = auth()->id();
        $data['account_id'] = auth()->user()->account_id; // Set the account_id
        $data['slug'] = Str::slug($data['name']);
    
        // Handle image upload
        if ($request->hasFile('product_image')) {
            $data['product_image'] = app(\App\Services\AssetPool::class)->store($request->file('product_image'), (int) $data['account_id'], 'product-images');
        }
    
        // Handle expire date
        if ($request->has('expire_date_toggle') && $request->expire_date_toggle == 'on') {
            $data['expire_date'] = $request->expire_date;
        } else {
            $data['expire_date'] = null;
        }
    
        Product::create($data);
    
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show($uuid)
{
    $product = Product::with(['category', 'unit', 'supplier', 'user'])
                     ->where('uuid', $uuid)
                     ->firstOrFail();

    // Verify account access in middleware instead
    $this->authorize('view', $product);

    $barcode = (new BarcodeGeneratorHTML())->getBarcode($product->code, 'C128');
    return view('products.show', compact('product', 'barcode'));
}

    public function edit($uuid)
    {
        // Get the logged-in user's account_id
        $accountId = auth()->user()->account_id;

        // Ensure the product belongs to the logged-in user's account
        $product = Product::where('uuid', $uuid)
                            ->where('account_id', $accountId)
                            ->firstOrFail();

        $categories = Category::all();
        $units = Unit::all();
        $suppliers = Supplier::all();

        return view('products.edit', compact('product', 'categories', 'units', 'suppliers'));
    }

    public function update(UpdateProductRequest $request, $uuid)
{
    $accountId = auth()->user()->account_id;
    $product = Product::where('uuid', $uuid)
                        ->where('account_id', $accountId)
                        ->firstOrFail();

    $data = $request->validated();
    $data['slug'] = Str::slug($data['name']);
    $data['account_id'] = auth()->user()->account_id;

    // Handle image upload
    if ($request->hasFile('product_image')) {
        if ($product->product_image && str_starts_with($product->product_image, 'accounts/')) app(\App\Services\AssetPool::class)->delete($product->product_image);
        $data['product_image'] = app(\App\Services\AssetPool::class)->store($request->file('product_image'), (int) $accountId, 'product-images');
    } else {
        $data['product_image'] = $product->product_image;
    }

    // Handle expire date
    if ($request->has('expire_date_toggle') && $request->expire_date_toggle == 'on') {
        $data['expire_date'] = $request->expire_date;
    } else {
        $data['expire_date'] = null;
    }

    $product->update($data);

    return redirect()->route('products.index')->with('success', 'Product updated successfully.');
}

public function destroy($uuid)
{
    $accountId = auth()->user()->account_id;
    
    $product = Product::where('uuid', $uuid)
                     ->where('account_id', $accountId)
                     ->firstOrFail();

    // Remove image if exists
    if ($product->product_image && file_exists(public_path($product->product_image))) {
        unlink(public_path($product->product_image));
    }

    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
}
}
