<?php
// app/Http/Controllers/EmployeeSalaryManagementController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalaryComponent;
use App\Models\EmployeeSalaryStructure;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmployeeSalaryManagementController extends Controller
{
    /**
     * Display all employees with their salary components (Editable Table)
     */

    public function index(Request $request)
    {


        $accountId = auth()->user()->account_id;

        // Get all active salary components
        $components = SalaryComponent::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Get all active employees
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get();

        // Get current effective date
        $effectiveDate = $request->get('effective_date', now()->toDateString());

        // Get salary structures for all employees
        $salaryStructures = EmployeeSalaryStructure::where('is_active', true)
            ->where('effective_from', '<=', $effectiveDate)
            ->where(function($q) use ($effectiveDate) {
                $q->where('effective_to', '>=', $effectiveDate)
                ->orWhereNull('effective_to');
            })
            ->get()
            ->groupBy('employee_id');



        // Build data array
        $salaryData = [];
        foreach ($employees as $employee) {
            $employeeStructures = $salaryStructures[$employee->id] ?? collect();
            $data = [
                'employee_id' => $employee->id,
                'uuid' => $employee->uuid,
                'employee_code' => $employee->employee_code,
                'full_name' => $employee->full_name,
                'branch' => $employee->branch->name ?? 'N/A',
                'department' => $employee->department->name ?? 'N/A',
                'components' => []
            ];

            $grossSalary = 0;
            foreach ($components as $component) {
                $structure = $employeeStructures->where('salary_component_id', $component->id)->first();
                $amount = $structure ? $structure->amount : 0;
                $data['components'][$component->id] = [
                    'name' => $component->name,
                    'code' => $component->code,
                    'type' => $component->component_type,
                    'amount' => $amount,
                    'is_part_of_gross' => $component->is_part_of_gross
                ];

                if ($component->is_part_of_gross) {
                    $grossSalary += $amount;
                }
            }
            $data['gross_salary'] = $grossSalary;
            $salaryData[] = $data;
        }

        // Calculate statistics
        $stats = [
            'total_employees' => $employees->count(),
            'total_gross' => collect($salaryData)->sum('gross_salary'),
            'avg_gross' => $employees->count() > 0 ? collect($salaryData)->avg('gross_salary') : 0,
        ];

        // For AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'html' => view('employee-salary-management.partials.table', compact('components', 'salaryData', 'stats', 'effectiveDate'))->render(),
                'stats' => $stats
            ]);
        }

        // In EmployeeSalaryManagementController@index(), wrap the view return:
try {
    return view('employee-salary-management.index', compact('components', 'salaryData', 'stats', 'effectiveDate'));
} catch (\Throwable $e) {
    \Log::error('=== RENDER ERROR ===', [
        'message' => \App\Support\UserError::message($e),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => collect($e->getTrace())->take(10)->toArray()
    ]);
    throw $e;
}
    }
/**
 * Bulk update employee salaries from editable table
 */
