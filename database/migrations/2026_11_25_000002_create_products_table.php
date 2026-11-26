<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('base_price')->default(59000);
            $table->unsignedInteger('min_order')->default(1);
            $table->decimal('rating', 3, 1)->default(4.9);
            $table->unsignedInteger('reviews_count')->default(120);
            $table->string('image_url')->nullable();
            $table->string('print_technique')->default('Sablon Digital DTF');
            $table->string('material')->default('Cotton Combed 30s Reaktif');
            $table->string('etd_days')->default('1 - 3 hari kerja');
            $table->string('print_area_spec')->default('Area Cetak A3 (32 x 48 cm)');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
