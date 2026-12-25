<?php

namespace App\Helpers;

use App\Helpers\CertificateHelper;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\CourseProgress;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\MaterialView;
use App\Models\QuizAttempt;

class CourseProgressHelper
{
    /**
     * Hitung ulang progres satu siswa berdasarkan enrollment_id.
     */
    public static function updateStudentProgress(int $courseId, int $enrollmentId): void
    {
        $enrollment = Enrollment::find($enrollmentId);

        if (!$enrollment) {
            return;
        }

        self::calculateAndSaveProgress($enrollment, $courseId);
    }

    /**
     * Hitung ulang progres seluruh siswa yang masih aktif di kelas.
     */
    public static function recalculateAllActiveStudentsProgress(int $courseId): void
    {
        $enrollments = Enrollment::where('course_id', $courseId)
            ->where('status', 'active')
            ->get();

        foreach ($enrollments as $enrollment) {
            self::calculateAndSaveProgress($enrollment, $courseId);
        }
    }

    /**
     * Kalkulasi progres belajar (Materi + Submission + Quiz) dan pemicu pembuatan draf sertifikat otomatis saat 100%.
     */
    private static function calculateAndSaveProgress(Enrollment $enrollment, int $courseId): void
    {
        // Proteksi: Jika enrollment sudah 'completed', jangan ubah progres atau datanya
        if ($enrollment->status === 'completed') {
            return;
        }

        // 1a. Hitung total assignment yang HANYA berstatus 'published'
        $totalAssignments = Assignment::where('course_id', $courseId)
            ->where('status', 'published')
            ->count();

        // 1b. Hitung total materi pada seluruh meeting di course ini
        $totalMaterials = Material::whereHas('meeting', function ($query) use ($courseId) {
            $query->where('course_id', $courseId);
        })->count();

        $totalRequiredItems = $totalAssignments + $totalMaterials;

        if ($totalRequiredItems === 0) {
            CourseProgress::updateOrCreate(
                ['enrollment_id' => $enrollment->id],
                [
                    'progress_percentage' => 0.00,
                    'last_activity_at'    => now(),
                    'completed_at'        => null,
                ]
            );
            return;
        }

        // 2. Hitung MATERI yang sudah dibuka/dipelajari oleh enrollment ini pada course terkait
        $viewedMaterialsCount = MaterialView::join('materials', 'materials.id', '=', 'material_views.material_id')
            ->join('meetings', 'meetings.id', '=', 'materials.meeting_id')
            ->where('meetings.course_id', $courseId)
            ->where('material_views.enrollment_id', $enrollment->id)
            ->distinct('material_views.material_id')
            ->count('material_views.material_id');

        // 3. Hitung SUBMISSION lulus KKM pada assignment 'published'
        $passedSubmissionsCount = AssignmentSubmission::join('assignments', 'assignments.id', '=', 'assignment_submissions.assignment_id')
            ->where('assignments.course_id', $courseId)
            ->where('assignments.type', 'submission')
            ->where('assignments.status', 'published')
            ->where('assignment_submissions.enrollment_id', $enrollment->id)
            ->where('assignment_submissions.status', 'graded')
            ->selectRaw('assignment_submissions.assignment_id')
            ->groupBy('assignment_submissions.assignment_id', 'assignments.passing_score')
            ->havingRaw('MAX(assignment_submissions.score) >= assignments.passing_score')
            ->get()
            ->count();

        // 4. Hitung QUIZ lulus KKM pada assignment 'published'
        $passedQuizzesCount = QuizAttempt::join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->join('assignments', 'assignments.id', '=', 'quizzes.assignment_id')
            ->where('assignments.course_id', $courseId)
            ->where('assignments.type', 'quiz')
            ->where('assignments.status', 'published')
            ->where('quiz_attempts.enrollment_id', $enrollment->id)
            ->whereIn('quiz_attempts.status', ['submitted', 'expired'])
            ->selectRaw('quizzes.assignment_id')
            ->groupBy('quizzes.assignment_id', 'assignments.passing_score')
            ->havingRaw('MAX(quiz_attempts.score) >= assignments.passing_score')
            ->get()
            ->count();

        $totalCompletedItems = $viewedMaterialsCount + $passedSubmissionsCount + $passedQuizzesCount;

        // 5. Hitung persentase progres
        $progressPercentage = min(100.00, round(($totalCompletedItems / $totalRequiredItems) * 100, 2));
        $isCompleted        = $progressPercentage >= 100.00;
        $now                = now();

        // 6. Simpan / perbarui progres ke database
        CourseProgress::updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            [
                'progress_percentage' => $progressPercentage,
                'last_activity_at'    => $now,
                'completed_at'        => $isCompleted ? $now : null,
            ]
        );

