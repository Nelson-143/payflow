<?php
// app/Http/Controllers/DepartmentController.php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Department::where('account_id', $accountId);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name')
            ->paginate($request->get('perPage', 15));

        // Get employee count for each department
        $departmentCounts = Employee::where('account_id', $accountId)
            ->whereNotNull('department_id')
            ->selectRaw('department_id, count(*) as count')
            ->groupBy('department_id')
            ->pluck('count', 'department_id');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('departments.partials.table', compact('departments', 'departmentCounts'))->render(),
                'pagination' => (string) $departments->links(),
                'from' => $departments->firstItem(),
                'to' => $departments->lastItem(),
                'total' => $departments->total()
            ]);
        }

        return view('departments.index', compact('departments', 'departmentCounts'));
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:departments,code,NULL,id,account_id,' . $accountId,
            'description' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $department = Department::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Department created successfully',
                    'department' => $department
                ]);
            }

            return redirect()
                ->route('departments.index')
                ->with('success', 'Department created successfully');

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
     * Show the form for editing a department.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $department = Department::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return response()->json($department);
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $department = Department::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:departments,code,' . $department->id . ',id,account_id,' . $accountId,
            'description' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $department->update([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Department updated successfully',
                    'department' => $department
                ]);
            }

            return redirect()
                ->route('departments.index')
                ->with('success', 'Department updated successfully');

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
     * Remove the specified department.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $department = Department::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Check if department has employees
            $employeeCount = Employee::where('account_id', $accountId)
                ->where('department_id', $department->id)
                ->count();

            if ($employeeCount > 0) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot delete department with {$employeeCount} employees. Please reassign or remove employees first."
                    ], 400);
                }

                return redirect()
                    ->back()
                    ->with('error', "Cannot delete department with {$employeeCount} employees. Please reassign or remove employees first.");
            }

            $department->delete();

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Department deleted successfully'
                ]);
            }

            return redirect()
                ->route('departments.index')
                ->with('success', 'Department deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            if (request()->ajax()) {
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
     * Get departments list for dropdown (AJAX)
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Department::where('account_id', $accountId);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $departments = $query->orderBy('name')
            ->limit(50)
            ->get(['id', 'uuid', 'name', 'code']);

        return response()->json($departments);
    }
}
