<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Every email the site tried to send, so admins can see what went out and why something failed.
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index();
            $table->string('to', 190);
            $table->string('subject', 250);
            $table->string('status', 10)->index(); // sent | failed
            $table->text('error')->nullable();
            $table->timestamps();
        });

        // Password reset tokens for portal cadres (kept apart from CMS users' tokens).
        Schema::create('cadre_password_resets', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cadre_password_resets');
        Schema::dropIfExists('mail_logs');
    }
};
