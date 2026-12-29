<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'code',
        'category',
        'description',
        'thumbnail_media_id',
        'certificate_bg_media_id',
        'certificate_competency_bg_media_id',
        'enrollment_key',
        'is_paid',
        'price',
        'status',
        'created_by',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Helper untuk menampilkan harga dalam format Rupiah atau "Gratis"
     */
    public function getFormattedPriceAttribute(): string
    {
        if (!$this->is_paid || (float) $this->price <= 0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Helper untuk label kategori manusiawi
     */
    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'penyelia_halal' => 'Penyelia Halal',
            'juleha' => 'Juleha (Juru Sembelih Halal)',
            'auditor_halal' => 'Auditor Halal',
            default => 'Penyelia Halal',
        };
    }

    /**
     * Scope query berdasarkan kategori
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Helper untuk membuat enrollment key acak (contoh: HALAL-8A2B9C)
     */
    public static function generateEnrollmentKey(): string
    {
        do {
            $key = 'HALAL-' . strtoupper(Str::random(6));
        } while (self::where('enrollment_key', $key)->exists());

        return $key;
    }

    /**
     * Relasi ke Pengajar yang membuat kursus
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke Media (Thumbnail)
     */
    public function thumbnail()
    {
        return $this->belongsTo(Media::class, 'thumbnail_media_id');
    }

    /**
     * Relasi ke media background sertifikat (halaman awal).
     */
    public function certificateBackground()
    {
        return $this->belongsTo(Media::class, 'certificate_bg_media_id');
    }

    /**
     * Relasi ke media background sertifikat (halaman kompetensi).
     */
    public function certificateCompetencyBackground()
    {
        return $this->belongsTo(Media::class, 'certificate_competency_bg_media_id');
    }

    /**
     * Relasi ke Pertemuan (Meetings)
     */
    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }

    /**
     * Relasi ke Pendaftaran Siswa (Enrollments)
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Relasi ke Pengajar Tambahan (Bisa ditulis tanpa type hint)
     */
    public function instructors()
    {
        return $this->belongsToMany(User::class, 'course_instructors', 'course_id', 'user_id')->withTimestamps();
    }
}
