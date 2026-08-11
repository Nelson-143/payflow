<?php
// app/Models/PayslipTemplate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PayslipTemplate extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'template_type',
        'header_settings',
        'fields_config',
        'layout_settings',
        'color_settings',
        'font_settings',
        'is_default',
        'is_active'
    ];

    protected $casts = [
        'header_settings' => 'array',
        'fields_config' => 'array',
        'layout_settings' => 'array',
        'color_settings' => 'array',
        'font_settings' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($template) {
            if (empty($template->uuid)) {
                $template->uuid = (string) Str::uuid();
            }

            // Ensure only one default template per account
            if ($template->is_default) {
                static::where('account_id', $template->account_id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }
        });

        static::updating(function ($template) {
            if ($template->is_default) {
                static::where('account_id', $template->account_id)
                    ->where('id', '!=', $template->id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }
        });
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function payslips()
    {
        return $this->hasMany(EmployeePayslip::class);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get available fields for selection
   /**
 * Get available fields dynamically from database configurations
 */
public static function getAvailableFields()
{
    $accountId = auth()->user()->account_id;

    // Get salary components for earnings section
    $salaryComponents = SalaryComponent::where('account_id', $accountId)
        ->where('is_active', true)
        ->where('is_part_of_gross', true)
        ->orderBy('sort_order')
        ->get();

    // Get deductions for deductions section
    $deductions = Deduction::where('account_id', $accountId)
        ->where('is_active', true)
        ->orderBy('priority_order')
        ->get();

    // Get contributions for employer contributions section
    $contributions = Contribution::where('account_id', $accountId)
        ->where('is_active', true)
        ->orderBy('priority_order')
        ->get();

    return [
        'employee_details' => [
            'employee_name' => 'Employee Name',
            'employee_code' => 'Employee Code',
            'employee_position' => 'Position',
            'employee_department' => 'Department',
            'employee_branch' => 'Branch',
            'employee_joining_date' => 'Joining Date',
            'employee_bank_details' => 'Bank Details',
        ],
        'earnings' => $salaryComponents->mapWithKeys(function($component) {
            return [$component->code => $component->name];
        })->toArray(),
        'deductions' => $deductions->mapWithKeys(function($deduction) {
            return [$deduction->code => $deduction->name];
        })->toArray(),
        'employer_contributions' => $contributions->mapWithKeys(function($contribution) {
            return [$contribution->code => $contribution->name];
        })->toArray(),
        'summary' => [
            'gross_salary' => 'Gross Salary',
            'total_deductions' => 'Total Deductions',
            'net_salary' => 'Net Pay / Take Home',
            'total_employer_cost' => 'Total Employer Cost',
            'payment_date' => 'Payment Date',
            'payroll_month' => 'Payroll Month',
        ],
        'additional' => [
            'disclaimer' => 'Disclaimer Text',
            'qr_code' => 'QR Code',
            'barcode' => 'Barcode',
            'company_logo' => 'Company Logo',
            'company_details' => 'Company Details',
        ]
    ];
}


}
