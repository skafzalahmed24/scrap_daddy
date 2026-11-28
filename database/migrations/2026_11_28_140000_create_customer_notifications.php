<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The customer's in-app notification list (bell icon): booked, confirmed, assigned, completed, cancelled, payment received ...
        Schema::create('customer_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('user_uuid', 64)->index();
            $table->string('type', 40);                       // order_booked, order_accepted, order_assigned, order_completed, order_cancelled, payment_received ...
            $table->string('title', 150);
            $table->text('body')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_uuid', 'read_at']);
        });

        // Phones / browsers that can receive push notifications (Firebase Cloud Messaging tokens)
        Schema::create('device_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('user_uuid', 64)->index();
            $table->string('token', 512)->unique();
            $table->string('platform', 20)->default('android');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_tokens');
        Schema::dropIfExists('customer_notifications');
    }
};