public function bulkUpdate(Request $request)
{
    $accountId = auth()->user()->account_id;

    $request->validate([
        'effective_date' => 'required|date',
        'employees' => 'required|array',
        'employees.*.employee_id' => 'required|exists:employees,id',
        'employees.*.components' => 'required|array'
    ]);

    $effectiveFrom = Carbon::parse($request->effective_date);

    DB::beginTransaction();

    try {
        $updatedCount = 0;
        $updatedEmployees = []; // Store updated employees for audit

        foreach ($request->employees as $employeeData) {
            $employee = Employee::where('account_id', $accountId)
                ->where('id', $employeeData['employee_id'])
                ->first();

            if (!$employee) {
                continue;
            }

            // Deactivate existing structures
            EmployeeSalaryStructure::where('employee_id', $employee->id)
                ->where(function($q) use ($effectiveFrom) {
                    $q->where('effective_to', '>=', $effectiveFrom)
                      ->orWhereNull('effective_to');
                })
                ->update([
                    'effective_to' => $effectiveFrom->copy()->subDay(),
                    'is_active' => false
                ]);

            // Create new structures
            foreach ($employeeData['components'] as $componentId => $amount) {
                $amount = floatval($amount);
                if ($amount > 0) {
                    EmployeeSalaryStructure::create([
                        'employee_id' => $employee->id,
                        'salary_component_id' => $componentId,
                        'custom_value' => $amount,
                        'effective_from' => $effectiveFrom,
                        'effective_to' => null,
                        'is_active' => true
                    ]);
                }
            }

            $updatedCount++;
            $updatedEmployees[] = $employee->employee_code;
        }

        // Create audit log - pass null as model since this is a bulk operation
        AuditLog::log(
            $accountId,
            auth()->id(),
            'bulk_salary_update',
            null, // No single model to associate
            "Bulk updated salary structures for {$updatedCount} employees (IDs: " . implode(', ', $updatedEmployees) . ") effective from {$effectiveFrom->format('d/m/Y')}"
        );

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => "Successfully updated salaries for {$updatedCount} employees",
            'updated_count' => $updatedCount
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        \Log::error(\App\Support\UserError::message($e), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => \App\Support\UserError::message($e)
        ], 500);
    }
}
    /**
     * Export all employee salaries to CSV/Excel
     */
    public function export(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $components = SalaryComponent::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $effectiveDate = $request->get('effective_date', now()->toDateString());

        // Get salary structures
       $salaryStructures = EmployeeSalaryStructure::where('is_active', true)
    ->where('effective_from', '<=', $effectiveDate)
        ->where(function($q) use ($effectiveDate) {
            $q->where('effective_to', '>=', $effectiveDate)
            ->orWhereNull('effective_to');
        })
        ->get()
        ->groupBy('employee_id');


        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get();

        // Prepare headers
        $headers = ['Employee Code', 'Employee Name', 'Branch', 'Department'];
        foreach ($components as $component) {
            $headers[] = $component->name . ' (TZS)';
        }
        $headers[] = 'Gross Salary (TZS)';

        $callback = function() use ($headers, $employees, $salaryStructures, $components) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);

            foreach ($employees as $employee) {
                $employeeStructures = $salaryStructures[$employee->id] ?? collect();
                $row = [
                    $employee->employee_code,
                    $employee->full_name,
                    $employee->branch->name ?? 'N/A',
                    $employee->department->name ?? 'N/A'
                ];

                $grossSalary = 0;
                foreach ($components as $component) {
                    $structure = $employeeStructures->where('salary_component_id', $component->id)->first();
                    $amount = $structure ? $structure->amount : 0;
                    $row[] = $amount;
                    if ($component->is_part_of_gross) {
                        $grossSalary += $amount;
                    }
                }
                $row[] = $grossSalary;

                fputcsv($file, $row);
            }

            fclose($file);
        };

        $filename = 'employee_salaries_' . date('Y-m-d') . '.csv';

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Get employee individual details (for the detailed view)
     */
/**
 * Get employee individual details (for the detailed view)
 */
public function show($employeeUuid)
{
    $accountId = auth()->user()->account_id;

    $employee = Employee::where('account_id', $accountId)
        ->where('uuid', $employeeUuid)
        ->firstOrFail();

    // Get current active salary structures
    $currentStructures = $employee->activeSalaryStructures()
        ->with('salaryComponent')
        ->get()
        ->keyBy('salary_component_id');

    // Get all salary components
    $components = SalaryComponent::where('account_id', $accountId)
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    // Calculate gross salary
    $grossSalary = 0;
    $basicSalary = 0;

    foreach ($currentStructures as $structure) {
        if ($structure->salaryComponent && $structure->salaryComponent->is_part_of_gross) {
            $grossSalary += $structure->custom_value;
        }
        if ($structure->salaryComponent && $structure->salaryComponent->component_type === 'basic') {
            $basicSalary = $structure->custom_value;
        }
    }

    // Get historical structures with eager loading
    $history = EmployeeSalaryStructure::where('employee_id', $employee->id)
        ->with('salaryComponent')
        ->orderBy('effective_from', 'desc')
        ->paginate(10);

    return view('employee-salary-management.show', compact(
        'employee',
        'currentStructures',
        'components',
        'history',
        'grossSalary',
        'basicSalary'
    ));
}

    /**
     * Update individual employee salary (from detailed view)
     */
