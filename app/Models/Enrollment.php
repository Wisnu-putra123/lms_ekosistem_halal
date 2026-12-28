<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'user_id',
        'enrolled_at',
        'status',
        'payment_proof_media_id',
        'payment_amount',
        'payment_submitted_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'completed_at',
        'access_expires_at',
        'transcript_snapshot', // Ditambahkan: Snapshot riwayat nilai saat lulus
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'payment_amount' => 'decimal:2',
        'payment_submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'completed_at' => 'datetime',
        'access_expires_at' => 'datetime',
        'transcript_snapshot' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentProofMedia()
    {
        return $this->belongsTo(Media::class, 'payment_proof_media_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function progress()
    {
        return $this->hasOne(CourseProgress::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function materialViews()
    {
        return $this->hasMany(MaterialView::class);
    }

    /**
     * Helper untuk mengecek apakah akses enrollment masih berlaku
     */
    public function isAccessValid(): bool
    {
        if ($this->status === 'active') {
            return true;
        }

        if ($this->status === 'completed') {
            // Jika tidak ada batas kedaluwarsa, anggap berlaku selamanya
            if (!$this->access_expires_at) {
                return true;
            }

            // Cek apakah tanggal sekarang belum melewati access_expires_at
            return now()->lessThanOrEqualTo($this->access_expires_at);
        }

        return false;
    }
}
