<?php
// database/migrations/2024_01_01_000014_create_leave_types_table.php (Updated)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable();
            $table->integer('days_per_year');
            $table->boolean('carry_forward')->default(false);
            $table->integer('max_carry_forward')->nullable();
            $table->boolean('requires_approval')->default(true);
            $table->boolean('is_paid')->default(true);

            // New encashment fields
            $table->boolean('allow_encashment')->default(false);
            $table->enum('encashment_condition', ['end_of_year', 'termination', 'both'])->default('end_of_year');
            $table->boolean('encashment_requires_approval')->default(true);
            $table->integer('max_encashable_days')->nullable();
            $table->decimal('encashment_rate', 5, 2)->default(100); // Percentage of daily salary

            $table->timestamps();

            $table->index('account_id');
            $table->unique(['account_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