/**
 * Update individual employee salary (from detailed view)
 */
public function updateIndividual(Request $request, $employeeUuid)
{
    $accountId = auth()->user()->account_id;

    $employee = Employee::where('account_id', $accountId)
        ->where('uuid', $employeeUuid)
        ->firstOrFail();

    $request->validate([
        'effective_from' => 'required|date',
        'components' => 'required|array',
        'components.*.component_id' => 'required|exists:salary_components,id',
        'components.*.amount' => 'required|numeric|min:0'
    ]);

    $effectiveFrom = Carbon::parse($request->effective_from);

    DB::beginTransaction();

    try {
        // Deactivate existing structures
        EmployeeSalaryStructure::where('employee_id', $employee->id)
            ->where(function($q) use ($effectiveFrom) {
                $q->where('effective_to', '>=', $effectiveFrom)
                  ->orWhereNull('effective_to');
            })
            ->update(['effective_to' => $effectiveFrom->copy()->subDay(), 'is_active' => false]);

        // Create new structures
        foreach ($request->components as $componentData) {
            $amount = floatval($componentData['amount']);
            if ($amount > 0) {
                EmployeeSalaryStructure::create([
                    'employee_id' => $employee->id,
                    'salary_component_id' => $componentData['component_id'],
                    'custom_value' => $amount,
                    'effective_from' => $effectiveFrom,
                    'effective_to' => null,
                    'is_active' => true
                ]);
            }
        }

        // Calculate new gross salary
        $newStructures = EmployeeSalaryStructure::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->where('effective_from', '<=', $effectiveFrom)
            ->where(function($q) use ($effectiveFrom) {
                $q->where('effective_to', '>=', $effectiveFrom)
                  ->orWhereNull('effective_to');
            })
            ->with('salaryComponent')
            ->get();

        $grossSalary = 0;
        foreach ($newStructures as $structure) {
            if ($structure->salaryComponent->is_part_of_gross) {
                $grossSalary += $structure->custom_value;
            }
        }

        // Fix: Pass the employee object, not null
        AuditLog::log(
            $accountId,
            auth()->id(),
            'salary_updated',
            $employee, // This is fine - $employee is an object
            "Updated salary structure for {$employee->full_name} effective from {$effectiveFrom->format('d/m/Y')}"
        );

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Salary structure updated successfully',
            'gross_salary' => $grossSalary
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        \Log::error(\App\Support\UserError::message($e), [
            'employee_id' => $employee->id,
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => \App\Support\UserError::message($e)
        ], 500);
    }
}

// app/Http/Controllers/EmployeeSalaryManagementController.php

