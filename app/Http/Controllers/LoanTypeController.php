<?php
// app/Http/Controllers/LoanTypeController.php

namespace App\Http\Controllers;

use App\Models\LoanType;
use App\Models\Deduction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class LoanTypeController extends Controller
{
    /**
     * Display a listing of loan types.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = LoanType::where('account_id', $accountId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $loanTypes = $query->orderBy('name')
            ->paginate($request->get('perPage', 15));

        // Get available deductions for dropdown
        $deductions = Deduction::where('account_id', $accountId)
            ->where('category', 'loan')
            ->active()
            ->get(['id', 'name', 'code']);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('loan-types.partials.table', compact('loanTypes'))->render(),
                'pagination' => (string) $loanTypes->links(),
                'from' => $loanTypes->firstItem(),
                'to' => $loanTypes->lastItem(),
                'total' => $loanTypes->total()
            ]);
        }

        return view('loan-types.index', compact('loanTypes', 'deductions'));
    }

    /**
     * Store a new loan type.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:loan_types,code,NULL,id,account_id,' . $accountId,
            'description' => 'nullable|string',
            'terms_config' => 'required|array',
            'deduction_id' => 'required|exists:deductions,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from'
        ]);

        DB::beginTransaction();

        try {
            $loanType = LoanType::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'terms_config' => $request->terms_config,
                'deduction_id' => $request->deduction_id,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Loan type created successfully',
                    'loan_type' => $loanType
                ]);
            }

            return redirect()
                ->route('loan-types.index')
                ->with('success', 'Loan type created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => \App\Support\UserError::message($e)
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Update a loan type.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $loanType = LoanType::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:loan_types,code,' . $loanType->id . ',id,account_id,' . $accountId,
            'description' => 'nullable|string',
            'terms_config' => 'required|array',
            'deduction_id' => 'required|exists:deductions,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from'
        ]);

        DB::beginTransaction();

        try {
            $loanType->update([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'terms_config' => $request->terms_config,
                'deduction_id' => $request->deduction_id,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Loan type updated successfully',
                    'loan_type' => $loanType
                ]);
            }

            return redirect()
                ->route('loan-types.index')
                ->with('success', 'Loan type updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => \App\Support\UserError::message($e)
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Delete a loan type.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loanType = LoanType::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Check if any loans use this type
        if ($loanType->loans()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete loan type that has active loans. Deactivate it instead."
            ], 422);
        }

        DB::beginTransaction();

        try {
            $loanType->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Loan type deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }

    /**
     * Get loan types list for dropdown.
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $loanTypes = LoanType::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'code']);

        return response()->json($loanTypes);
    }
}
