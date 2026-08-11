<?php
// database/migrations/2024_01_01_000010_create_company_configurations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('group'); //  social_security, tax, overtime ,hslb
            $table->string('key');
            $table->json('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();

            // Unique constraint
            $table->unique(['account_id', 'group', 'key']);

            // Indexes
            $table->index('account_id');
            $table->index('group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_configurations');
    }
};
