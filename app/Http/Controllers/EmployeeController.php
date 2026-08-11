<?php
// app/Http/Controllers/EmployeeController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\Bank;
use App\Models\User;
use App\Models\AuditLog;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\Employee\WelcomeMail;
use illuminate\Support\Facades\log;
use Illuminate\Support\Facades\Storage;
use App\Models\Account;



class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        // Check if account has portal enabled
        $portalEnabled = auth()->user()->account->portal_enabled ?? false;

        // Build query with filters
        $query = Employee::with(['branch', 'department', 'position', 'user'])
            ->where('account_id', $accountId);

        // Apply filters
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('position_id')) {
            $query->where('position_id', $request->position_id);
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        if ($request->filled('portal_access')) {
            if ($request->portal_access === 'with_access') {
                $query->whereNotNull('user_id');
            } elseif ($request->portal_access === 'without_access') {
                $query->whereNull('user_id');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        // Get filter data for dropdowns
        $branches = Branch::where('account_id', $accountId)->get();
        $departments = Department::where('account_id', $accountId)->get();
        $positions = Position::where('account_id', $accountId)->get();

        // Get statistics
        $stats = [
            'total' => Employee::where('account_id', $accountId)->count(),
            'active' => Employee::where('account_id', $accountId)->where('employment_status', 'active')->count(),
            'with_portal' => Employee::where('account_id', $accountId)->whereNotNull('user_id')->count(),
            'without_portal' => Employee::where('account_id', $accountId)->whereNull('user_id')->count(),
        ];

        // Paginate results
        $employees = $query->orderBy('first_name')->paginate(15)->withQueryString();

        return view('employees.index', compact('employees', 'branches', 'departments', 'positions', 'stats', 'portalEnabled'));
    }

    /**
     * Show the form for creating a new employee.
     */
   public function create()
{
    $accountId = auth()->user()->account_id;

    // Fetch the account record
    $account = Account::find($accountId);

    // Get all necessary data for forms
    $branches = Branch::where('account_id', $accountId)->get();
    $departments = Department::where('account_id', $accountId)->get();
    $positions = Position::where('account_id', $accountId)->get();
    $banks = Bank::where('account_id', $accountId)->active()->get();

    // Portal enabled flag
    $portalEnabled = !is_null($account?->portal_enabled_at);

    return view('employees.create', compact(
        'branches',
        'departments',
        'positions',
        'banks',
        'portalEnabled'
    ));
}


    /**
     * Store a newly created employee.
     *//**
 * Store a newly created employee.
 */
/**
 * Store a newly created employee.
 */
/**
 * Store a newly created employee.
 */
public function store(StoreEmployeeRequest $request)
{
    $accountId = auth()->user()->account_id;
    $subscription = \App\Models\AccountSubscription::with('plan')->where('account_id', $accountId)->first();
    if ($subscription?->plan?->employee_limit && Employee::where('account_id', $accountId)->count() >= $subscription->plan->employee_limit) {
        return back()->withInput()->with('error', "Your {$subscription->plan->name} plan allows {$subscription->plan->employee_limit} employees. Upgrade your plan to add another employee.");
    }
    DB::beginTransaction();

    try {
        $data = $request->validated();
        $data['uuid'] = Str::uuid();
        $data['account_id'] = $accountId;

        if (empty($data['employee_code'])) {
            $data['employee_code'] = $this->generateEmployeeCode($accountId);
        }

        // Handle photo upload
        if ($request->hasFile('passport_photo')) {
            $file = $request->file('passport_photo');
            $path = app(\App\Services\AssetPool::class)->store($file, (int) $accountId, 'employee-photos');
            $data['passport_photo'] = 'storage/'.$path;
        }

        // Create employee
        $employee = Employee::create($data);

        // ✅ Email contact
        if ($request->filled('email')) {
            $employee->contacts()->create([
                'type' => 'email',
                'value' => $request->email,
                'is_primary' => true
            ]);
        }

        // ✅ Phone contact
        if ($request->filled('phone')) {
            $employee->contacts()->create([
                'type' => 'phone',
                'value' => $request->phone,
                'is_primary' => true
            ]);
        }

        // ✅ Emergency contact - FIXED: Save both name and phone
        if ($request->filled('emergency_name') || $request->filled('emergency_phone')) {
            $employee->contacts()->create([
                'type' => 'emergency',
                'name' => $request->emergency_name,
                'value' => $request->emergency_phone,
                'is_primary' => false
            ]);
        }

        // ✅ Address - FIXED: Save full address
        if ($request->filled('address')) {
            $employee->addresses()->create([
                'type' => 'residential',
                'address' => $request->address,
                'city' => $request->city,
                'region' => $request->region,
                'country' => 'Tanzania'
            ]);
        }

        // ✅ Bank details
        if ($request->filled('bank_id') && $request->filled('account_number')) {
            $bank = \App\Models\Bank::find($request->bank_id);

            $employee->bankDetails()->create([
                // 'bank_id' => $request->bank_id, // REMOVED: Column does not exist
                'bank_name' => $bank?->name ?? 'Unknown Bank',
                'bank_branch' => $request->bank_branch,
                'account_name' => $request->account_holder,
                'account_number' => $request->account_number,
                'is_active' => true
            ]);
        }

        AuditLog::log(
            $accountId,
            auth()->id(),
            'created',
            $employee,
            "Created employee: {$employee->full_name} ({$employee->employee_code})"
        );

        DB::commit();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Employee creation FAILED', ['message' => \App\Support\UserError::message($e)]);

        return redirect()
            ->back()
            ->withInput()
            ->with('error', \App\Support\UserError::message($e));
    }
}
/**
     * Display the specified employee.
     *//**
 * Display the specified employee.
 */
public function show($uuid)
{
    $accountId = auth()->user()->account_id;

    // ✅ Load employee with all necessary relationships
    $employee = Employee::with([
        'branch',
        'department',
        'position',
        'user',
        // Contacts: phone, email, emergency
        'contacts' => function ($q) {
            $q->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc');
        },
        // Addresses: residential, postal, etc.
        'addresses',
        // Bank details: only active ones
        'bankDetails' => function ($q) {
            $q->where('is_active', true)->orderBy('created_at', 'desc');
        },
        // Recent attendances (for dashboard)
        'attendances' => function ($q) {
            $q->latest()->limit(30);
        },
        // Leave applications
        'leaveApplications' => function ($q) {
            $q->latest()->limit(10);
        },
        // Active loans
        'loans' => function ($q) {
            $q->whereIn('status', ['approved', 'disbursed'])->latest();
        }
    ])
    ->where('account_id', $accountId)
    ->where('uuid', $uuid)
    ->firstOrFail();

    // ✅ Extract specific contact types for easy view access
    $primaryPhone = $employee->contacts->firstWhere('type', 'phone');
    $primaryEmail = $employee->contacts->firstWhere('type', 'email');
    $emergencyContact = $employee->contacts->firstWhere('type', 'emergency');

    // ✅ Extract residential address
    $residentialAddress = $employee->addresses->firstWhere('type', 'residential');

    // ✅ Get active bank details (bank_name is stored as string)
    $activeBankDetail = $employee->bankDetails->firstWhere('is_active', true);

    // ✅ Calculate statistics for dashboard
    $stats = [
        'total_attendance_this_month' => $employee->attendances()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count(),
        'present_days_this_month' => $employee->attendances()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->whereIn('status', ['present', 'late'])
            ->count(),
        'pending_leave' => $employee->leaveApplications()
            ->where('status', 'pending')
            ->count(),
        'active_loans' => $employee->loans()
            ->whereIn('status', ['approved', 'disbursed'])
            ->count(),
    ];

    // ✅ Check if account has portal enabled
    $portalEnabled = auth()->user()->account->portal_enabled ?? false;

    // ✅ Pass all data to view
    return view('employees.show', compact(
        'employee',
        'stats',
        'portalEnabled',
        'primaryPhone',
        'primaryEmail',
        'emergencyContact',
        'residentialAddress',
        'activeBankDetail'
    ));
}

    /**
     * Show the form for editing the specified employee.
     */
   /**
 * Show the form for editing the specified employee.
 */
public function edit($uuid)
{
    $accountId = auth()->user()->account_id;
     $account = Account::find($accountId);

    $employee = Employee::with(['contacts', 'addresses', 'bankDetails'])
        ->where('account_id', $accountId)
        ->where('uuid', $uuid)
        ->firstOrFail();

    $branches = Branch::where('account_id', $accountId)->get();
    $departments = Department::where('account_id', $accountId)->get();
    $positions = Position::where('account_id', $accountId)->get();
    $banks = Bank::where('account_id', $accountId)->active()->get();

    // Use the eager-loaded collections above; calling contacts()/bankDetails()
    // here would issue extra relationship queries on the edit page.
    $emailContact = $employee->contacts
        ->where('type', 'email')
        ->where('is_primary', true)
        ->first();
    $phoneContact = $employee->contacts
        ->where('type', 'phone')
        ->where('is_primary', true)
        ->first();
    $emergencyContact = $employee->contacts->firstWhere('type', 'emergency');
    $residentialAddress = $employee->addresses->firstWhere('type', 'residential');
    $activeBankDetail = $employee->bankDetails->firstWhere('is_active', true);
     $portalEnabled = !is_null($account?->portal_enabled_at);

    return view('employees.edit', compact(
        'employee',
        'branches',
        'departments',
        'positions',
        'banks',
        'emailContact',
        'phoneContact',
        'emergencyContact',
        'residentialAddress',
        'activeBankDetail',
        'portalEnabled'
    ));
}

    /**
     * Update the specified employee.
     */
    /**
 * Update the specified employee.
 */
public function update(UpdateEmployeeRequest $request, $uuid)
{
    $accountId = auth()->user()->account_id;

    DB::beginTransaction();

    try {
        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $data = $request->validated();

        // Handle photo upload
        if ($request->hasFile('passport_photo')) {
            if ($employee->passport_photo && file_exists(public_path($employee->passport_photo))) {
                unlink(public_path($employee->passport_photo));
            }

            $file = $request->file('passport_photo');
            $path = app(\App\Services\AssetPool::class)->store($file, (int) $accountId, 'employee-photos');
            $data['passport_photo'] = 'storage/'.$path;
        }

        $employee->update($data);

        // ✅ Update email contact
        if ($request->filled('email')) {
            $employee->contacts()->updateOrCreate(
                ['type' => 'email', 'is_primary' => true],
                ['value' => $request->email]
            );
        } else {
            $employee->contacts()->where('type', 'email')->delete();
        }

        // ✅ Update phone contact
        if ($request->filled('phone')) {
            $employee->contacts()->updateOrCreate(
                ['type' => 'phone', 'is_primary' => true],
                ['value' => $request->phone]
            );
        } else {
            $employee->contacts()->where('type', 'phone')->delete();
        }

        // ✅ Update emergency contact - FIXED: Save both name and phone
        if ($request->filled('emergency_name') || $request->filled('emergency_phone')) {
            $employee->contacts()->updateOrCreate(
                ['type' => 'emergency'],
                [
                    'name' => $request->emergency_name,
                    'value' => $request->emergency_phone,
                    'is_primary' => false
                ]
            );
        } else {
            $employee->contacts()->where('type', 'emergency')->delete();
        }

        // ✅ Update address - FIXED: Save full address
        if ($request->filled('address')) {
            $employee->addresses()->updateOrCreate(
                ['type' => 'residential'],
                [
                    'address' => $request->address,
                    'city' => $request->city,
                    'region' => $request->region,
                    'country' => 'Tanzania'
                ]
            );
        } else {
            $employee->addresses()->where('type', 'residential')->delete();
        }

        // ✅ Update bank details
        if ($request->filled('bank_id') && $request->filled('account_number')) {
            // Deactivate old bank details
            $employee->bankDetails()->update(['is_active' => false]);

            // Create new active bank details
            $bank = \App\Models\Bank::find($request->bank_id);
            $employee->bankDetails()->create([
                // 'bank_id' => $request->bank_id, // REMOVED: Column does not exist
                'bank_name' => $bank?->name ?? 'Unknown Bank',
                'bank_branch' => $request->bank_branch,
                'account_name' => $request->account_holder,
                'account_number' => $request->account_number,
                'is_active' => true
            ]);
        }

        AuditLog::log(
            $accountId,
            auth()->id(),
            'updated',
            $employee,
            "Updated employee: {$employee->full_name} ({$employee->employee_code})"
        );

        DB::commit();

        return redirect()
            ->route('employees.show', $employee->uuid)
            ->with('success', 'Employee updated successfully.');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()
            ->back()
            ->withInput()
            ->with('error', \App\Support\UserError::message($e));
    }
}

    /**
     * Remove the specified employee.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        DB::beginTransaction();

        try {
            $employee = Employee::where('account_id', $accountId)
                ->where('uuid', $uuid)
                ->firstOrFail();

            if ($employee->employeePayrolls()->exists()) {
                return redirect()
                    ->back()
                    ->with('error', 'Cannot delete employee with payroll records.');
            }

            if ($employee->loans()->whereIn('status', ['approved', 'disbursed'])->exists()) {
                return redirect()
                    ->back()
                    ->with('error', 'Cannot delete employee with active loans.');
            }

            $employeeInfo = "{$employee->full_name} ({$employee->employee_code})";

            if ($employee->passport_photo && file_exists(public_path($employee->passport_photo))) {
                unlink(public_path($employee->passport_photo));
            }

            if ($employee->user) {
                $employee->user->delete();
            }

            $employee->delete();

            AuditLog::log(
                $accountId,
                auth()->id(),
                'deleted',
                $employee,
                "Deleted employee: {$employeeInfo}"
            );

            DB::commit();

            return redirect()
                ->route('employees.index')
                ->with('success', 'Employee deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Generate unique employee code
     */
    private function generateEmployeeCode($accountId)
    {
        $prefix = 'EMP';
        $year = date('Y');

        $lastEmployee = Employee::where('account_id', $accountId)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastEmployee) {
            $lastCode = explode('-', $lastEmployee->employee_code);
            $number = isset($lastCode[2]) ? intval($lastCode[2]) + 1 : 1;
        } else {
            $number = 1;
        }

        return $prefix . '-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Grant portal access to employee
     */
 /**
 * Grant portal access to employee
 */
public function grantAccess($uuid)
{
    $accountId = auth()->user()->account_id;

    // Check if account has portal enabled
    if (!auth()->user()->account->portal_enabled) {
        return response()->json([
            'success' => false,
            'message' => 'Portal access is not enabled for your account. Contact support.'
        ], 403);
    }

    DB::beginTransaction();

    try {
        // ✅ Load employee WITH primary email contact
        $employee = Employee::with(['contacts' => function ($query) {
            $query->where('type', 'email')
                  ->where('is_primary', 1)
                  ->orderBy('created_at', 'desc');
        }])
        ->where('account_id', $accountId)
        ->where('uuid', $uuid)
        ->whereNull('user_id')  // Must not have access already
        ->firstOrFail();

        // ✅ Get primary email from contacts table
        $emailContact = $employee->contacts->first();
        if (!$emailContact || empty($emailContact->value)) {
            return response()->json([
                'success' => false,
                'message' => 'No primary email found for this employee. Please add an email contact first.'
            ], 400);
        }

        // Generate secure random password
        $password = Str::random(10);

        // ✅ Create user account with email from contacts
        $user = User::create([
            'uuid' => Str::uuid(),
            'account_id' => $employee->account_id,
            'branch_id' => $employee->branch_id,
            'employee_id' => $employee->id,
            'username' => $employee->employee_code,
            'name' => $employee->full_name,
            'email' => $emailContact->value,  // ← FIXED! From contacts
            'password' => Hash::make($password),
            'status' => 'active',
            'timezone' => 'Africa/Dar_es_Salaam',
            'email_verified_at' => now(),
            'must_change_password' => true
        ]);

        // Assign employee role
        $user->assignRole('User');

        // Link user to employee
        $employee->update(['user_id' => $user->id]);

        // ✅ Send branded welcome email
        try {
            Mail::to($user->email)->send(new WelcomeMail($user, $password));
        } catch (\Exception $mailException) {
            \Log::warning('Welcome email failed for user ' . $user->id . ': ' . $mailException->getMessage());
            // Don't fail the whole process if email fails
        }

        // Log audit trail
        AuditLog::log(
            $accountId,
            auth()->id(),
            'granted_access',
            $employee,
            "Granted portal access to {$employee->full_name} ({$employee->employee_code}) - {$user->email}"
        );

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => "Portal access granted successfully to {$employee->full_name}!",
            'data' => [
                'username' => $user->username,
                'email' => $user->email,
                'sent_to' => $emailContact->value
            ]
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Employee not found or already has portal access.'
        ], 404);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Employee portal access FAILED', [
            'uuid' => $uuid,
            'account_id' => $accountId,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => \App\Support\UserError::message($e)
        ], 500);
    }
}

    /**
     * Revoke portal access from employee
     */
    public function revokeAccess($uuid)
    {
        $accountId = auth()->user()->account_id;

        DB::beginTransaction();

        try {
            $employee = Employee::where('account_id', $accountId)
                ->where('uuid', $uuid)
                ->whereNotNull('user_id')
                ->firstOrFail();

            if ($employee->user) {
                $employee->user->delete();
                $employee->update(['user_id' => null]);
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'revoked_access',
                $employee,
                "Revoked portal access from employee: {$employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Portal access revoked successfully.'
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
     * Bulk grant portal access
     */
    public function bulkGrant(Request $request)
    {
        $accountId = auth()->user()->account_id;

        if (!auth()->user()->account->portal_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Portal access is not enabled for your account.'
            ], 403);
        }

        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id'
        ]);

        $successCount = 0;
        $failedCount = 0;

        DB::beginTransaction();

        try {
            foreach ($request->employee_ids as $employeeId) {
                try {
                    $employee = Employee::where('id', $employeeId)
                        ->where('account_id', $accountId)
                        ->whereNull('user_id')
                        ->first();

                    if ($employee) {
                        $password = Str::random(10);

                        $user = User::create([
                            'uuid' => Str::uuid(),
                            'account_id' => $employee->account_id,
                            'branch_id' => $employee->branch_id,
                            'employee_id' => $employee->id,
                            'username' => $employee->employee_code,
                            'name' => $employee->full_name,
                            'email' => $employee->email,
                            'password' => Hash::make($password),
                            'status' => 'active',
                            'must_change_password' => true
                        ]);

                        $user->assignRole('User');
                        $employee->update(['user_id' => $user->id]);

                        Mail::to($user->email)->send(new WelcomeMail($user, $password));

                        $successCount++;
                    }
                } catch (\Exception $e) {
                    $failedCount++;
                    \Log::error("Failed to grant access to employee {$employeeId}: " . $e->getMessage());
                }
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'bulk_granted_access',
                auth()->user(),
                "Bulk granted portal access to {$successCount} employees, {$failedCount} failed"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Granted access to {$successCount} employees. {$failedCount} failed."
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
     * Resend welcome email
     */
    public function resendWelcomeEmail($uuid)
    {
        $accountId = auth()->user()->account_id;

        try {
            $employee = Employee::where('account_id', $accountId)
                ->where('uuid', $uuid)
                ->whereNotNull('user_id')
                ->firstOrFail();

            if (!$employee->user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee does not have a user account.'
                ], 404);
            }

            // Generate new password
            $newPassword = Str::random(10);
            $employee->user->update([
                'password' => Hash::make($newPassword),
                'must_change_password' => true
            ]);

            // Send welcome email
            Mail::to($employee->user->email)->send(new WelcomeMail($employee->user, $newPassword));

            return response()->json([
                'success' => true,
                'message' => 'Welcome email resent successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }
}
