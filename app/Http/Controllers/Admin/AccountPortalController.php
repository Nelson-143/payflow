<?php
// app/Http/Controllers/Admin/AccountPortalController.php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use App\Models\Account;
use App\Models\AuditLog;

class AccountPortalController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        $this->crud->setModel(Account::class);
        $this->crud->setRoute(backpack_url('account-portal'));
        $this->crud->setEntityNameStrings('account portal', 'account portal');
    }

    protected function setupListOperation()
    {
        $this->crud->addColumn([
            'name' => 'name',
            'label' => 'Company Name',
        ]);

        $this->crud->addColumn([
            'name' => 'email',
            'label' => 'Email',
        ]);

        $this->crud->addColumn([
            'name' => 'registration_number',
            'label' => 'Reg No',
        ]);

        $this->crud->addColumn([
            'name' => 'region',
            'label' => 'Region',
        ]);

        $this->crud->addColumn([
            'name' => 'portal_enabled',
            'label' => 'Portal Access',
            'type' => 'boolean',
            'options' => [
                0 => 'Disabled',
                1 => 'Enabled'
            ],
            'wrapper' => [
                'element' => 'span',
                'class' => function ($crud, $column, $entry, $related_key) {
                    if ($entry->portal_enabled) {
                        return 'badge bg-success';
                    }
                    return 'badge bg-danger';
                },
            ],
        ]);

        $this->crud->addColumn([
            'name' => 'portal_enabled_at',
            'label' => 'Enabled Date',
            'type' => 'datetime',
        ]);

        $this->crud->addColumn([
            'name' => 'portal_enabler.name',
            'label' => 'Enabled By',
        ]);

        $this->crud->addColumn([
            'name' => 'employees_count',
            'label' => 'Total Employees',
            'type' => 'number',
            'suffix' => ' employees',
        ]);

        $this->crud->addColumn([
            'name' => 'users_count',
            'label' => 'Portal Users',
            'type' => 'number',
            'suffix' => ' users',
        ]);

        // Add custom buttons
        $this->crud->addButtonFromView('line', 'toggle_portal', 'toggle_portal', 'beginning');
    }

    public function enable($id)
    {
        $account = Account::findOrFail($id);

        $account->enablePortal(backpack_user()->id);

        // Log the action
        AuditLog::log(
            $account->id,
            backpack_user()->id,
            'portal_enabled',
            $account,
            "Enabled portal access for account: {$account->name}"
        );

        \Alert::success("Portal access enabled for {$account->name}. They can now create employee user accounts.")->flash();
        return redirect()->back();
    }

    public function disable($id)
    {
        $account = Account::findOrFail($id);

        // Check if there are active portal users
        if ($account->users()->whereNotNull('employee_id')->count() > 0) {
            \Alert::warning("Cannot disable portal access. Account has active portal users. Please revoke their access first.")->flash();
            return redirect()->back();
        }

        $account->disablePortal(backpack_user()->id);

        // Log the action
        AuditLog::log(
            $account->id,
            backpack_user()->id,
            'portal_disabled',
            $account,
            "Disabled portal access for account: {$account->name}"
        );

        \Alert::warning("Portal access disabled for {$account->name}. Employees cannot log in.")->flash();
        return redirect()->back();
    }
}
