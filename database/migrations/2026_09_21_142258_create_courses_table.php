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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code')->unique();
            $table->enum('category', ['penyelia_halal', 'juleha', 'auditor_halal'])->default('penyelia_halal');
            $table->text('description')->nullable();
            $table->foreignId('thumbnail_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('certificate_bg_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('certificate_competency_bg_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('enrollment_key', 100)->unique();
            $table->boolean('is_paid')->default(false);
            $table->decimal('price', 12, 2)->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes(); // Ditambahkan: Soft delete untuk melindungi relasi historis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
