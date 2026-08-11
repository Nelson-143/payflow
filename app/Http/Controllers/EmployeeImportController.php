<?php
// app/Http/Controllers/EmployeeImportController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeImportController extends Controller
{
    private const CHUNK_SIZE = 50;
    private const MEMORY_LIMIT = '256M';
    private const MAX_FILE_SIZE = 5120;

    /**
     * Show import page with mapping interface
     */
    public function showImportForm()
    {
        try {
            $accountId = auth()->user()->account_id;
            Log::info('Showing import form', ['account_id' => $accountId]);

            $branches = Branch::where('account_id', $accountId)
                ->select('id', 'name', 'uuid')
                ->get();

            $departments = Department::where('account_id', $accountId)
                ->select('id', 'name', 'code')
                ->get();

            $positions = Position::where('account_id', $accountId)
                ->select('id', 'title as name', 'code')
                ->get();

            Log::info('Data loaded for import form', [
                'branches_count' => $branches->count(),
                'departments_count' => $departments->count(),
                'positions_count' => $positions->count()
            ]);

            return view('employees.import', compact('branches', 'departments', 'positions'));

        } catch (\Exception $e) {
            Log::error('Failed to show import form', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('employees.index')->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Preview import data before processing
     */
    public function previewImport(Request $request)
    {
        Log::info('Starting preview import', ['request_data' => $request->all()]);

        try {
            $request->validate([
                'file' => 'required|file|mimes:csv,xlsx,xls|max:' . self::MAX_FILE_SIZE,
            ]);

            Log::info('File validation passed', [
                'file_name' => $request->file('file')->getClientOriginalName(),
                'file_size' => $request->file('file')->getSize()
            ]);

            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalName());
            $fileContent = file_get_contents($file->getRealPath());

            Log::info('File content read', ['content_length' => strlen($fileContent)]);

            // Store the actual file content in session instead of just the path
            session([
                'import_file_content' => base64_encode($fileContent),
                'import_file_name' => $file->getClientOriginalName(),
                'import_extension' => $extension,
            ]);

            // Read file data for preview
            if (str_ends_with($extension, 'csv')) {
                $data = array_map('str_getcsv', file($file->getRealPath()));
                Log::info('CSV file read', ['rows' => count($data)]);
            } else {
                $data = Excel::toArray([], $file)[0];
                Log::info('Excel file read', ['rows' => count($data)]);
            }

            $headers = array_shift($data);

            // Clean headers
            $headers = array_map(function($header) {
                return preg_replace('/^\xEF\xBB\xBF/', '', trim($header));
            }, $headers);

            Log::info('Headers detected', ['headers' => $headers]);

            // Filter out empty rows
            $originalCount = count($data);
            $data = array_filter($data, function($row) {
                return !empty(array_filter($row, function($cell) {
                    return !empty(trim($cell));
                }));
            });

            Log::info('Rows filtered', [
                'original_count' => $originalCount,
                'filtered_count' => count($data),
                'removed_count' => $originalCount - count($data)
            ]);

            $previewData = [];
            $errors = [];
            $previewRows = array_slice($data, 0, 10);

            foreach ($previewRows as $index => $row) {
                $row = array_pad($row, count($headers), '');
                $rowData = array_combine($headers, $row);
                $previewData[] = $rowData;

                // Validate required fields
                $validator = Validator::make($rowData, [
                    'first_name' => 'required',
                    'last_name' => 'required',
                    'branch_uuid' => 'required',
                    'hire_date' => 'required|date',
                ]);

                if ($validator->fails()) {
                    $errorMsg = "Row " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    $errors[] = $errorMsg;
                    Log::warning('Preview validation failed', ['error' => $errorMsg]);
                }
            }

            session(['import_headers' => $headers, 'import_total_rows' => count($data)]);

            Log::info('Preview completed successfully', [
                'total_rows' => count($data),
                'errors_count' => count($errors)
            ]);

            return view('employees.import-preview', compact('previewData', 'headers', 'errors'));

        } catch (\Exception $e) {
            Log::error('Preview import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('employees.import')->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Process the import
     */
    public function processImport(Request $request)
    {
        Log::info('Starting process import');

        ini_set('memory_limit', self::MEMORY_LIMIT);

        try {
            $request->validate([
                'mapping' => 'required|array',
            ]);

            $accountId = auth()->user()->account_id;
            $mapping = $request->mapping;

            $fileContent = session('import_file_content');
            $extension = session('import_extension');
            $headers = session('import_headers');

            Log::info('Session data retrieved', [
                'has_file_content' => !empty($fileContent),
                'extension' => $extension,
                'headers_count' => count($headers ?? [])
            ]);

            if (empty($fileContent)) {
                Log::error('Import file content not found in session');
                return redirect()->route('employees.import')->with('error', 'Import file not found. Please upload again.');
            }

            // Decode file content and save to temp file
            $decodedContent = base64_decode($fileContent);
            $tempPath = tempnam(sys_get_temp_dir(), 'import_');
            file_put_contents($tempPath, $decodedContent);

            Log::info('Temp file created', ['temp_path' => $tempPath]);

            // Read file data
            try {
                if (str_ends_with($extension, 'csv')) {
                    $allData = array_map('str_getcsv', file($tempPath));
                    Log::info('CSV file read for processing', ['rows' => count($allData)]);
                } else {
                    $allData = Excel::toArray([], $tempPath)[0];
                    Log::info('Excel file read for processing', ['rows' => count($allData)]);
                }

                // Clean up temp file
                unlink($tempPath);

                array_shift($allData); // Remove headers

                // Filter empty rows
                $originalCount = count($allData);
                $allData = array_filter($allData, function($row) {
                    return !empty(array_filter($row, function($cell) {
                        return !empty(trim($cell));
                    }));
                });

                Log::info('Rows filtered for processing', [
                    'original_count' => $originalCount,
                    'filtered_count' => count($allData)
                ]);

            } catch (\Exception $e) {
                Log::error('Failed to read import file', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                return redirect()->route('employees.import')->with('error', \App\Support\UserError::message($e));
            }

            $successCount = 0;
            $failedCount = 0;
            $errors = [];

            DB::beginTransaction();
            Log::info('Database transaction started');

            try {
                foreach ($allData as $index => $row) {
                    $rowNumber = $index + 2;
                    $row = array_pad($row, count($headers), '');
                    $rowData = $this->mapRowData($headers, $row, $mapping);

                    Log::debug('Processing row', ['row_number' => $rowNumber, 'mapped_data' => $rowData]);

                    // Skip if no essential data
                    if (empty($rowData['first_name']) && empty($rowData['last_name'])) {
                        Log::debug('Skipping empty row', ['row_number' => $rowNumber]);
                        continue;
                    }

                    // Validate
                    $validation = $this->validateRowData($rowData, $rowNumber);
                    if ($validation['failed']) {
                        $errors[] = $validation['message'];
                        $failedCount++;
                        Log::warning('Validation failed', ['row_number' => $rowNumber, 'message' => $validation['message']]);
                        continue;
                    }

                    // Find branch by UUID (or fallback to name)
                    $branch = $this->findBranch($accountId, $rowData['branch_uuid']);
                    if (!$branch) {
                        $errorMsg = "Row {$rowNumber}: Branch with UUID/Name '{$rowData['branch_uuid']}' not found";
                        $errors[] = $errorMsg;
                        $failedCount++;
                        Log::warning('Branch not found', ['row_number' => $rowNumber, 'identifier' => $rowData['branch_uuid']]);
                        continue;
                    }

                    // Find department by code (optional)
                    $department = null;
                    if (!empty($rowData['department_code'])) {
                        $department = Department::where('account_id', $accountId)
                            ->where(function($q) use ($rowData) {
                                $q->where('code', $rowData['department_code'])
                                  ->orWhere('name', $rowData['department_code']);
                            })->first();
                        if (!$department) {
                            Log::warning('Department not found', ['code' => $rowData['department_code']]);
                        }
                    }

                    // Find position by code (optional)
                    $position = null;
                    if (!empty($rowData['position_code'])) {
                        $position = Position::where('account_id', $accountId)
                            ->where(function($q) use ($rowData) {
                                $q->where('code', $rowData['position_code'])
                                  ->orWhere('title', $rowData['position_code']);
                            })->first();
                        if (!$position) {
                            Log::warning('Position not found', ['code' => $rowData['position_code']]);
                        }
                    }

                    // Check if employee exists
                    $employee = $this->findExistingEmployee($accountId, $rowData);

                    if ($employee) {
                        Log::info('Updating existing employee', ['employee_id' => $employee->id]);
                        $employee->update([
                            'branch_id' => $branch->id,
                            'department_id' => $department?->id,
                            'position_id' => $position?->id,
                            'first_name' => $rowData['first_name'],
                            'last_name' => $rowData['last_name'],
                            'other_names' => $rowData['other_names'] ?? null,
                            'hire_date' => $rowData['hire_date'],
                            'national_id' => $rowData['national_id'] ?? null,
                            'tax_id' => $rowData['tax_id'] ?? null,
                            'gender' => $rowData['gender'] ?? null,
                            'date_of_birth' => $rowData['date_of_birth'] ?? null,
                            'marital_status' => $rowData['marital_status'] ?? null,
                            'address' => $rowData['address'] ?? null,
                            'city' => $rowData['city'] ?? null,
                            'region' => $rowData['region'] ?? null,
                            'biometric_id' => $rowData['biometric_id'] ?? null,
                        ]);
                    } else {
                        Log::info('Creating new employee');
                        $employee = Employee::create([
                            'uuid' => Str::uuid(),
                            'account_id' => $accountId,
                            'branch_id' => $branch->id,
                            'department_id' => $department?->id,
                            'position_id' => $position?->id,
                            'employee_code' => $this->generateEmployeeCode($accountId),
                            'first_name' => $rowData['first_name'],
                            'last_name' => $rowData['last_name'],
                            'other_names' => $rowData['other_names'] ?? null,
                            'hire_date' => $rowData['hire_date'],
                            'national_id' => $rowData['national_id'] ?? null,
                            'tax_id' => $rowData['tax_id'] ?? null,
                            'gender' => $rowData['gender'] ?? null,
                            'date_of_birth' => $rowData['date_of_birth'] ?? null,
                            'marital_status' => $rowData['marital_status'] ?? null,
                            'address' => $rowData['address'] ?? null,
                            'city' => $rowData['city'] ?? null,
                            'region' => $rowData['region'] ?? null,
                            'employment_status' => 'active',
                            'biometric_id' => $rowData['biometric_id'] ?? null,
                        ]);
                    }

                    // Handle contacts
                    if (!empty($rowData['phone'])) {
                        $employee->contacts()->updateOrCreate(
                            ['type' => 'phone', 'is_primary' => true],
                            ['value' => $rowData['phone']]
                        );
                    }

                    if (!empty($rowData['email'])) {
                        $employee->contacts()->updateOrCreate(
                            ['type' => 'email', 'is_primary' => true],
                            ['value' => $rowData['email']]
                        );
                    }

                    // Handle address
                    if (!empty($rowData['address'])) {
                        $employee->addresses()->updateOrCreate(
                            ['type' => 'residential'],
                            [
                                'address' => $rowData['address'],
                                'city' => $rowData['city'] ?? null,
                                'region' => $rowData['region'] ?? null,
                                'country' => 'Tanzania'
                            ]
                        );
                    }

                    // Handle bank details
                    if (!empty($rowData['bank_name']) && !empty($rowData['account_number'])) {
                        $employee->bankDetails()->updateOrCreate(
                            ['is_active' => true],
                            [
                                'bank_name' => $rowData['bank_name'],
                                'bank_branch' => $rowData['bank_branch'] ?? null,
                                'account_name' => $rowData['account_holder'] ?? $employee->full_name,
                                'account_number' => $rowData['account_number'],
                                'is_active' => true
                            ]
                        );
                    }

                    $successCount++;
                }

                DB::commit();
                Log::info('Database transaction committed', [
                    'success_count' => $successCount,
                    'failed_count' => $failedCount
                ]);

                // Audit log
                AuditLog::log(
                    $accountId,
                    auth()->id(),
                    'employees_imported',
                    auth()->user(),
                    "Imported {$successCount} employees, {$failedCount} failed from file: " . session('import_file_name')
                );

                // Clean up session
                session()->forget(['import_file_content', 'import_file_name', 'import_headers', 'import_extension']);

                $message = "Successfully imported {$successCount} employees.";
                if ($failedCount > 0) {
                    $message .= " {$failedCount} failed.";
                }

                return redirect()
                    ->route('employees.index')
                    ->with('import_result', [
                        'success' => $successCount,
                        'failed' => $failedCount,
                        'errors' => array_slice($errors, 0, 50)
                    ])
                    ->with('success', $message);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Employee import FAILED during processing', [
                    'message' => \App\Support\UserError::message($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);

                return redirect()
                    ->route('employees.import')
                    ->with('error', \App\Support\UserError::message($e));
            }

        } catch (\Exception $e) {
            Log::error('Employee import FAILED at top level', [
                'message' => \App\Support\UserError::message($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('employees.import')
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Map CSV row to database fields
     */
    private function mapRowData(array $headers, array $row, array $mapping): array
    {
        $rowData = [];
        foreach ($headers as $colIndex => $header) {
            $mappedField = $mapping[$header] ?? null;
            if ($mappedField && isset($row[$colIndex])) {
                $value = trim($row[$colIndex]);
                $rowData[$mappedField] = $value === '' ? null : $value;
            }
        }
        return $rowData;
    }

    /**
     * Validate row data
     */
    private function validateRowData(array $rowData, int $rowNumber): array
    {
        if (empty($rowData['first_name']) || empty($rowData['last_name'])) {
            return ['failed' => true, 'message' => "Row {$rowNumber}: Missing first name or last name"];
        }

        if (empty($rowData['branch_uuid'])) {
            return ['failed' => true, 'message' => "Row {$rowNumber}: Branch UUID is required"];
        }

        if (empty($rowData['hire_date']) || !strtotime($rowData['hire_date'])) {
            return ['failed' => true, 'message' => "Row {$rowNumber}: Invalid hire date format"];
        }

        if (!empty($rowData['email']) && !filter_var($rowData['email'], FILTER_VALIDATE_EMAIL)) {
            return ['failed' => true, 'message' => "Row {$rowNumber}: Invalid email format"];
        }

        return ['failed' => false];
    }

    /**
     * Find branch by UUID or name
     */
    private function findBranch(int $accountId, string $branchIdentifier)
    {
        // First try to find by UUID
        $branch = Branch::where('account_id', $accountId)
            ->where('uuid', $branchIdentifier)
            ->first();

        // If not found by UUID, try by name
        if (!$branch) {
            $branch = Branch::where('account_id', $accountId)
                ->where('name', 'like', "%{$branchIdentifier}%")
                ->first();
        }

        return $branch;
    }

    /**
     * Find existing employee
     */
    private function findExistingEmployee(int $accountId, array $rowData)
    {
        // Check by email
        if (!empty($rowData['email'])) {
            $employee = Employee::where('account_id', $accountId)
                ->whereHas('contacts', function($q) use ($rowData) {
                    $q->where('type', 'email')->where('value', $rowData['email']);
                })->first();
            if ($employee) return $employee;
        }

        // Check by national ID
        if (!empty($rowData['national_id'])) {
            $employee = Employee::where('account_id', $accountId)
                ->where('national_id', $rowData['national_id'])
                ->first();
            if ($employee) return $employee;
        }

        // Check by biometric ID
        if (!empty($rowData['biometric_id'])) {
            $employee = Employee::where('account_id', $accountId)
                ->where('biometric_id', $rowData['biometric_id'])
                ->first();
            if ($employee) return $employee;
        }

        return null;
    }

    /**
     * Generate employee code
     */
    private function generateEmployeeCode(int $accountId): string
    {
        $prefix = 'EMP';
        $year = date('Y');

        $lastEmployee = Employee::where('account_id', $accountId)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastEmployee && $lastEmployee->employee_code) {
            $parts = explode('-', $lastEmployee->employee_code);
            $number = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        } else {
            $number = 1;
        }

        return $prefix . '-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Download sample CSV template
     */
    public function downloadSample()
    {
        try {
            $accountId = auth()->user()->account_id;
            $sampleBranch = Branch::where('account_id', $accountId)->first();
            $sampleBranchUuid = $sampleBranch ? $sampleBranch->uuid : 'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx';

            $headers = [
                'first_name', 'last_name', 'email', 'phone', 'branch_uuid',
                'department_code', 'position_code', 'hire_date',
                'national_id', 'tax_id', 'gender', 'date_of_birth', 'marital_status',
                'address', 'city', 'region', 'bank_name', 'bank_branch',
                'account_holder', 'account_number', 'biometric_id'
            ];

            $sampleData = [
                [
                    'John', 'Doe', 'john.doe@example.com', '0712345678', $sampleBranchUuid,
                    'IT001', 'DEV001', date('Y-m-d'),
                    '123456789', 'TIN123456', 'male', '1990-01-01', 'single',
                    '123 Main Street', 'Dar es Salaam', 'Dar es Salaam', 'CRDB Bank', 'Main Branch',
                    'John Doe', '00123456789', 'BIO001'
                ]
            ];

            $callback = function() use ($headers, $sampleData) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, $headers);
                foreach ($sampleData as $row) {
                    fputcsv($file, $row);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="employee_import_sample.csv"',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to download sample', ['error' => $e->getMessage()]);
            return redirect()->route('employees.import')->with('error', 'Failed to generate sample');
        }
    }
}
