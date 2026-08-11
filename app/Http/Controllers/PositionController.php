<?php
// app/Http/Controllers/PositionController.php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    /**
     * Display a listing of positions.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Position::where('account_id', $accountId);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $positions = $query->orderBy('title')
            ->paginate($request->get('perPage', 15));

        // Get employee count for each position
        $positionCounts = Employee::where('account_id', $accountId)
            ->whereNotNull('position_id')
            ->selectRaw('position_id, count(*) as count')
            ->groupBy('position_id')
            ->pluck('count', 'position_id');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('positions.partials.table', compact('positions', 'positionCounts'))->render(),
                'pagination' => (string) $positions->links(),
                'from' => $positions->firstItem(),
                'to' => $positions->lastItem(),
                'total' => $positions->total()
            ]);
        }

        return view('positions.index', compact('positions', 'positionCounts'));
    }

    /**
     * Store a newly created position.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $validated['account_id'] = auth()->user()->account_id;
        $validated['uuid'] = Str::uuid();

        try {
            $position = Position::create($validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Position created successfully',
                    'position' => $position
                ]);
            }

            return redirect()->back()->with('success', 'Position created successfully');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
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
     * Show the form for editing a position.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $position = Position::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return response()->json($position);
    }

    /**
     * Update the specified position.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $position = Position::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:positions,code,' . $position->id . ',id,account_id,' . $accountId,
            'description' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $position->update([
                'title' => $request->title,
                'code' => $request->code,
                'description' => $request->description
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Position updated successfully',
                    'position' => $position
                ]);
            }

            return redirect()
                ->route('positions.index')
                ->with('success', 'Position updated successfully');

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
     * Remove the specified position.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $position = Position::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Check if position has employees
            $employeeCount = Employee::where('account_id', $accountId)
                ->where('position_id', $position->id)
                ->count();

            if ($employeeCount > 0) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot delete position with {$employeeCount} employees. Please reassign or remove employees first."
                    ], 400);
                }

                return redirect()
                    ->back()
                    ->with('error', "Cannot delete position with {$employeeCount} employees. Please reassign or remove employees first.");
            }

            $position->delete();

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Position deleted successfully'
                ]);
            }

            return redirect()
                ->route('positions.index')
                ->with('success', 'Position deleted successfully');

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
     * Get positions list for dropdown (AJAX)
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Position::where('account_id', $accountId);

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $positions = $query->orderBy('title')
            ->limit(50)
            ->get(['id', 'uuid', 'title', 'code']);

        return response()->json($positions);
    }

    // In PositionController.php
// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'title' => 'required|string|max:255',
//         'department_id' => 'nullable|exists:departments,id',
//         'description' => 'nullable|string',
//     ]);

//     $validated['account_id'] = auth()->user()->account_id;
//     $validated['uuid'] = Str::uuid();

//     $position = Position::create($validated);

//     // Return JSON for AJAX requests
//     if ($request->ajax() || $request->wantsJson()) {
//         return response()->json([
//             'success' => true,
//             'message' => 'Position created successfully',
//             'position' => $position
//         ]);
//     }

//     return redirect()->back()->with('success', 'Position created successfully');
// }
}
