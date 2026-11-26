<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. CPT-2026-001
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete();
            $table->string('status')->default('in_production'); // 'pending_payment', 'processing', 'in_production', 'quality_check', 'shipped', 'delivered', 'cancelled'
            $table->string('payment_status')->default('paid'); // 'pending', 'paid', 'failed'
            $table->string('payment_method')->default('bca_va');
            $table->string('va_number')->nullable()->default('8849 2010 3982 1102');
            $table->dateTime('va_expired_at')->nullable();
            $table->unsignedInteger('subtotal')->default(59000);
            $table->unsignedInteger('shipping_cost')->default(15000);
            $table->unsignedInteger('insurance_fee')->default(1000);
            $table->unsignedInteger('points_redeemed')->default(2000);
            $table->unsignedInteger('points_discount')->default(20000);
            $table->unsignedInteger('total_amount')->default(55000);
            $table->string('courier')->default('JNE');
            $table->string('courier_service')->default('Reguler (1-2 hari)');
            $table->string('tracking_number')->nullable()->default('JNE-8829103982');
            $table->string('estimated_delivery')->nullable()->default('26 - 27 Nov 2026');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
