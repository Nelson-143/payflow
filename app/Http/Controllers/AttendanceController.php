<?php
// app/Http/Controllers/AttendanceController.php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceRule;
use App\Models\AuditLog;
use App\Services\AttendanceProcessor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceProcessor $attendanceProcessor)
    {
    }

    /**
     * Display attendance calendar or list.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        // Get date range
        $date = $request->date ? Carbon::parse($request->date) : Carbon::now();
        $view = $request->view ?? 'calendar'; // calendar or list

        if ($view === 'calendar') {
            // Get month data
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $employees = Employee::without(['branch', 'department', 'position'])->where('account_id', $accountId)
                ->where('employment_status', 'active')
                ->orderBy('first_name')
                ->get(['id', 'employee_code', 'first_name', 'last_name']);

            $attendances = Attendance::where('account_id', $accountId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get(['employee_id', 'date', 'status', 'check_in', 'check_out'])
                ->groupBy('employee_id');

            return view('attendance.calendar', compact('employees', 'attendances', 'date'));
        } else {
            // List view with filters
            $query = Attendance::with('employee')
                ->where('account_id', $accountId);

            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            if ($request->filled('date_from')) {
                $query->where('date', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->where('date', '<=', $request->date_to);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $attendances = $query->orderBy('date', 'desc')
                ->paginate(min(max((int) $request->get('perPage', 15), 10), 100));

            $employees = Employee::without(['branch', 'department', 'position'])->where('account_id', $accountId)
                ->where('employment_status', 'active')
                ->orderBy('first_name')
                ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

            $counts = Attendance::where('account_id', $accountId)->selectRaw(
                "SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) present, " .
                "SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) absent, " .
                "SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) late, " .
                "SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) half_day"
            )->first();
            $stats = collect(['present','absent','late','half_day'])->mapWithKeys(fn ($key) => [$key => (int) ($counts->{$key} ?? 0)])->all();

            return view('attendance.list', compact('attendances', 'employees', 'stats', 'date'));
        }
    }

    /**
     * Show form to mark attendance for a specific date.
     */
    public function create(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $date = $request->date ? Carbon::parse($request->date) : Carbon::now();

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get();

        // Get existing attendance for this date
        $existingAttendances = Attendance::where('account_id', $accountId)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('employee_id');

        return view('attendance.create', compact('employees', 'date', 'existingAttendances'));
    }

    /**
     * Store bulk attendance for a date.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.employee_id' => ['required', Rule::exists('employees', 'id')->where('account_id', $accountId)],
            'attendances.*.status' => 'required|in:present,absent,late,half_day,holiday,leave',
            'attendances.*.check_in' => 'nullable|date_format:H:i',
            'attendances.*.check_out' => 'nullable|date_format:H:i',
            'attendances.*.notes' => 'nullable|string'
        ]);

        $date = Carbon::parse($request->date);

        DB::beginTransaction();

        try {
            $updatedCount = 0;
            $createdCount = 0;
            $employees = Employee::where('account_id', $accountId)
                ->whereIn('id', collect($request->attendances)->pluck('employee_id')->filter()->unique())
                ->get()
                ->keyBy('id');

            foreach ($request->attendances as $attendanceData) {
                $employee = $employees->get($attendanceData['employee_id']);
                if (!$employee) {
                    continue;
                }

                $attendance = Attendance::updateOrCreate(
                    [
                        'account_id' => $accountId,
                        'employee_id' => $attendanceData['employee_id'],
                        'date' => $date
                    ],
                    $this->attendancePayload(
                        $employee,
                        $date,
                        $attendanceData['status'],
                        $attendanceData['check_in'] ?? null,
                        $attendanceData['check_out'] ?? null,
                        'manual',
                        $attendanceData['notes'] ?? null
                    )
                );

                if ($attendance->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'attendance_updated',
                null,
                "Updated attendance for {$createdCount} employees and updated {$updatedCount} for date {$date->format('d/m/Y')}"
            );

            DB::commit();

            return redirect()
                ->route('attendance.index', ['date' => $date->format('Y-m-d')])
                ->with('success', "Attendance saved successfully. Created: {$createdCount}, Updated: {$updatedCount}");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Show attendance upload form.
     */
    public function uploadForm()
    {
        return view('attendance.upload');
    }

    /**
     * Process attendance upload.
     */
    public function processUpload(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
            'date' => 'required|date',
            'overwrite' => 'boolean'
        ]);

        $file = $request->file('file');
        $date = Carbon::parse($request->date);
        $overwrite = $request->boolean('overwrite', false);

        // Read file
        $extension = $file->getClientOriginalExtension();

        if ($extension === 'csv') {
            $data = array_map('str_getcsv', file($file->getPathname()));
        } else {
            // For Excel, we'll handle CSV for now
            return redirect()->back()->with('error', 'Please upload CSV file. Convert Excel to CSV first.');
        }

        $headers = array_shift($data);
        $headers = array_map('trim', $headers);

        $successCount = 0;
        $failedCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($data as $rowIndex => $row) {
                if (empty(array_filter($row))) continue;

                $rowData = array_combine($headers, $row);

                // Find employee
                $employeeCode = trim($rowData['employee_code'] ?? '');
                if (empty($employeeCode)) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": Employee code is required";
                    $failedCount++;
                    continue;
                }

                $employee = Employee::where('account_id', $accountId)
                    ->where('employee_code', $employeeCode)
                    ->first();

                if (!$employee) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": Employee '{$employeeCode}' not found";
                    $failedCount++;
                    continue;
                }

                $status = strtolower(trim($rowData['status'] ?? 'present'));
                $checkIn = $rowData['check_in'] ?? null;
                $checkOut = $rowData['check_out'] ?? null;

                $attendanceData = [
                    'account_id' => $accountId,
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'status' => $status,
                    'source' => 'import',
                    'notes' => $rowData['notes'] ?? null
                ];

                if ($checkIn) {
                    $attendanceData['check_in'] = Carbon::parse($checkIn)->format('H:i:s');
                }

                if ($checkOut) {
                    $attendanceData['check_out'] = Carbon::parse($checkOut)->format('H:i:s');
                }

                $attendanceData = array_merge($attendanceData, $this->attendancePayload(
                    $employee,
                    $date,
                    $status,
                    $attendanceData['check_in'] ?? null,
                    $attendanceData['check_out'] ?? null,
                    'import',
                    $rowData['notes'] ?? null
                ));

                if ($overwrite) {
                    Attendance::updateOrCreate(
                        [
                            'account_id' => $accountId,
                            'employee_id' => $employee->id,
                            'date' => $date
                        ],
                        $attendanceData
                    );
                } else {
                    $exists = Attendance::where('account_id', $accountId)
                        ->where('employee_id', $employee->id)
                        ->where('date', $date)
                        ->exists();

                    if (!$exists) {
                        Attendance::create($attendanceData);
                    }
                }

                $successCount++;
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'attendance_import',
                null,
                "Imported attendance for {$successCount} employees on {$date->format('d/m/Y')}"
            );

            DB::commit();

            return redirect()
                ->route('attendance.index', ['date' => $date->format('Y-m-d')])
                ->with('import_result', [
                    'success' => $successCount,
                    'failed' => $failedCount,
                    'errors' => $errors
                ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Download sample attendance template.
     */
    public function downloadSample()
    {
        $headers = ['employee_code', 'status', 'check_in', 'check_out', 'notes'];

        $callback = function() use ($headers) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($file, $headers);

            // Sample rows
            fputcsv($file, ['EMP001', 'present', '08:30', '17:00', 'Regular day']);
            fputcsv($file, ['EMP002', 'late', '09:15', '17:30', 'Traffic delay']);
            fputcsv($file, ['EMP003', 'absent', '', '', 'Sick leave']);
            fputcsv($file, ['EMP004', 'half_day', '08:30', '12:30', 'Personal appointment']);

            fputcsv($file, []);
            fputcsv($file, ['Instructions:']);
            fputcsv($file, ['employee_code: Required - must match existing employee codes']);
            fputcsv($file, ['status: present, absent, late, half_day, holiday, leave']);
            fputcsv($file, ['check_in: Time in HH:MM format (e.g., 08:30)']);
            fputcsv($file, ['check_out: Time in HH:MM format (e.g., 17:00)']);
            fputcsv($file, ['notes: Optional comments']);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance_template.csv"',
        ]);
    }

    /**
     * Edit single attendance record.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $attendance = Attendance::with('employee')
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('attendance.edit', compact('attendance'));
    }

    /**
     * Update single attendance record.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $attendance = Attendance::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:present,absent,late,half_day,holiday,leave',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $employee = $attendance->employee;
            $attendance->update([
                ...$this->attendancePayload(
                    $employee,
                    $attendance->date,
                    $request->status,
                    $request->check_in,
                    $request->check_out,
                    $attendance->source ?? 'manual',
                    $request->notes
                ),
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'attendance_updated',
                $attendance,
                "Updated attendance for {$attendance->employee->full_name} on {$attendance->date->format('d/m/Y')}"
            );

            DB::commit();

            return redirect()
                ->route('attendance.index')
                ->with('success', 'Attendance updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Bulk update attendance status.
     */
    public function bulkUpdate(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'date' => 'required|date',
            'employee_ids' => 'required|array',
            'employee_ids.*' => Rule::exists('employees', 'id')->where('account_id', $accountId),
            'status' => 'required|in:present,absent,late,half_day,holiday,leave'
        ]);

        $date = Carbon::parse($request->date);

        DB::beginTransaction();

        try {
            $updatedCount = 0;

            foreach ($request->employee_ids as $employeeId) {
                Attendance::updateOrCreate(
                    [
                        'account_id' => $accountId,
                        'employee_id' => $employeeId,
                        'date' => $date
                    ],
                    [
                        'uuid' => Str::uuid(),
                        'status' => $request->status,
                        'source' => 'manual'
                    ]
                );
                $updatedCount++;
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'attendance_bulk_update',
                null,
                "Bulk updated {$updatedCount} employees to {$request->status} on {$date->format('d/m/Y')}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Updated {$updatedCount} employees to {$request->status}"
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
     * Get attendance summary for dashboard.
     */
    public function summary(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $date = $request->date ? Carbon::parse($request->date) : Carbon::now();

        $attendances = Attendance::where('account_id', $accountId)
            ->whereDate('date', $date)
            ->get();

        $totalEmployees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->count();

        $present = $attendances->whereIn('status', ['present', 'late'])->count();
        $absent = $attendances->where('status', 'absent')->count();
        $late = $attendances->where('status', 'late')->count();
        $halfDay = $attendances->where('status', 'half_day')->count();
        $onLeave = $attendances->where('status', 'leave')->count();
        $notMarked = $totalEmployees - $attendances->count();

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date->format('Y-m-d'),
                'total_employees' => $totalEmployees,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'half_day' => $halfDay,
                'on_leave' => $onLeave,
                'not_marked' => $notMarked,
                'attendance_rate' => $totalEmployees > 0 ? round(($present / $totalEmployees) * 100, 1) : 0
            ]
        ]);
    }

