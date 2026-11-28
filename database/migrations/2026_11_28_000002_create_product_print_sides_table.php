<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_print_sides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('side_key', 40)->default('depan');
            $table->string('label');
            $table->string('description')->nullable();
            $table->string('mockup_image_path')->nullable();
            $table->decimal('area_top_pct', 5, 2)->default(20.00);
            $table->decimal('area_left_pct', 5, 2)->default(25.00);
            $table->decimal('area_width_pct', 5, 2)->default(50.00);
            $table->decimal('area_height_pct', 5, 2)->default(62.00);
            $table->unsignedInteger('min_image_width_px')->default(300);
            $table->unsignedInteger('min_image_height_px')->default(300);
            $table->unsignedInteger('max_file_size_kb')->default(25600);
            $table->unsignedInteger('extra_price')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_print_sides');
    }
};
