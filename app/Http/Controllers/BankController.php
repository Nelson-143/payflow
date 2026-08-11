<?php
// app/Http/Controllers/BankController.php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'swift_code' => 'nullable|string|max:50'
        ]);

        try {
            $bank = Bank::create([
                'uuid' => Str::uuid(),
                'account_id' => auth()->user()->account_id,
                'name' => $request->name,
                'code' => $request->code,
                'swift_code' => $request->swift_code,
                'is_active' => true
            ]);

            return response()->json([
                'success' => true,
                'bank' => [
                    'id' => $bank->id,
                    'name' => $bank->name
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }

    public function getList()
    {
        $banks = Bank::where('account_id', auth()->user()->account_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($banks);
    }
}
