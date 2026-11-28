<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_models', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 60);
            $table->string('model_name', 120);
            $table->string('slug')->unique();
            $table->string('camera_mask_path')->nullable();
            $table->json('print_area_override')->nullable();
            $table->integer('additional_price')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['brand', 'is_active']);
        });

        Schema::create('device_model_product', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('device_model_id')->constrained('device_models')->cascadeOnDelete();
            $table->primary(['product_id', 'device_model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_model_product');
        Schema::dropIfExists('device_models');
    }
};
