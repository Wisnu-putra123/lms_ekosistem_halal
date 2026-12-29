<?php

namespace App\Helpers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\CourseProgress;
use App\Models\Enrollment;
use App\Models\Media;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateHelper
{
    /**
     * Otomatis membuat draf sertifikat saat enrollment selesai (progress = 100%).
     * Seluruh identitas peserta, kelas, dan snapshot kompetensi dibekukan ke tabel certificates.
     */
    public static function issueCertificate(int $enrollmentId): ?Certificate
    {
        // Di method issueCertificate()
        $enrollment = Enrollment::with([
            'course.certificateBackground',
            'course.certificateCompetencyBackground',
            'user',
            'certificate',
        ])->find($enrollmentId);

        if (!$enrollment) {
            return null;
        }

        // Cek jika sertifikat sudah pernah dibuat sebelumnya
        if ($enrollment->certificate) {
            return $enrollment->certificate;
        }

        // Pastikan progres belajar siswa benar-benar sudah >= 100%
        $progressRecord = CourseProgress::where('enrollment_id', $enrollmentId)->first();
        $progress = $progressRecord ? (float) $progressRecord->progress_percentage : 0.0;

        if ($progress < 100.0) {
            return null;
        }

        $user   = $enrollment->user;
        $course = $enrollment->course;

        $certificateNumber  = static::generateCertificateNumber($enrollment);
        $verificationCode   = static::generateVerificationCode();
        $competencyData     = static::buildCompetencySnapshot($enrollment);

        // Buat record sertifikat mandiri (self-contained) lengkap dengan arsip & snapshot nilai
        $certificate = Certificate::create([
            'enrollment_id'           => $enrollment->id,
            'certificate_number'      => $certificateNumber,
            'verification_code'       => $verificationCode,
            'issued_at'               => now(),
            // Arsip identitas peserta
            'participant_name'        => $user?->name,
            'participant_nik'         => $user?->nik,
            'participant_institution' => $user?->institution,
            // Arsip informasi pelatihan
            'course_title'            => $course?->title,
            'course_code'             => $course?->code,
            'course_category'         => $course?->category,
            // Snapshot nilai & unit kompetensi
            'final_score'             => $competencyData['final_score'],
            'competency_snapshot'     => $competencyData['modules'],
            'status'                  => 'draft',
        ]);

        // Render PDF sertifikat awal
        static::renderCertificatePdf($certificate);

        return $certificate;
    }

    /**
     * Membangun ringkasan kompetensi rata-rata per Pertemuan (Unit Kompetensi).
     * Mengutamakan data dari enrollments.transcript_snapshot jika sudah tersedia.
     */
    public static function buildCompetencySnapshot(Enrollment $enrollment): array
    {
        $items = $enrollment->transcript_snapshot['items'] ?? null;

        // Fallback: hitung langsung jika transcript_snapshot belum pernah dibekukan
        if ($items === null && $enrollment->course_id) {
            $snapshot = CourseProgressHelper::buildTranscriptSnapshot($enrollment, (int) $enrollment->course_id);
            $items    = $snapshot['items'] ?? [];
        }

        $grouped = [];
        foreach ($items ?? [] as $item) {
            $key = $item['meeting_id'] ?? ('general_' . ($item['meeting_title'] ?? 'Umum'));

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'meeting_id'     => $item['meeting_id'] ?? null,
                    'meeting_number' => $item['meeting_number'] ?? null,
                    'meeting_title'  => $item['meeting_title'] ?? 'Umum',
                    'scores'         => [],
                    'passing_scores' => [],
                ];
            }

            $grouped[$key]['scores'][]         = (float) ($item['best_score'] ?? 0.0);
            $grouped[$key]['passing_scores'][] = (float) ($item['passing_score'] ?? 70.0);
        }

        $modules     = [];
        $moduleAvgs  = [];

        foreach ($grouped as $group) {
            $count = count($group['scores']);
            if ($count === 0) {
                continue;
            }

            $avgScore     = round(array_sum($group['scores']) / $count, 2);
            $avgPassing   = round(array_sum($group['passing_scores']) / $count, 2);
            $moduleAvgs[] = $avgScore;

            $modules[] = [
                'meeting_number' => $group['meeting_number'],
                'unit_title'     => $group['meeting_title'],
                'average_score'  => $avgScore,
                'status'         => $avgScore >= $avgPassing ? 'Kompeten' : 'Belum Kompeten',
            ];
        }

        usort($modules, function ($a, $b) {
            return ($a['meeting_number'] ?? 999) <=> ($b['meeting_number'] ?? 999);
        });

        $finalScore = count($moduleAvgs) > 0 ? round(array_sum($moduleAvgs) / count($moduleAvgs), 2) : 0.0;

        return [
            'final_score' => $finalScore,
            'modules'     => $modules,
        ];
    }

    /**
     * Ubah status sertifikat menjadi 'published' (Terbit ke Student).
     */
    public static function publishCertificate(Certificate $certificate, int $approvedById): bool
    {
        return $certificate->update([
            'status'      => 'published',
            'approved_by' => $approvedById,
            'issued_at'   => $certificate->issued_at ?? now(),
        ]);
    }

    /**
     * Kembalikan status sertifikat menjadi 'draft' (Unpublish / Tarik Kembali).
     */
    public static function setToDraft(Certificate $certificate): bool
    {
        return $certificate->update([
            'status'      => 'draft',
            'approved_by' => null,
        ]);
    }

    /**
     * Regenerate file PDF sertifikat dari ulang (menghapus media lama & membuat file baru).
     * Nilai dan identitas tetap identik karena dibaca langsung dari snapshot di tabel certificates.
     */
    public static function regenerateCertificate(Certificate $certificate): Certificate
    {
        static::renderCertificatePdf($certificate);

        return $certificate->fresh();
    }

    /**
     * Render PDF sertifikat dengan overlay teks di atas gambar template background.
     */
    public static function renderCertificatePdf(Certificate $certificate): void
    {

        $certificate->load([
            'enrollment.user',
            'enrollment.course.certificateBackground',
            'enrollment.course.certificateCompetencyBackground',
            'media',
            'signedMedia',
        ]);

        $enrollment = $certificate->enrollment;
        $user       = $enrollment?->user;
        $course     = $enrollment?->course;

        // 1. Bersihkan file & record media lama (baik generated maupun signed) sebelum membuat yang baru
        if ($certificate->certificate_media_id && $certificate->media) {
            if (Storage::disk('public')->exists($certificate->media->file_path)) {
                Storage::disk('public')->delete($certificate->media->file_path);
            }
            $oldMedia = $certificate->media;
            $certificate->update(['certificate_media_id' => null]);
            $oldMedia->delete();
        }

        if ($certificate->signed_media_id && $certificate->signedMedia) {
            if (Storage::disk('public')->exists($certificate->signedMedia->file_path)) {
                Storage::disk('public')->delete($certificate->signedMedia->file_path);
            }
            $oldSignedMedia = $certificate->signedMedia;
            $certificate->update(['signed_media_id' => null]);
            $oldSignedMedia->delete();
        }

        // 2. Ambil path fisik background template secara akurat (jika relasi course masih ada)
        $bgPath = null;
        if ($course?->certificateBackground && Storage::disk('public')->exists($course->certificateBackground->file_path)) {
            $bgPath = Storage::disk('public')->path($course->certificateBackground->file_path);
        }

        $competencyBgPath = null;
        if ($course?->certificateCompetencyBackground && Storage::disk('public')->exists($course->certificateCompetencyBackground->file_path)) {
            $competencyBgPath = Storage::disk('public')->path($course->certificateCompetencyBackground->file_path);
        }

        // 3. Gunakan kolom snapshot/arsip sebagai sumber utama (fallback ke relasi jika data lama kosong)
        $studentName = $certificate->participant_name ?? $user?->name ?? 'Peserta';
        $courseTitle = $certificate->course_title ?? $course?->title ?? 'Pelatihan';
        $courseCode  = $certificate->course_code ?? $course?->code ?? 'COURSE';

        $data = [
            'certificateNumber'  => $certificate->certificate_number,
            'studentName'        => $studentName,
            'courseTitle'        => $courseTitle,
            'issuedDate'         => $certificate->issued_at ? $certificate->issued_at->format('d F Y') : now()->format('d F Y'),
            'verificationCode'   => $certificate->verification_code,
            'bgPath'             => $bgPath,
            'competencyBgPath'   => $competencyBgPath,
            'finalScore'         => $certificate->final_score,
            'competencySnapshot' => $certificate->competency_snapshot ?? [],
        ];

        // 4. Render HTML ke PDF (A4 Landscape)
        $pdf = Pdf::loadView('certificates.pdf_template', $data)
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        // 5. Penamaan file PDF unik dengan akhiran timestamp agar bebas dari cache browser/OS
        $cleanStudentName = Str::slug($studentName, '_');
        $cleanCourseCode  = Str::slug($courseCode, '_');
        $timestamp        = now()->format('YmdHis');
        $fileName         = "Sertifikat_{$cleanCourseCode}_{$cleanStudentName}_{$certificate->id}_{$timestamp}.pdf";
        $storagePath      = "certificates/{$fileName}";

        // 6. Simpan ke disk 'public'
        $pdfOutput = $pdf->output();
        Storage::disk('public')->put($storagePath, $pdfOutput);

        $fileSize = Storage::disk('public')->exists($storagePath)
            ? Storage::disk('public')->size($storagePath)
            : strlen($pdfOutput);

        // 7. Catat file ke tabel media
        $media = Media::create([
            'type'        => 'document',
            'file_name'   => $fileName,
            'file_path'   => $storagePath,
            'mime_type'   => 'application/pdf',
            'file_size'   => $fileSize,
            'uploaded_by' => $user?->id ?? $certificate->approved_by,
        ]);

        // 8. Tautkan media baru ke sertifikat
        $certificate->update([
            'certificate_media_id' => $media->id,
        ]);
    }

    /**
     * Generate nomor sertifikat resmi berurutan per bulan.
     */
    public static function generateCertificateNumber(Enrollment $enrollment): string
    {
        $courseCode = strtoupper($enrollment->course->code ?? 'GEN');
        $datePrefix = now()->format('Ym');

        $latestCount = Certificate::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count() + 1;

        $sequence = str_pad((string) $latestCount, 4, '0', STR_PAD_LEFT);

        return "CERT/{$courseCode}/{$datePrefix}/{$sequence}";
    }

    /**
     * Generate kode verifikasi unik 12 karakter (XXXX-XXXX-XXXX).
     */
    public static function generateVerificationCode(): string
    {
        do {
            $code = strtoupper(Str::random(4) . '-' . Str::random(4) . '-' . Str::random(4));
        } while (Certificate::where('verification_code', $code)->exists());

        return $code;
    }
}
