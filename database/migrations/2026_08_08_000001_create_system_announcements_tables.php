<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_announcements', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title', 120)->nullable();
            $table->text('message');
            $table->string('style', 20)->default('success');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('system_announcement_dismissals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('system_announcement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('dismissed_at');
            $table->unique(['system_announcement_id', 'user_id'], 'announcement_user_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_announcement_dismissals');
        Schema::dropIfExists('system_announcements');
    }
};
