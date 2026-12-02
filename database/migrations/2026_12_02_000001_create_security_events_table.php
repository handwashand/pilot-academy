<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Failed sign-ins and requests the academy turned away (Settings → Security).
 * Rows are written by App\Actions\RecordSecurityEvent and cleared after
 * SecurityEvent::KEEP_DAYS. Never a password: only the email that was tried.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->string('type', 32);
            $table->string('ip', 45)->nullable()->index();
            $table->string('path', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->index();

            $table->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_events');
    }
};
