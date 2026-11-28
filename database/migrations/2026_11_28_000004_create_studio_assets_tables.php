<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_asset_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('studio_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studio_asset_category_id')
                ->constrained('studio_asset_categories')
                ->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['clipart', 'template', 'font'])->default('clipart');
            $table->string('file_path');
            $table->string('mime_type', 80)->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_assets');
        Schema::dropIfExists('studio_asset_categories');
    }
};