// Add these methods to the existing controller

    /**
     * Show bulk upload form.
     */
    public function bulkUploadForm()
    {
        $accountId = auth()->user()->account_id;

        $components = SalaryComponent::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('employee-salary-management.bulk-upload', compact('components'));
    }

    /**
     * Process bulk upload file.
     */
    public function processBulkUpload(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
            'effective_from' => 'required|date',
            'components' => 'required|array',
            'components.*' => 'exists:salary_components,id'
        ]);

        $file = $request->file('file');
        $effectiveFrom = Carbon::parse($request->effective_from);
        $selectedComponents = $request->components;

        // Read file
        $extension = $file->getClientOriginalExtension();

        if ($extension === 'csv') {
            $data = array_map('str_getcsv', file($file->getPathname()));
        } else {
            // For Excel files, we'll use a simple CSV approach or require phpoffice/phpspreadsheet
            // For now, let's handle CSV and suggest converting Excel to CSV
            return redirect()->back()->with('error', 'Please upload CSV file. For Excel files, please convert to CSV first.');
        }

        $headers = array_shift($data);

        // Clean headers (remove BOM and trim)
        $headers = array_map(function($header) {
            return trim(str_replace("\xEF\xBB\xBF", '', $header));
        }, $headers);

        $successCount = 0;
        $failedCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($data as $rowIndex => $row) {
                if (empty(array_filter($row))) continue;

                // Ensure row has same number of columns as headers
                if (count($row) < count($headers)) {
                    $row = array_pad($row, count($headers), '');
                }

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
                    $errors[] = "Row " . ($rowIndex + 2) . ": Employee code '{$employeeCode}' not found";
                    $failedCount++;
                    continue;
                }

                // Deactivate existing structures
                EmployeeSalaryStructure::where('employee_id', $employee->id)
                    ->where(function($q) use ($effectiveFrom) {
                        $q->where('effective_to', '>=', $effectiveFrom)
                          ->orWhereNull('effective_to');
                    })
                    ->update(['effective_to' => $effectiveFrom->copy()->subDay(), 'is_active' => false]);

                // Create new structures
                foreach ($selectedComponents as $componentId) {
                    $component = SalaryComponent::find($componentId);

                    // Try to find the amount in the row
                    $amount = 0;
                    $columnNames = [
                        $component->name,
                        $component->code,
                        str_replace(' ', '_', $component->name),
                        strtolower(str_replace(' ', '_', $component->name)),
                        $component->name . '_amount',
                        $component->code . '_amount'
                    ];

                    foreach ($columnNames as $colName) {
                        if (isset($rowData[$colName])) {
                            $amount = floatval(str_replace(',', '', $rowData[$colName]));
                            break;
                        }
                    }

                    if ($amount > 0) {
                        EmployeeSalaryStructure::create([
                            'employee_id' => $employee->id,
                            'salary_component_id' => $componentId,
                            'amount' => $amount,
                            'effective_from' => $effectiveFrom,
                            'effective_to' => null,
                            'is_active' => true
                        ]);
                    }
                }

                $successCount++;
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'bulk_salary_upload',
                null,
                "Bulk uploaded salary data for {$successCount} employees, {$failedCount} failed effective from {$effectiveFrom->format('d/m/Y')}"
            );

            DB::commit();

            // Store results in session
            session()->flash('import_result', [
                'success' => $successCount,
                'failed' => $failedCount,
                'errors' => $errors
            ]);

            return redirect()
                ->route('employee-salary.index')
                ->with('success', "Successfully imported {$successCount} employees. {$failedCount} failed.");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Download sample template for bulk upload.
     */
    public function downloadSample()
    {
        $accountId = auth()->user()->account_id;

        $components = SalaryComponent::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $headers = ['employee_code', 'employee_name'];

        foreach ($components as $component) {
            $headers[] = $component->name;
        }

        $callback = function() use ($headers, $components) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);

            // Add sample row
            $sampleRow = ['EMP001', 'Welah Mushi'];
            foreach ($components as $component) {
                if ($component->component_type === 'basic') {
                    $sampleRow[] = '500000';
                } elseif ($component->component_type === 'allowance') {
                    $sampleRow[] = '150000';
                } else {
                    $sampleRow[] = '0';
                }
            }
            fputcsv($file, $sampleRow);

            // Add second sample row
            $sampleRow2 = ['EMP002', 'Nelson Roman'];
            foreach ($components as $component) {
                if ($component->component_type === 'basic') {
                    $sampleRow2[] = '600000';
                } elseif ($component->component_type === 'allowance') {
                    $sampleRow2[] = '200000';
                } else {
                    $sampleRow2[] = '0';
                }
            }
            fputcsv($file, $sampleRow2);

            // Add instructions
            fputcsv($file, []);
            fputcsv($file, ['INSTRUCTIONS:']);
            fputcsv($file, ['1. Do not modify the headers']);
            fputcsv($file, ['2. employee_code: Required - must match existing employee codes in the system']);
            fputcsv($file, ['3. employee_name: Optional - for reference only']);
            fputcsv($file, ['4. For each component, enter the amount in TZS (numbers only, no commas)']);
            fputcsv($file, ['5. Leave amount blank or 0 if the component does not apply']);
            fputcsv($file, ['6. Date format: YYYY-MM-DD']);
            fputcsv($file, ['7. Save as CSV (UTF-8) before uploading']);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="employee_salary_template.csv"',
        ]);
    }
}
