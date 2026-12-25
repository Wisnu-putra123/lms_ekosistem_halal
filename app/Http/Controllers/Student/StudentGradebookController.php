<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentGradebookController extends Controller
{
    /**
     * Tampilkan Matriks Rekap Nilai Student untuk Course tertentu.
     */
    public function show(Request $request, Course $course)
    {
        $userId = Auth::id();

        // 1. Ambil seluruh riwayat Enrollment milik student di course ini
        $allEnrollments = Enrollment::where('course_id', $course->id)
            ->where('user_id', $userId)
            ->orderBy('enrolled_at', 'desc')
            ->get();

        if ($allEnrollments->isEmpty()) {
            abort(403, 'Anda belum pernah terdaftar dalam course ini.');
        }

        // 2. Tentukan Enrollment yang dipilih (Default: Enrollment Aktif / Terbaru)
        $selectedEnrollmentId = $request->input('enrollment_id');
        $currentEnrollment = null;

        if ($selectedEnrollmentId) {
            $currentEnrollment = $allEnrollments->firstWhere('id', $selectedEnrollmentId);
        }

        if (!$currentEnrollment) {
            $currentEnrollment = $allEnrollments->firstWhere('status', 'active') ?? $allEnrollments->first();
        }

        $isSnapshot = false;
        $snapshot   = is_array($currentEnrollment->transcript_snapshot)
            ? $currentEnrollment->transcript_snapshot
            : null;

        // 3. Cek sumber data: jika completed/expired dan transcript_snapshot tersedia -> baca dari snapshot
        if (
            in_array($currentEnrollment->status, ['completed', 'expired'], true)
            && !empty($snapshot)
            && !empty($snapshot['items'])
        ) {
            $isSnapshot   = true;
            $gradebookRows = collect($snapshot['items'])->map(function ($item) {
                return [
                    'assignment_id'  => $item['assignment_id'] ?? null,
                    'title'          => $item['title'] ?? '-',
                    'meeting_number' => $item['meeting_number'] ?? '-',
                    'meeting_title'  => $item['meeting_title'] ?? 'Umum',
                    'type'           => $item['type'] ?? 'submission',
                    'passing_score'  => (float) ($item['passing_score'] ?? 0),
                    'max_score'      => (float) ($item['max_score'] ?? 100),
                    'score'          => isset($item['best_score']) ? (float) $item['best_score'] : null,
                    'attempt_count'  => (int) ($item['attempt_count'] ?? 0),
                    'is_passed'      => (bool) ($item['is_passed'] ?? false),
                ];
            })->values();

            $totalPassed  = (int) ($snapshot['passed_items'] ?? $gradebookRows->where('is_passed', true)->count());
            $averageScore = (float) ($snapshot['average_score'] ?? 0);
        } else {
            // 4. Jika masih active (atau snapshot belum tersedia), baca data live dari database
            $assignments = Assignment::with('meeting')
                ->where('course_id', $course->id)
                ->whereIn('status', ['published', 'closed'])
                ->whereNull('deleted_at')
                ->orderBy('meeting_id', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $userSubmissions = AssignmentSubmission::whereIn('assignment_id', $assignments->where('type', 'submission')->pluck('id'))
                ->where('enrollment_id', $currentEnrollment->id)
                ->get();

            $userQuizAttempts = QuizAttempt::join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
                ->whereIn('quizzes.assignment_id', $assignments->where('type', 'quiz')->pluck('id'))
                ->where('quiz_attempts.enrollment_id', $currentEnrollment->id)
                ->whereIn('quiz_attempts.status', ['submitted', 'expired'])
                ->select('quiz_attempts.*', 'quizzes.assignment_id')
                ->get();

            $gradebookRows = collect();
            $totalPassed   = 0;
            $totalEvaluated = 0;
            $sumScores     = 0;

            foreach ($assignments as $assignment) {
                if ($assignment->type === 'submission') {
                    $itemSubmissions = $userSubmissions->where('assignment_id', $assignment->id);
                    $bestScore       = $itemSubmissions->where('status', 'graded')->max('score');
                    $attemptCount    = $itemSubmissions->count();
                } else {
                    $itemAttempts = $userQuizAttempts->where('assignment_id', $assignment->id);
                    $bestScore    = $itemAttempts->max('score');
                    $attemptCount = $itemAttempts->count();
                }

                $isPassed = !is_null($bestScore) && $bestScore >= $assignment->passing_score;

                if ($isPassed) {
                    $totalPassed++;
                }

                if (!is_null($bestScore)) {
                    $sumScores += $bestScore;
                    $totalEvaluated++;
                }

                $gradebookRows->push([
                    'assignment_id'  => $assignment->id,
                    'title'          => $assignment->title,
                    'meeting_number' => $assignment->meeting?->meeting_number ?? '-',
                    'meeting_title'  => $assignment->meeting?->title ?? 'Umum',
                    'type'           => $assignment->type,
                    'passing_score'  => (float) $assignment->passing_score,
                    'max_score'      => (float) $assignment->max_score,
                    'score'          => !is_null($bestScore) ? (float) $bestScore : null,
                    'attempt_count'  => $attemptCount,
                    'is_passed'      => $isPassed,
                ]);
            }

            $averageScore = $totalEvaluated > 0 ? round($sumScores / $totalEvaluated, 2) : 0;
        }

        return view('student.gradebook.show', compact(
            'course',
            'allEnrollments',
            'currentEnrollment',
            'gradebookRows',
            'isSnapshot',
            'totalPassed',
            'averageScore'
        ));
    }

    /**
     * Tampilkan Rincian Seluruh Attempt Student pada Item Tugas / Kuis Tertentu.
     */
    public function detail(Request $request, Course $course, Assignment $assignment)
    {
        $userId = Auth::id();

        $enrollmentId = $request->input('enrollment_id');
        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $userId)
            ->when($enrollmentId, function ($q) use ($enrollmentId) {
                $q->where('id', $enrollmentId);
            })
            ->firstOrFail();

        $attempts = collect();

        if ($assignment->type === 'submission') {
            $attempts = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('enrollment_id', $enrollment->id)
                ->orderBy('attempt_number', 'desc')
                ->get();
        } else {
            $quiz = $assignment->quiz;
            if ($quiz) {
                $attempts = QuizAttempt::where('quiz_id', $quiz->id)
                    ->where('enrollment_id', $enrollment->id)
                    ->orderBy('attempt_number', 'desc')
                    ->get();
            }
        }

        return view('student.gradebook.detail', compact('course', 'assignment', 'enrollment', 'attempts'));
    }
}
