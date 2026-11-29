<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Produk tanpa varian
        |--------------------------------------------------------------------------
        */
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(0)->after('min_order');
            $table->unsignedInteger('low_stock_threshold')->default(5)->after('stock');
            $table->boolean('track_stock')->default(true)->after('low_stock_threshold');

            $table->index(['track_stock', 'stock']);
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Varian produk (warna/ukuran)
        |--------------------------------------------------------------------------
        */
        Schema::table('product_variants', function (Blueprint $table) {
            $table->unsignedInteger('low_stock_threshold')->default(5)->after('stock');

            $table->index(['stock']);
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Tipe perangkat / casing HP
        |--------------------------------------------------------------------------
        */
        Schema::table('device_models', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(0)->after('additional_price');
            $table->unsignedInteger('low_stock_threshold')->default(5)->after('stock');

            $table->index(['is_active', 'stock']);
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Jejak stok pada pesanan (idempotensi potong/kembali)
        |--------------------------------------------------------------------------
        */
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('stock_deducted_at')->nullable()->after('payment_verified_at');
            $table->timestamp('stock_restored_at')->nullable()->after('stock_deducted_at');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_variant_id')
                ->nullable()
                ->after('product_id')
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->foreignId('device_model_id')
                ->nullable()
                ->after('product_variant_id')
                ->constrained('device_models')
                ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Audit trail mutasi stok
        |--------------------------------------------------------------------------
        */
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->foreignId('device_model_id')->nullable()->constrained('device_models')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

            $table->string('type', 20); // in | out | adjustment | return
            $table->integer('quantity'); // signed: minus = keluar, plus = masuk
            $table->unsignedInteger('stock_before')->default(0);
            $table->unsignedInteger('stock_after')->default(0);

            $table->string('reference_type', 120)->nullable(); // App\Models\Order | admin_adjustment | stock_initial
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['product_id', 'created_at']);
            $table->index(['product_variant_id', 'created_at']);
            $table->index(['device_model_id', 'created_at']);
            $table->index(['order_id']);
            $table->index(['type', 'created_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | 6. Backfill data lama (agar toko tidak mendadak "stok habis")
        |--------------------------------------------------------------------------
        | Produk yang sudah punya varian: stok produk = total stok varian.
        | Produk tanpa varian: minimal 100 pcs. Perangkat casing: 100 pcs.
        */
        DB::table('products')->orderBy('id')->each(function ($product) {
            $variantStock = (int) DB::table('product_variants')
                ->where('product_id', $product->id)
                ->sum('stock');

            $stock = $variantStock > 0 ? $variantStock : 100;

            DB::table('products')->where('id', $product->id)->update([
                'stock' => $stock,
                'track_stock' => true,
            ]);
        });

        DB::table('device_models')->update([
            'stock' => 100,
            'low_stock_threshold' => 5,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_variant_id');
            $table->dropConstrainedForeignId('device_model_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['stock_deducted_at', 'stock_restored_at']);
        });

        Schema::table('device_models', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'stock']);
            $table->dropColumn(['stock', 'low_stock_threshold']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex(['stock']);
            $table->dropColumn('low_stock_threshold');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['track_stock', 'stock']);
            $table->dropColumn(['stock', 'low_stock_threshold', 'track_stock']);
        });
    }
};
