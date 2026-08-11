<?php
// app/Http/Controllers/SalaryComponentController.php

namespace App\Http\Controllers;

use App\Models\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SalaryComponentController extends Controller
{
    /**
     * Display a listing of salary components.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = SalaryComponent::where('account_id', $accountId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('component_type', $request->type);
        }

        $components = $query->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($request->get('perPage', 15));

        // Get counts by type
        $stats = [
            'total' => SalaryComponent::where('account_id', $accountId)->count(),
            'basic' => SalaryComponent::where('account_id', $accountId)->where('component_type', 'basic')->count(),
            'allowances' => SalaryComponent::where('account_id', $accountId)->where('component_type', 'allowance')->count(),
            'active' => SalaryComponent::where('account_id', $accountId)->where('is_active', true)->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('salary-components.partials.table', compact('components', 'stats'))->render(),
                'pagination' => (string) $components->links(),
                'from' => $components->firstItem(),
                'to' => $components->lastItem(),
                'total' => $components->total()
            ]);
        }

        return view('salary-components.index', compact('components', 'stats'));
    }

    /**
     * Show form to create salary component.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        // Check if basic salary already exists
        $hasBasic = SalaryComponent::where('account_id', $accountId)
            ->where('component_type', 'basic')
            ->where('is_active', true)
            ->exists();

        return view('salary-components.create', compact('hasBasic'));
    }

    /**
     * Store a new salary component.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:salary_components,code,NULL,id,account_id,' . $accountId,
            'component_type' => 'required|in:basic,allowance,other',
            'is_taxable' => 'boolean',
            'affects_nssf_base' => 'boolean',
            'is_mandatory' => 'boolean',
            'sort_order' => 'integer'
        ]);

        // Validate only one basic salary
        if ($request->component_type === 'basic') {
            $existingBasic = SalaryComponent::where('account_id', $accountId)
                ->where('component_type', 'basic')
                ->where('is_active', true)
                ->exists();

            if ($existingBasic) {
                return redirect()
                    ->back()
                    ->with('error', 'Only one Basic Salary component is allowed. Please deactivate the existing one first.')
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $component = SalaryComponent::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'component_type' => $request->component_type,
                'is_taxable' => $request->boolean('is_taxable', true),
                'affects_nssf_base' => $request->boolean('affects_nssf_base', true),
                'is_mandatory' => $request->boolean('is_mandatory', false),
                'sort_order' => $request->sort_order ?? 0,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('salary-components.index')
                ->with('success', 'Salary component created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Show form to edit salary component.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $component = SalaryComponent::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('salary-components.edit', compact('component'));
    }

    /**
     * Update salary component.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $component = SalaryComponent::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:salary_components,code,' . $component->id . ',id,account_id,' . $accountId,
            'component_type' => 'required|in:basic,allowance,other',
            'is_taxable' => 'boolean',
            'affects_nssf_base' => 'boolean',
            'is_mandatory' => 'boolean',
            'sort_order' => 'integer'
        ]);

        // Validate only one basic salary
        if ($request->component_type === 'basic' && $component->component_type !== 'basic') {
            $existingBasic = SalaryComponent::where('account_id', $accountId)
                ->where('component_type', 'basic')
                ->where('is_active', true)
                ->where('id', '!=', $component->id)
                ->exists();

            if ($existingBasic) {
                return redirect()
                    ->back()
                    ->with('error', 'Only one Basic Salary component is allowed. Please deactivate the existing one first.')
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $component->update([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'component_type' => $request->component_type,
                'is_taxable' => $request->boolean('is_taxable', true),
                'affects_nssf_base' => $request->boolean('affects_nssf_base', true),
                'is_mandatory' => $request->boolean('is_mandatory', false),
                'sort_order' => $request->sort_order ?? 0,
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('salary-components.index')
                ->with('success', 'Salary component updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Delete salary component.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $component = SalaryComponent::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Check if component is used by any employee
        if ($component->employeeStructures()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete salary component that is assigned to employees. Deactivate it instead.');
        }

        DB::beginTransaction();

        try {
            $component->delete();

            DB::commit();

            return redirect()
                ->route('salary-components.index')
                ->with('success', 'Salary component deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Toggle component active status.
     */
    public function toggleStatus($uuid)
    {
        $accountId = auth()->user()->account_id;

        $component = SalaryComponent::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Prevent deactivating the only basic salary
        if ($component->component_type === 'basic' && $component->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot deactivate the only Basic Salary component.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $component->update(['is_active' => !$component->is_active]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Component status updated successfully',
                'is_active' => $component->is_active
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }
}
