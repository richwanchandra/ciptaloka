<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_token', 80)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->foreignId('device_model_id')->nullable()->constrained('device_models')->nullOnDelete();
            $table->foreignId('design_id')->nullable()->constrained('designs')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->json('product_snapshot');
            $table->json('design_snapshot')->nullable();
            $table->string('raw_file_path')->nullable();
            $table->string('preview_image_path')->nullable();
            $table->text('customization_notes')->nullable();
            $table->timestamps();
        });

        Schema::table('designs', function (Blueprint $table) {
            $table->foreignId('device_model_id')->nullable()->after('product_id')->constrained('device_models')->nullOnDelete();
            $table->string('raw_file_path')->nullable()->after('preview_image_url');
            $table->string('preview_file_path')->nullable()->after('raw_file_path');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->json('product_snapshot')->nullable()->after('design_id');
            $table->json('design_snapshot')->nullable()->after('product_snapshot');
            $table->string('raw_file_path')->nullable()->after('image_url');
            $table->string('preview_image_path')->nullable()->after('raw_file_path');
            $table->text('customization_notes')->nullable()->after('preview_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['product_snapshot', 'design_snapshot', 'raw_file_path', 'preview_image_path', 'customization_notes']);
        });
        Schema::table('designs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('device_model_id');
            $table->dropColumn(['raw_file_path', 'preview_file_path']);
        });
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
