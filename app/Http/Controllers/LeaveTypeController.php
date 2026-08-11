<?php
// app/Http/Controllers/LeaveTypeController.php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use App\Models\LeaveApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of leave types.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = LeaveType::where('account_id', $accountId);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $leaveTypes = $query->orderBy('name')
            ->paginate($request->get('perPage', 15));

        // Get leave application count for each leave type
        $leaveCounts = LeaveApplication::where('account_id', $accountId)
            ->whereIn('status', ['pending', 'approved'])
            ->selectRaw('leave_type_id, count(*) as count')
            ->groupBy('leave_type_id')
            ->pluck('count', 'leave_type_id');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('leave-types.partials.table', compact('leaveTypes', 'leaveCounts'))->render(),
                'pagination' => (string) $leaveTypes->links(),
                'from' => $leaveTypes->firstItem(),
                'to' => $leaveTypes->lastItem(),
                'total' => $leaveTypes->total()
            ]);
        }

        return view('leave-types.index', compact('leaveTypes', 'leaveCounts'));
    }

    /**
     * Store a newly created leave type.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:leave_types,code,NULL,id,account_id,' . $accountId,
            'days_per_year' => 'required|integer|min:0|max:365',
            'carry_forward' => 'boolean',
            'max_carry_forward' => 'nullable|integer|min:0|max:365',
            'requires_approval' => 'boolean',
            'is_paid' => 'boolean'
        ]);

        // Validate max_carry_forward if carry_forward is true
        if ($request->carry_forward && empty($request->max_carry_forward)) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum carry forward days is required when carry forward is enabled.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $leaveType = LeaveType::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'days_per_year' => $request->days_per_year,
                'carry_forward' => $request->boolean('carry_forward'),
                'max_carry_forward' => $request->max_carry_forward,
                'requires_approval' => $request->boolean('requires_approval'),
                'is_paid' => $request->boolean('is_paid')
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave type created successfully',
                    'leave_type' => $leaveType
                ]);
            }

            return redirect()
                ->route('leave-types.index')
                ->with('success', 'Leave type created successfully');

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
     * Show the form for editing a leave type.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveType = LeaveType::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return response()->json($leaveType);
    }

    /**
     * Update the specified leave type.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveType = LeaveType::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:leave_types,code,' . $leaveType->id . ',id,account_id,' . $accountId,
            'days_per_year' => 'required|integer|min:0|max:365',
            'carry_forward' => 'boolean',
            'max_carry_forward' => 'nullable|integer|min:0|max:365',
            'requires_approval' => 'boolean',
            'is_paid' => 'boolean'
        ]);

        // Validate max_carry_forward if carry_forward is true
        if ($request->carry_forward && empty($request->max_carry_forward)) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum carry forward days is required when carry forward is enabled.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $leaveType->update([
                'name' => $request->name,
                'code' => $request->code,
                'days_per_year' => $request->days_per_year,
                'carry_forward' => $request->boolean('carry_forward'),
                'max_carry_forward' => $request->max_carry_forward,
                'requires_approval' => $request->boolean('requires_approval'),
                'is_paid' => $request->boolean('is_paid')
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave type updated successfully',
                    'leave_type' => $leaveType
                ]);
            }

            return redirect()
                ->route('leave-types.index')
                ->with('success', 'Leave type updated successfully');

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
     * Remove the specified leave type.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveType = LeaveType::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Check if leave type has any applications
            $applicationCount = LeaveApplication::where('account_id', $accountId)
                ->where('leave_type_id', $leaveType->id)
                ->count();

            if ($applicationCount > 0) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot delete leave type with {$applicationCount} leave applications. Please archive it instead."
                    ], 400);
                }

                return redirect()
                    ->back()
                    ->with('error', "Cannot delete leave type with {$applicationCount} leave applications. Please archive it instead.");
            }

            $leaveType->delete();

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave type deleted successfully'
                ]);
            }

            return redirect()
                ->route('leave-types.index')
                ->with('success', 'Leave type deleted successfully');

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
     * Get leave types list for dropdown (AJAX)
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = LeaveType::where('account_id', $accountId);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $leaveTypes = $query->orderBy('name')
            ->limit(50)
            ->get(['id', 'uuid', 'name', 'code', 'days_per_year', 'is_paid']);

        return response()->json($leaveTypes);
    }
}
