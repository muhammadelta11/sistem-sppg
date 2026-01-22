<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // stock_reminder, invoice_due, anomaly_alert, approval_request, dll
            $table->string('title');
            $table->text('message');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('channel', ['dashboard', 'whatsapp', 'email', 'sms', 'all'])->default('dashboard');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // target user
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('cascade'); // target role
            $table->json('metadata')->nullable(); // data tambahan
            $table->enum('status', ['pending', 'sent', 'read', 'failed'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['role_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
}
