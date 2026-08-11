<?php
// app/Http/Controllers/DeductionController.php

namespace App\Http\Controllers;

use App\Models\Deduction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DeductionController extends Controller
{
    /**
     * Display a listing of deductions.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Deduction::where('account_id', $accountId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $deductions = $query->orderBy('priority_order')
            ->orderBy('name')
            ->paginate($request->get('perPage', 15));

        $stats = [
            'total' => Deduction::where('account_id', $accountId)->count(),
            'statutory' => Deduction::where('account_id', $accountId)->where('category', 'statutory')->count(),
            'voluntary' => Deduction::where('account_id', $accountId)->where('category', 'voluntary')->count(),
            'active' => Deduction::where('account_id', $accountId)->where('is_active', true)->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('deductions.partials.table', compact('deductions', 'stats'))->render(),
                'pagination' => (string) $deductions->links(),
                'from' => $deductions->firstItem(),
                'to' => $deductions->lastItem(),
                'total' => $deductions->total()
            ]);
        }

        return view('deductions.index', compact('deductions', 'stats'));
    }

    /**
     * Show form to create deduction.
     */
    public function create()
    {
        return view('deductions.create');
    }

    /**
     * Store a new deduction.
     */
   public function store(Request $request)
{
    $accountId = auth()->user()->account_id;

    $request->validate([
        'name' => 'required|string|max:255',
        'code' => 'nullable|string|max:50|unique:deductions,code,NULL,id,account_id,' . $accountId,
        'category' => 'required|in:statutory,voluntary,loan,advance,penalty,other',
        'calculation_type' => 'required|in:percentage,fixed,progressive',
        'calculation_base' => 'required_if:calculation_type,percentage,fixed|nullable|string',
        'percentage_value' => 'required_if:calculation_type,percentage|nullable|numeric|min:0|max:100',
        'fixed_value' => 'required_if:calculation_type,fixed|nullable|numeric|min:0',
        'has_cap' => 'nullable|boolean',
        'cap_amount' => 'nullable|numeric|min:0',
        'progressive_brackets' => 'nullable|array',
        'depends_on' => 'nullable|array',
        'applicability' => 'nullable|array',
        'reduces_taxable_income' => 'boolean',
        'remittance_details' => 'nullable|array',
        'priority_order' => 'integer',
        'effective_from' => 'required|date',
        'effective_to' => 'nullable|date|after:effective_from'
    ]);

    // Build calculation_config based on calculation_type
    $calculationConfig = [];

    if ($request->calculation_type === 'percentage') {
        $calculationConfig = [
            'type' => 'percentage',
            'base' => $request->calculation_base,
            'value' => $request->percentage_value,
        ];
        if ($request->boolean('has_cap')) {
            $calculationConfig['cap'] = $request->cap_amount;
        }
    } elseif ($request->calculation_type === 'fixed') {
        $calculationConfig = [
            'type' => 'fixed',
            'base' => $request->calculation_base,
            'value' => $request->fixed_value,
        ];
    } elseif ($request->calculation_type === 'progressive') {
        $calculationConfig = [
            'type' => 'progressive',
            'base' => 'taxable_income',
            'brackets' => $request->progressive_brackets,
        ];
    }

    DB::beginTransaction();

    try {
        $deduction = Deduction::create([
            'uuid' => Str::uuid(),
            'account_id' => $accountId,
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'category' => $request->category,
            'calculation_config' => $calculationConfig,
            'depends_on' => $request->depends_on,
            'applicability' => $request->applicability,
            'reduces_taxable_income' => $request->boolean('reduces_taxable_income', false),
            'remittance_details' => $request->remittance_details,
            'priority_order' => $request->priority_order ?? 100,
            'effective_from' => $request->effective_from,
            'effective_to' => $request->effective_to,
            'is_active' => $request->boolean('is_active', true)
        ]);

        DB::commit();

        return redirect()
            ->route('deductions.index')
            ->with('success', 'Deduction created successfully');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()
            ->back()
            ->with('error', \App\Support\UserError::message($e))
            ->withInput();
    }
}

    /**
     * Show form to edit deduction.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $deduction = Deduction::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('deductions.edit', compact('deduction'));
    }

    /**
     * Update deduction.
     */
   public function update(Request $request, $uuid)
{
    $accountId = auth()->user()->account_id;

    $deduction = Deduction::where('account_id', $accountId)
        ->where('uuid', $uuid)
        ->firstOrFail();

    $request->validate([
        'name' => 'required|string|max:255',
        'code' => 'nullable|string|max:50|unique:deductions,code,' . $deduction->id . ',id,account_id,' . $accountId,
        'category' => 'required|in:statutory,voluntary,loan,advance,penalty,other',
        'calculation_type' => 'required|in:percentage,fixed,progressive',
        'calculation_base' => 'required_if:calculation_type,percentage,fixed|nullable|string',
        'percentage_value' => 'required_if:calculation_type,percentage|nullable|numeric|min:0|max:100',
        'fixed_value' => 'required_if:calculation_type,fixed|nullable|numeric|min:0',
        'has_cap' => 'nullable|boolean',
        'cap_amount' => 'nullable|numeric|min:0',
        'progressive_brackets' => 'nullable|array',
        'depends_on' => 'nullable|array',
        'applicability' => 'nullable|array',
        'reduces_taxable_income' => 'boolean',
        'remittance_details' => 'nullable|array',
        'priority_order' => 'integer',
        'effective_from' => 'required|date',
        'effective_to' => 'nullable|date|after:effective_from'
    ]);

    // Build calculation_config based on calculation_type
    $calculationConfig = [];

    if ($request->calculation_type === 'percentage') {
        $calculationConfig = [
            'type' => 'percentage',
            'base' => $request->calculation_base,
            'value' => $request->percentage_value,
        ];
        if ($request->boolean('has_cap')) {
            $calculationConfig['cap'] = $request->cap_amount;
        }
    } elseif ($request->calculation_type === 'fixed') {
        $calculationConfig = [
            'type' => 'fixed',
            'base' => $request->calculation_base,
            'value' => $request->fixed_value,
        ];
    } elseif ($request->calculation_type === 'progressive') {
        $calculationConfig = [
            'type' => 'progressive',
            'base' => 'taxable_income',
            'brackets' => $request->progressive_brackets,
        ];
    }

    DB::beginTransaction();

    try {
        $deduction->update([
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'category' => $request->category,
            'calculation_config' => $calculationConfig,
            'depends_on' => $request->depends_on,
            'applicability' => $request->applicability,
            'reduces_taxable_income' => $request->boolean('reduces_taxable_income', false),
            'remittance_details' => $request->remittance_details,
            'priority_order' => $request->priority_order ?? 100,
            'effective_from' => $request->effective_from,
            'effective_to' => $request->effective_to,
            'is_active' => $request->boolean('is_active', true)
        ]);

        DB::commit();

        return redirect()
            ->route('deductions.index')
            ->with('success', 'Deduction updated successfully');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()
            ->back()
            ->with('error', \App\Support\UserError::message($e))
            ->withInput();
    }
}

    /**
     * Delete deduction.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $deduction = Deduction::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Check if deduction is used in employee deductions
        if ($deduction->employeeDeductions()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete deduction that is assigned to employees. Deactivate it instead.');
        }

        DB::beginTransaction();

        try {
            $deduction->delete();

            DB::commit();

            return redirect()
                ->route('deductions.index')
                ->with('success', 'Deduction deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Toggle deduction status.
     */
    public function toggleStatus($uuid)
    {
        $accountId = auth()->user()->account_id;

        $deduction = Deduction::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $deduction->update(['is_active' => !$deduction->is_active]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Deduction status updated successfully',
                'is_active' => $deduction->is_active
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
     * Get deductions list for dropdown.
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $deductions = Deduction::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('priority_order')
            ->get(['id', 'uuid', 'name', 'code', 'category']);

        return response()->json($deductions);
    }
}
