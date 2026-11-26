<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // e.g. TKT-2026-992
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('issue_type')->default('print_defect'); // 'print_defect', 'wrong_size', 'damaged_packaging', 'other'
            $table->string('issue_title')->default('Hasil Sablon Miring / Cacat Cetak');
            $table->text('description');
            $table->string('photo_evidence_url')->nullable();
            $table->string('status')->default('under_review'); // 'submitted', 'under_review', 'approved_return', 'rejected', 'resolved'
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
