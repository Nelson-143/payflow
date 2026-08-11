<?php
// database/migrations/2025_04_27_000001_add_name_to_employee_contacts.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_contacts', 'name')) {
                $table->string('name')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_contacts', function (Blueprint $table) {
            if (Schema::hasColumn('employee_contacts', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
