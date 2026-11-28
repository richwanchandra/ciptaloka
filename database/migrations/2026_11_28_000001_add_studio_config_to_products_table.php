<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_customizable')->default(true)->after('is_featured');
            $table->boolean('requires_device_model')->default(false)->after('is_customizable');
            $table->string('mockup_type', 40)->default('shirt')->after('requires_device_model');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_customizable', 'requires_device_model', 'mockup_type']);
        });
    }
};
