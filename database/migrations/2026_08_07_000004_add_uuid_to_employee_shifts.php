<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_shifts', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->unique('uuid');
        });
        DB::table('employee_shifts')->select('id')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) DB::table('employee_shifts')->where('id', $row->id)->update(['uuid'=>(string) Str::uuid()]);
        });
    }
    public function down(): void
    {
        Schema::table('employee_shifts', function (Blueprint $table) {
            $table->dropUnique(['uuid']); $table->dropColumn('uuid');
        });
    }
};
