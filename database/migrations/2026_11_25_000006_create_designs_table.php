<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('title')->default('Kreasi Spesial Kaos RedMango');
            $table->string('preview_image_url')->nullable();
            $table->string('custom_text')->nullable()->default('KREASI SPESIAL');
            $table->string('text_color')->default('#F26B45');
            $table->string('side')->default('depan'); // 'depan' | 'belakang'
            $table->integer('rotation')->default(0);
            $table->decimal('scale', 3, 2)->default(1.00);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
