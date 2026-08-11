<?php
// Your exact code here
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leave_encashments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained()->onDelete('cascade');
            $table->integer('days_encashed');
            $table->decimal('amount', 10, 2);
            $table->date('encashment_date');
            $table->enum('encashment_reason', ['end_of_year', 'termination', 'other'])->default('end_of_year');
            $table->text('remarks')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('payroll_run_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('status');
            $table->index('encashment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_encashments');
    }
};
