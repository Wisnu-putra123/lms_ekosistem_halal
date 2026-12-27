<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'media_id',
        'title',
        'certificate_number',
        'issuer',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
        ];
    }

    /**
     * Relasi ke Pengajar (User).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke File Sertifikat di Tabel Media Pusat.
     */
    public function media()
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * Helper URL Berkas Sertifikat.
     */
    public function getFileUrlAttribute(): ?string
    {
        if ($this->media && $this->media->file_path) {
            return asset('storage/' . $this->media->file_path);
        }

        return null;
    }
}
