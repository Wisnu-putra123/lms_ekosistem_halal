<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CourseProgressHelper;
use App\Http\Controllers\Controller;
use App\Models\AssignmentAttachment;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Enrollment;
use App\Models\MaterialView;
use App\Models\Media;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptQuestion;
use App\Models\SubmissionAttachment;
use App\Models\SubmissionFeedbackAttachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    /**
     * Menampilkan daftar seluruh enrollment peserta beserta filter & modal pendaftaran manual.
     */
    public function index(Request $request)
    {
        $query = Enrollment::with([
            'user:id,name,email,nik,institution',
            'course:id,title,code,category,status,is_paid,price',
            'progress',
            'certificate:id,enrollment_id,certificate_number,status',
            'paymentProofMedia',
            'verifier:id,name',
        ]);

        // Filter berdasarkan pelatihan
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter berdasarkan status enrollment (pending, active, rejected, completed, dropped)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan status masa akses (access_expires_at)
        if ($request->filled('access_status')) {
            if ($request->access_status === 'expired') {
                $query->whereNotNull('access_expires_at')
                      ->where('access_expires_at', '<', now());
            } elseif ($request->access_status === 'active_limited') {
                $query->whereNotNull('access_expires_at')
                      ->where('access_expires_at', '>=', now());
            } elseif ($request->access_status === 'unlimited') {
                $query->whereNull('access_expires_at');
            }
        }

        // Pencarian berdasarkan nama, email, NIK peserta, atau judul/kode pelatihan
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%")
                       ->orWhere('nik', 'like', "%{$search}%");
                })->orWhereHas('course', function ($cq) use ($search) {
                    $cq->where('title', 'like', "%{$search}%")
                       ->orWhere('code', 'like', "%{$search}%");
                });
            });
        }

        $enrollments = $query->latest('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        // Data pendukung untuk filter & form manual enrollment
        $courses = Course::orderBy('title')->get(['id', 'title', 'code', 'status']);
        $students = User::where('role', 'student')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'nik']);

        // Statistik ringkas
        $stats = [
            'total'     => Enrollment::count(),
            'pending'   => Enrollment::where('status', 'pending')->count(),
            'active'    => Enrollment::where('status', 'active')->count(),
            'rejected'  => Enrollment::where('status', 'rejected')->count(),
            'completed' => Enrollment::where('status', 'completed')->count(),
            'expired'   => Enrollment::whereNotNull('access_expires_at')
                ->where('access_expires_at', '<', now())
                ->count(),
        ];

        return view('admin.enrollments.index', compact(
            'enrollments',
            'courses',
            'students',
            'stats'
        ));
    }

    /**
     * Mendaftarkan peserta secara manual oleh Admin ke dalam pelatihan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['exists:users,id'],
            'access_expires_at' => ['nullable', 'date'],
            'allow_re_enroll' => ['nullable', 'boolean'],
        ], [
            'course_id.required' => 'Pelatihan wajib dipilih.',
            'user_ids.required' => 'Pilih minimal satu peserta.',
            'access_expires_at.date' => 'Format tanggal batas akses tidak valid.',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $allowReEnroll = (bool) ($validated['allow_re_enroll'] ?? false);

        $enrolledCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use ($validated, $course, $allowReEnroll, &$enrolledCount, &$skippedCount) {
            foreach ($validated['user_ids'] as $userId) {
                $hasActiveEnrollment = Enrollment::where('course_id', $course->id)
                    ->where('user_id', $userId)
                    ->where('status', 'active')
                    ->exists();

                if ($hasActiveEnrollment && !$allowReEnroll) {
                    $skippedCount++;
                    continue;
                }

                $enrollment = Enrollment::create([
                    'course_id' => $course->id,
                    'user_id' => $userId,
                    'enrolled_at' => now(),
                    'status' => 'active',
                    'completed_at' => null,
                    'access_expires_at' => $validated['access_expires_at'] ?? null,
                ]);

                CourseProgress::create([
                    'enrollment_id' => $enrollment->id,
                    'progress_percentage' => 0,
                    'last_activity_at' => now(),
                ]);

                $enrolledCount++;
            }
        });

        if ($enrolledCount === 0) {
            return back()->with('error', 'Tidak ada peserta baru yang didaftarkan (peserta terpilih sudah berstatus aktif di pelatihan ini).');
        }

        $message = "{$enrolledCount} peserta berhasil didaftarkan ke pelatihan \"{$course->title}\".";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} peserta dilewati karena sudah terdaftar aktif.)";
        }

        return back()->with('success', $message);
    }

    /**
     * Menampilkan detail enrollment, pengaturan waktu akses, bukti pembayaran,
     * materi yang sudah dipelajari, file submission, feedback, nilai akhir, & sertifikat.
     */
    public function show(Enrollment $enrollment)
    {
        // Relasi dasar yang selalu dibutuhkan (baik completed maupun active)
        $enrollment->load([
            'user',
            'course:id,title,code,category,status,is_paid,price',
            'progress',
            'certificate.media',
            'certificate.signedMedia',
            'paymentProofMedia',
            'verifier:id,name',
        ]);

        // URL preview sertifikat di tab baru (prioritaskan signed_media, lalu certificate_media)
        $certificatePreviewUrl = null;
        if ($enrollment->certificate) {
            $certMedia = $enrollment->certificate->signedMedia
                ?? $enrollment->certificate->media;

            if ($certMedia && !empty($certMedia->file_path)) {
                $certificatePreviewUrl = asset('storage/' . $certMedia->file_path);
            }
        }

        // Ambil & decode transcript_snapshot jika status sudah completed
        $snapshot = null;
        if ($enrollment->status === 'completed' && !empty($enrollment->transcript_snapshot)) {
            $decoded = is_array($enrollment->transcript_snapshot)
                ? $enrollment->transcript_snapshot
                : json_decode($enrollment->transcript_snapshot, true);

            if (is_array($decoded) && !empty($decoded)) {
                $snapshot = $decoded;
            }
        }

        $isSnapshot = !is_null($snapshot);

        // ============================================================
        // 1. JIKA SUDAH COMPLETED & PUNYA SNAPSHOT (DATA DIBEKUKAN)
        // ============================================================
        if ($isSnapshot) {
            // Prioritaskan nilai akhir dari snapshot / sertifikat beku
            $finalScore = null;
            if ($enrollment->certificate && !is_null($enrollment->certificate->final_score)) {
                $finalScore = (float) $enrollment->certificate->final_score;
            } elseif (isset($snapshot['final_score']) && !is_null($snapshot['final_score'])) {
                $finalScore = (float) $snapshot['final_score'];
            } elseif (isset($snapshot['average_score']) && !is_null($snapshot['average_score'])) {
                $finalScore = (float) $snapshot['average_score'];
            }

            // Tetap muat data submission & quiz attempt fisik agar lampiran/berkas masih bisa di-preview jika belum di-purge
            $submissions = AssignmentSubmission::with([
                'assignment',
                'grader:id,name',
                'attachments.media',
                'feedbackAttachments.media',
            ])
                ->where('enrollment_id', $enrollment->id)
                ->orderByDesc('attempt_number')
                ->get()
                ->groupBy('assignment_id');

            $quizAttempts = QuizAttempt::with('quiz.assignment')
                ->where('enrollment_id', $enrollment->id)
                ->orderByDesc('attempt_number')
                ->get()
                ->groupBy('quiz_id');

            $viewedMaterials = MaterialView::where('enrollment_id', $enrollment->id)
                ->get()
                ->keyBy('material_id');

            // Ambil daftar pertemuan dari snapshot (jika tersedia)
            $snapshotMeetings = collect($snapshot['meetings'] ?? []);

            return view('admin.enrollments.show', compact(
                'enrollment',
                'submissions',
                'quizAttempts',
                'viewedMaterials',
                'finalScore',
                'certificatePreviewUrl',
                'isSnapshot',
                'snapshot',
                'snapshotMeetings'
            ));
        }

        // ============================================================
        // 2. JIKA MASIH ACTIVE / BELUM ADA SNAPSHOT (DATA LIVE)
        // ============================================================
        $enrollment->load([
            'course.meetings' => function ($query) {
                $query->orderBy('meeting_number');
            },
            'course.meetings.materials' => function ($query) {
                $query->orderBy('sort_order');
            },
            'course.meetings.assignments' => function ($query) {
                $query->orderBy('id');
            },
            'course.meetings.assignments.attachments.media',
            'course.meetings.assignments.quiz',
        ]);

        $submissions = AssignmentSubmission::with([
            'assignment',
            'grader:id,name',
            'attachments.media',
            'feedbackAttachments.media',
        ])
            ->where('enrollment_id', $enrollment->id)
            ->orderByDesc('attempt_number')
            ->get()
            ->groupBy('assignment_id');

        $quizAttempts = QuizAttempt::with('quiz.assignment')
            ->where('enrollment_id', $enrollment->id)
            ->orderByDesc('attempt_number')
            ->get()
            ->groupBy('quiz_id');

        $viewedMaterials = MaterialView::where('enrollment_id', $enrollment->id)
            ->get()
            ->keyBy('material_id');

        // Jika status completed tapi snapshot kosong (fallback data lama)
        $finalScore = null;
        if ($enrollment->status === 'completed') {
            if ($enrollment->certificate && !is_null($enrollment->certificate->final_score)) {
                $finalScore = (float) $enrollment->certificate->final_score;
            } elseif (class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'calculateFinalScore')) {
                $finalScore = CourseProgressHelper::calculateFinalScore($enrollment);
            }
        }

        $snapshotMeetings = collect();

        return view('admin.enrollments.show', compact(
            'enrollment',
            'submissions',
            'quizAttempts',
            'viewedMaterials',
            'finalScore',
            'certificatePreviewUrl',
            'isSnapshot',
            'snapshot',
            'snapshotMeetings'
        ));
    }

    /**
     * Menyetujui bukti pembayaran enrollment berbayar (pending -> active).
     */
    public function approve(Enrollment $enrollment)
    {
        if ($enrollment->status !== 'pending') {
            return back()->with('error', 'Hanya pendaftaran berstatus menunggu verifikasi (pending) yang dapat disetujui.');
        }

        DB::transaction(function () use ($enrollment) {
            $enrollment->update([
                'status'           => 'active',
                'verified_by'      => Auth::id(),
                'verified_at'      => now(),
                'rejection_reason' => null,
            ]);

            if (!$enrollment->progress) {
                CourseProgress::create([
                    'enrollment_id'       => $enrollment->id,
                    'progress_percentage' => 0,
                    'last_activity_at'    => now(),
                ]);
            }
        });

        return back()->with('success', 'Pembayaran berhasil disetujui. Peserta kini memiliki akses aktif ke pelatihan.');
    }

    /**
     * Menolak bukti pembayaran enrollment berbayar (pending -> rejected) beserta alasan.
     */
    public function reject(Request $request, Enrollment $enrollment)
    {
        if ($enrollment->status !== 'pending') {
            return back()->with('error', 'Hanya pendaftaran berstatus menunggu verifikasi (pending) yang dapat ditolak.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar peserta dapat memperbaikinya.',
        ]);

        $enrollment->update([
            'status'           => 'rejected',
            'verified_by'      => Auth::id(),
            'verified_at'      => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Pembayaran telah ditolak. Peserta dapat mengunggah ulang bukti pembayaran melalui katalog.');
    }

    /**
     * Memperbarui status enrollment dan batas waktu akses (access_expires_at).
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'active', 'rejected', 'completed', 'dropped'])],
            'access_mode' => ['required', Rule::in(['unlimited', 'limited'])],
            'access_expires_at' => ['required_if:access_mode,limited', 'nullable', 'date'],
        ], [
            'access_expires_at.required_if' => 'Tanggal & waktu berakhir akses wajib diisi jika mode akses berbatas waktu dipilih.',
        ]);

        $expiresAt = $validated['access_mode'] === 'limited'
            ? $validated['access_expires_at']
            : null;

        $completedAt = $enrollment->completed_at;
        if ($validated['status'] === 'completed' && !$completedAt) {
            $completedAt = now();
        } elseif ($validated['status'] !== 'completed') {
            $completedAt = null;
        }

        $updateData = [
            'status' => $validated['status'],
            'completed_at' => $completedAt,
            'access_expires_at' => $expiresAt,
        ];

        // Simpan transcript_snapshot saat status diubah menjadi completed
        if ($validated['status'] === 'completed' && class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'buildTranscriptSnapshot')) {
            $updateData['transcript_snapshot'] = CourseProgressHelper::buildTranscriptSnapshot($enrollment, $enrollment->course_id);
        }

        $enrollment->update($updateData);

        // Sinkronkan progres jika ditandai completed
        if ($validated['status'] === 'completed' && $enrollment->progress) {
            $enrollment->progress->update([
                'progress_percentage' => 100,
                'completed_at' => $completedAt,
            ]);
        }

        return back()->with('success', 'Status kepesertaan dan waktu akses berhasil diperbarui.');
    }

    /**
     * Mengatur atau memperpanjang waktu akses (access_expires_at) secara massal per pelatihan.
     */
    public function bulkAccess(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'access_mode' => ['required', Rule::in(['unlimited', 'limited'])],
            'access_expires_at' => ['required_if:access_mode,limited', 'nullable', 'date'],
            'only_active' => ['nullable', 'boolean'],
        ], [
            'course_id.required' => 'Pelatihan wajib dipilih.',
            'access_expires_at.required_if' => 'Tanggal batas akses wajib diisi.',
        ]);

        $query = Enrollment::where('course_id', $validated['course_id']);

        if ($request->boolean('only_active', true)) {
            $query->where('status', 'active');
        }

        $expiresAt = $validated['access_mode'] === 'limited'
            ? $validated['access_expires_at']
            : null;

        $affected = $query->update([
            'access_expires_at' => $expiresAt,
        ]);

        return back()->with('success', "Waktu akses berhasil diperbarui untuk {$affected} peserta.");
    }

    /**
     * Menghitung ulang persentase progres belajar peserta.
     */
    public function recalculateProgress(Enrollment $enrollment)
    {
        if (class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'recalculate')) {
            CourseProgressHelper::recalculate($enrollment);
        } elseif (class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'updateProgress')) {
            CourseProgressHelper::updateProgress($enrollment);
        }

        return back()->with('success', 'Progres belajar peserta berhasil dihitung ulang.');
    }

    /**
     * Menghapus / mereset attempt submission tugas tertentu (Admin Override).
     */
    public function resetSubmission(Enrollment $enrollment, AssignmentSubmission $submission)
    {
        abort_if($submission->enrollment_id !== $enrollment->id, 404);

        DB::transaction(function () use ($submission, $enrollment) {
            foreach ($submission->attachments as $attachment) {
                $media = $attachment->media;
                $attachment->delete();
                if ($media && $media->file_path && Storage::disk('public')->exists($media->file_path)) {
                    Storage::disk('public')->delete($media->file_path);
                    $media->delete();
                }
            }

            foreach ($submission->feedbackAttachments as $fbAttachment) {
                $media = $fbAttachment->media;
                $fbAttachment->delete();
                if ($media && $media->file_path && Storage::disk('public')->exists($media->file_path)) {
                    Storage::disk('public')->delete($media->file_path);
                    $media->delete();
                }
            }

            $submission->delete();

            if (class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'recalculate')) {
                CourseProgressHelper::recalculate($enrollment);
            }
        });

        return back()->with('success', 'Submission tugas berhasil direset sehingga peserta dapat mengumpulkan ulang.');
    }

    /**
     * Menghapus / mereset attempt kuis tertentu (Admin Override).
     */
    public function resetQuizAttempt(Enrollment $enrollment, QuizAttempt $attempt)
    {
        abort_if($attempt->enrollment_id !== $enrollment->id, 404);

        DB::transaction(function () use ($attempt, $enrollment) {
            $attempt->attemptQuestions()->delete();
            $attempt->delete();

            if (class_exists(CourseProgressHelper::class) && method_exists(CourseProgressHelper::class, 'recalculate')) {
                CourseProgressHelper::recalculate($enrollment);
            }
        });

        return back()->with('success', 'Percobaan kuis berhasil direset sehingga peserta dapat mengerjakan ulang.');
    }

    /**
     * Menghapus seluruh file fisik submission & feedback milik enrollment tertentu.
     */
    public function purgeFiles(Enrollment $enrollment)
    {
        $deletedCount = $this->deleteEnrollmentFiles($enrollment);

        if ($deletedCount === 0) {
            return back()->with('error', 'Tidak ada berkas submission atau feedback yang tersimpan untuk peserta ini.');
        }

        return back()->with('success', "Berhasil membersihkan {$deletedCount} berkas submission, feedback, & bukti pembayaran.");
    }

    /**
     * Membersihkan file fisik submission & feedback secara massal untuk enrollment kedaluwarsa.
     */
    public function purgeExpiredFiles(Request $request)
    {
        $query = Enrollment::whereNotNull('access_expires_at')
            ->where('access_expires_at', '<', now());

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $totalFilesDeleted = 0;
        $affectedEnrollments = 0;

        $query->chunkById(100, function ($enrollments) use (&$totalFilesDeleted, &$affectedEnrollments) {
            foreach ($enrollments as $enrollment) {
                $count = $this->deleteEnrollmentFiles($enrollment);
                if ($count > 0) {
                    $totalFilesDeleted += $count;
                    $affectedEnrollments++;
                }
            }
        });

        if ($totalFilesDeleted === 0) {
            return back()->with('error', 'Tidak ditemukan berkas tersisa pada kepesertaan yang sudah kedaluwarsa.');
        }

        return back()->with('success', "Pembersihan selesai: {$totalFilesDeleted} berkas dihapus dari {$affectedEnrollments} kepesertaan yang kedaluwarsa.");
    }

    /**
     * Menghapus data enrollment beserta data dan file fisik terkait
     * (submission, feedback, dan bukti pembayaran),
     * namun tetap mempertahankan sertifikat yang sudah terbit (published).
     */
    public function destroy(Enrollment $enrollment)
    {
        $filesToDeleteAfterCommit = [];

        DB::transaction(function () use ($enrollment, &$filesToDeleteAfterCommit) {
            $submissions = AssignmentSubmission::with(['attachments.media', 'feedbackAttachments.media'])
                ->where('enrollment_id', $enrollment->id)
                ->get();

            foreach ($submissions as $submission) {
                foreach ($submission->attachments as $attachment) {
                    $media = $attachment->media;
                    $attachment->delete();

                    if ($media && $this->detachAndDeleteMediaRecord($media)) {
                        $filesToDeleteAfterCommit[] = $media->file_path;
                    }
                }

                foreach ($submission->feedbackAttachments as $fbAttachment) {
                    $media = $fbAttachment->media;
                    $fbAttachment->delete();

                    if ($media && $this->detachAndDeleteMediaRecord($media)) {
                        $filesToDeleteAfterCommit[] = $media->file_path;
                    }
                }
            }

            AssignmentSubmission::where('enrollment_id', $enrollment->id)->delete();

            $quizAttemptIds = QuizAttempt::where('enrollment_id', $enrollment->id)->pluck('id');
            if ($quizAttemptIds->isNotEmpty()) {
                QuizAttemptQuestion::whereIn('attempt_id', $quizAttemptIds)->delete();
                QuizAttempt::whereIn('id', $quizAttemptIds)->delete();
            }

            MaterialView::where('enrollment_id', $enrollment->id)->delete();
            CourseProgress::where('enrollment_id', $enrollment->id)->delete();

            $certificates = Certificate::where('enrollment_id', $enrollment->id)->get();
            foreach ($certificates as $certificate) {
                if ($certificate->status === 'published') {
                    $certificate->update(['enrollment_id' => null]);
                    continue;
                }

                $certMedia = $certificate->certificate_media_id
                    ? Media::find($certificate->certificate_media_id)
                    : null;
                $signedMedia = $certificate->signed_media_id
                    ? Media::find($certificate->signed_media_id)
                    : null;

                $certificate->delete();

                if ($certMedia && $this->detachAndDeleteMediaRecord($certMedia)) {
                    $filesToDeleteAfterCommit[] = $certMedia->file_path;
                }

                if ($signedMedia && $this->detachAndDeleteMediaRecord($signedMedia)) {
                    $filesToDeleteAfterCommit[] = $signedMedia->file_path;
                }
            }

            // Simpan referensi media bukti pembayaran lalu putuskan FK sebelum delete enrollment
            $paymentProofMedia = $enrollment->payment_proof_media_id
                ? Media::find($enrollment->payment_proof_media_id)
                : null;

            $enrollment->update(['payment_proof_media_id' => null]);
            $enrollment->delete();

            if ($paymentProofMedia && $this->detachAndDeleteMediaRecord($paymentProofMedia)) {
                $filesToDeleteAfterCommit[] = $paymentProofMedia->file_path;
            }
        });

        foreach (array_unique(array_filter($filesToDeleteAfterCommit)) as $filePath) {
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            if (Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }
        }

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Data enrollment beserta bukti pembayaran berhasil dihapus. Sertifikat yang sudah terbit (published) tetap dipertahankan.');
    }

    private function detachAndDeleteMediaRecord(Media $media): bool
    {
        $stillUsed = SubmissionAttachment::where('media_id', $media->id)->exists()
            || SubmissionFeedbackAttachment::where('media_id', $media->id)->exists()
            || AssignmentAttachment::where('media_id', $media->id)->exists()
            || Certificate::where('certificate_media_id', $media->id)
                ->orWhere('signed_media_id', $media->id)
                ->exists()
            || Enrollment::where('payment_proof_media_id', $media->id)->exists();

        if ($stillUsed) {
            return false;
        }

        $media->delete();

        return true;
    }

    private function deleteEnrollmentFiles(Enrollment $enrollment): int
    {
        $deletedFiles = 0;

        $submissions = AssignmentSubmission::with(['attachments.media', 'feedbackAttachments.media'])
            ->where('enrollment_id', $enrollment->id)
            ->get();

        DB::transaction(function () use ($enrollment, $submissions, &$deletedFiles) {
            foreach ($submissions as $submission) {
                foreach ($submission->attachments as $attachment) {
                    $media = $attachment->media;
                    $attachment->delete();

                    if ($media && $this->deleteMediaIfUnused($media)) {
                        $deletedFiles++;
                    }
                }

                foreach ($submission->feedbackAttachments as $fbAttachment) {
                    $media = $fbAttachment->media;
                    $fbAttachment->delete();

                    if ($media && $this->deleteMediaIfUnused($media)) {
                        $deletedFiles++;
                    }
                }
            }

            // Hapus juga foto/file bukti pembayaran pada enrollment ini
            if ($enrollment->payment_proof_media_id) {
                $paymentMedia = Media::find($enrollment->payment_proof_media_id);
                $enrollment->update(['payment_proof_media_id' => null]);

                if ($paymentMedia && $this->deleteMediaIfUnused($paymentMedia)) {
                    $deletedFiles++;
                }
            }
        });

        return $deletedFiles;
    }

    private function deleteMediaIfUnused($media): bool
    {
        $stillUsed = SubmissionAttachment::where('media_id', $media->id)->exists()
            || SubmissionFeedbackAttachment::where('media_id', $media->id)->exists()
            || AssignmentAttachment::where('media_id', $media->id)->exists()
            || Certificate::where('certificate_media_id', $media->id)
                ->orWhere('signed_media_id', $media->id)
                ->exists()
            || Enrollment::where('payment_proof_media_id', $media->id)->exists();

        if ($stillUsed) {
            return false;
        }

        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        if ($media->file_path && Storage::disk('local')->exists($media->file_path)) {
            Storage::disk('local')->delete($media->file_path);
        }

        $media->delete();

        return true;
    }

}