        // 7. Apabila mencapai 100%, bekukan snapshot transkrip, tandai completed, dan buat draf sertifikat
        if ($isCompleted) {
            $expiryDays         = 30;
            $transcriptSnapshot = self::buildTranscriptSnapshot($enrollment, $courseId);

            $enrollment->update([
                'status'              => 'completed',
                'completed_at'        => $now,
                'access_expires_at'   => $now->copy()->addDays($expiryDays),
                'transcript_snapshot' => $transcriptSnapshot,
            ]);

            CertificateHelper::issueCertificate($enrollment->id);
        }
    }

    /**
     * Membangun snapshot transkrip lengkap (per item tugas/kuis beserta label pertemuannya)
     * untuk dibekukan ke kolom enrollments.transcript_snapshot saat status menjadi 'completed'.
     */
    public static function buildTranscriptSnapshot(Enrollment $enrollment, int $courseId): array
    {
        $assignments = Assignment::with(['meeting', 'quiz'])
            ->where('course_id', $courseId)
            ->whereIn('status', ['published', 'closed'])
            ->orderBy('meeting_id')
            ->orderBy('id')
            ->get();

        $items       = [];
        $totalScore  = 0.0;
        $passedCount = 0;

        foreach ($assignments as $assignment) {
            $bestScore    = null;
            $attemptCount = 0;

            if ($assignment->type === 'submission') {
                $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('enrollment_id', $enrollment->id)
                    ->get();

                $attemptCount = $submissions->count();
                $gradedMax    = $submissions->where('status', 'graded')->max('score');
                $bestScore    = $gradedMax !== null ? (float) $gradedMax : null;
            } elseif ($assignment->type === 'quiz' && $assignment->quiz) {
                $attempts = QuizAttempt::where('quiz_id', $assignment->quiz->id)
                    ->where('enrollment_id', $enrollment->id)
                    ->whereIn('status', ['submitted', 'expired'])
                    ->get();

                $attemptCount = $attempts->count();
                $maxScore     = $attempts->max('score');
                $bestScore    = $maxScore !== null ? (float) $maxScore : null;
            }

            $passingScore = (float) $assignment->passing_score;
            $isPassed     = $bestScore !== null && $bestScore >= $passingScore;

            if ($isPassed) {
                $passedCount++;
            }

            $totalScore += $bestScore ?? 0.0;

            $items[] = [
                'assignment_id'  => $assignment->id,
                'meeting_id'     => $assignment->meeting_id,
                'meeting_number' => $assignment->meeting?->meeting_number,
                'meeting_title'  => $assignment->meeting?->title ?? 'Umum',
                'title'          => $assignment->title,
                'type'           => $assignment->type,
                'passing_score'  => $passingScore,
                'max_score'      => (float) $assignment->max_score,
                'best_score'     => $bestScore !== null ? round($bestScore, 2) : null,
                'attempt_count'  => $attemptCount,
                'is_passed'      => $isPassed,
            ];
        }

        $totalItems   = count($items);
        $averageScore = $totalItems > 0 ? round($totalScore / $totalItems, 2) : 0.0;

        return [
            'captured_at'   => now()->toDateTimeString(),
            'total_items'   => $totalItems,
            'passed_items'  => $passedCount,
            'average_score' => $averageScore,
            'items'         => $items,
        ];
    }
}
