<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->string('label', 60)->nullable()->after('user_id');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('address_id')->nullable()->after('session_token')->constrained('addresses')->nullOnDelete();
            $table->string('courier', 40)->default('JNE')->after('address_id');
            $table->string('courier_service', 100)->default('JNE Reguler')->after('courier');
            $table->unsignedInteger('shipping_cost')->default(15000)->after('courier_service');
            $table->unsignedInteger('insurance_fee')->default(1000)->after('shipping_cost');
            $table->text('delivery_note')->nullable()->after('insurance_fee');
            $table->string('payment_method', 40)->default('bca_va')->after('delivery_note');
            $table->unsignedInteger('points_redeemed')->default(0)->after('payment_method');
            $table->string('coupon_code', 40)->nullable()->after('points_redeemed');
            $table->unsignedInteger('coupon_discount')->default(0)->after('coupon_code');
        });

        Schema::table('orders', function (Blueprint $table) {
            // Kolom alamat pengiriman tersimpan langsung di tabel orders
            $table->string('shipping_recipient_name')->nullable()->after('address_id');
            $table->string('shipping_phone', 40)->nullable()->after('shipping_recipient_name');
            $table->text('shipping_full_address')->nullable()->after('shipping_phone');
            $table->string('shipping_city', 120)->nullable()->after('shipping_full_address');
            $table->string('shipping_postal_code', 20)->nullable()->after('shipping_city');

            // Kolom bukti transfer & verifikasi pembayaran oleh Admin
            $table->string('payment_proof_path')->nullable()->after('va_expired_at');
            $table->string('payment_sender_bank', 60)->nullable()->after('payment_proof_path');
            $table->string('payment_sender_name', 120)->nullable()->after('payment_sender_bank');
            $table->unsignedInteger('payment_transfer_amount')->nullable()->after('payment_sender_name');
            $table->text('payment_rejection_reason')->nullable()->after('payment_transfer_amount');
            $table->foreignId('payment_verified_by')->nullable()->after('payment_rejection_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('payment_verified_at')->nullable()->after('payment_verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_verified_by');
            $table->dropColumn([
                'shipping_recipient_name',
                'shipping_phone',
                'shipping_full_address',
                'shipping_city',
                'shipping_postal_code',
                'payment_proof_path',
                'payment_sender_bank',
                'payment_sender_name',
                'payment_transfer_amount',
                'payment_rejection_reason',
                'payment_verified_at',
            ]);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('address_id');
            $table->dropColumn([
                'courier',
                'courier_service',
                'shipping_cost',
                'insurance_fee',
                'delivery_note',
                'payment_method',
                'points_redeemed',
                'coupon_code',
                'coupon_discount',
            ]);
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn('label');
        });
    }
};
