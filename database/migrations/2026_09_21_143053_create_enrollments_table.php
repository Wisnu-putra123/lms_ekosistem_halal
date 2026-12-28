<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('enrolled_at')->useCurrent();
            $table->enum('status', ['pending', 'active', 'rejected', 'completed', 'dropped'])->default('active');
            $table->foreignId('payment_proof_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->decimal('payment_amount', 12, 2)->nullable();
            $table->timestamp('payment_submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('access_expires_at')->nullable(); // Ditambahkan: Batas waktu akses siswa setelah lulus
            $table->json('transcript_snapshot')->nullable(); // Ditambahkan: Snapshot rincian pertemuan, tugas/kuis & nilai saat lulus
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
