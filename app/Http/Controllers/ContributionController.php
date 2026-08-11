<?php
// app/Http/Controllers/ContributionController.php

namespace App\Http\Controllers;

use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ContributionController extends Controller
{
    /**
     * Display a listing of contributions.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Contribution::where('account_id', $accountId);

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

        $contributions = $query->orderBy('priority_order')
            ->orderBy('name')
            ->paginate($request->get('perPage', 15));

        $stats = [
            'total' => Contribution::where('account_id', $accountId)->count(),
            'statutory' => Contribution::where('account_id', $accountId)->where('category', 'statutory')->count(),
            'active' => Contribution::where('account_id', $accountId)->where('is_active', true)->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('contributions.partials.table', compact('contributions', 'stats'))->render(),
                'pagination' => (string) $contributions->links(),
                'from' => $contributions->firstItem(),
                'to' => $contributions->lastItem(),
                'total' => $contributions->total()
            ]);
        }

        return view('contributions.index', compact('contributions', 'stats'));
    }

    /**
     * Show form to create contribution.
     */
    public function create()
    {
        return view('contributions.create');
    }

    /**
     * Store a new contribution.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:contributions,code,NULL,id,account_id,' . $accountId,
            'category' => 'required|in:statutory,pension,health,other',
            'calculation_type' => 'required|in:percentage,fixed',
            'calculation_base' => 'required_if:calculation_type,percentage,fixed|nullable|string',
            'percentage_value' => 'required_if:calculation_type,percentage|nullable|numeric|min:0|max:100',
            'fixed_value' => 'required_if:calculation_type,fixed|nullable|numeric|min:0',
            'has_cap' => 'nullable|boolean',
            'cap_amount' => 'nullable|numeric|min:0',
            'depends_on' => 'nullable|array',
            'applicability' => 'nullable|array',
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
        }

        DB::beginTransaction();

        try {
            $contribution = Contribution::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'category' => $request->category,
                'calculation_config' => $calculationConfig,
                'depends_on' => $request->depends_on,
                'applicability' => $request->applicability,
                'remittance_details' => $request->remittance_details,
                'priority_order' => $request->priority_order ?? 100,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('contributions.index')
                ->with('success', 'Contribution created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Show form to edit contribution.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $contribution = Contribution::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('contributions.edit', compact('contribution'));
    }

    /**
     * Update contribution.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $contribution = Contribution::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:contributions,code,' . $contribution->id . ',id,account_id,' . $accountId,
            'category' => 'required|in:statutory,pension,health,other',
            'calculation_type' => 'required|in:percentage,fixed',
            'calculation_base' => 'required_if:calculation_type,percentage,fixed|nullable|string',
            'percentage_value' => 'required_if:calculation_type,percentage|nullable|numeric|min:0|max:100',
            'fixed_value' => 'required_if:calculation_type,fixed|nullable|numeric|min:0',
            'has_cap' => 'nullable|boolean',
            'cap_amount' => 'nullable|numeric|min:0',
            'depends_on' => 'nullable|array',
            'applicability' => 'nullable|array',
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
        }

        DB::beginTransaction();

        try {
            $contribution->update([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'category' => $request->category,
                'calculation_config' => $calculationConfig,
                'depends_on' => $request->depends_on,
                'applicability' => $request->applicability,
                'remittance_details' => $request->remittance_details,
                'priority_order' => $request->priority_order ?? 100,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('contributions.index')
                ->with('success', 'Contribution updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Delete contribution.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $contribution = Contribution::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $contribution->delete();

            DB::commit();

            return redirect()
                ->route('contributions.index')
                ->with('success', 'Contribution deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Toggle contribution status.
     */
    public function toggleStatus($uuid)
    {
        $accountId = auth()->user()->account_id;

        $contribution = Contribution::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $contribution->update(['is_active' => !$contribution->is_active]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Contribution status updated successfully',
                'is_active' => $contribution->is_active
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
     * Get contributions list for dropdown.
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $contributions = Contribution::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('priority_order')
            ->get(['id', 'uuid', 'name', 'code', 'category']);

        return response()->json($contributions);
    }
}
