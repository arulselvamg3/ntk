<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Phones and computers that said yes to notifications, and what was sent. */
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type', 10);              // cadre | user (CMS staff)
            $table->unsignedBigInteger('owner_id');
            $table->text('endpoint');
            $table->char('endpoint_hash', 64)->unique();
            $table->string('p256dh', 200);
            $table->string('auth', 100);
            $table->string('device', 120)->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();
            $table->index(['owner_type', 'owner_id']);
        });

        Schema::create('push_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40);
            $table->string('title', 150);
            $table->string('body', 300)->nullable();
            $table->string('url', 300)->nullable();
            $table->string('audience', 120)->nullable();
            $table->unsignedInteger('sent')->default(0);
            $table->unsignedInteger('failed')->default(0);
            $table->string('sent_by', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_logs');
        Schema::dropIfExists('push_subscriptions');
    }
};