public function destroy($uuid)
{
    $accountId = auth()->user()->account_id;

    $attendance = Attendance::where('account_id', $accountId)
        ->where('uuid', $uuid)
        ->firstOrFail();

    DB::beginTransaction();

    try {
        $employeeName = $attendance->employee->full_name;
        $date = $attendance->date->format('d/m/Y');

        $attendance->delete();

        AuditLog::log(
            $accountId,
            auth()->id(),
            'attendance_deleted',
            null,
            "Deleted attendance record for {$employeeName} on {$date}"
        );

        DB::commit();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Attendance record deleted successfully'
            ]);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully');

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

    private function attendancePayload(
        Employee $employee,
        Carbon $date,
        string $status,
        ?string $checkIn,
        ?string $checkOut,
        string $source,
        ?string $notes = null
    ): array {
        $payload = [
            'status' => $status,
            'check_in' => $checkIn ?: null,
            'check_out' => $checkOut ?: null,
            'source' => $source,
            'notes' => $notes,
            'shift_id' => null,
            'shift_name' => null,
            'scheduled_start' => null,
            'scheduled_end' => null,
            'late_minutes' => 0,
            'grace_period_applied' => false,
        ];

        if (in_array($status, ['holiday', 'leave'], true) || !$checkIn || !$checkOut) {
            return $payload;
        }

        $processed = $this->attendanceProcessor->processAttendance($employee, $date, $checkIn, $checkOut);

        return array_merge($payload, [
            'status' => $processed['status'],
            'shift_id' => $processed['shift_id'],
            'shift_name' => $processed['shift_name'],
            'scheduled_start' => $processed['scheduled_start'],
            'scheduled_end' => $processed['scheduled_end'],
            'total_hours' => $processed['total_hours'],
            'overtime_hours' => $processed['overtime_hours'],
            'late_minutes' => $processed['late_minutes'],
            'grace_period_applied' => $processed['grace_period_applied'],
        ]);
    }
}
