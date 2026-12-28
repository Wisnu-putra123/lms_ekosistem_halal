<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\EnrollmentController as AdminEnrollmentController;

use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\SubmissionController;
use App\Http\Controllers\Teacher\MeetingController;
use App\Http\Controllers\Teacher\MaterialController;
use App\Http\Controllers\Teacher\SubmissionGradingController;
use App\Http\Controllers\Teacher\QuizController;
use App\Http\Controllers\Teacher\QuestionController;
use App\Http\Controllers\Teacher\GradebookController;
use App\Http\Controllers\Teacher\TeacherDashboardController;

use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\MaterialController as StudentMaterialController;
use App\Http\Controllers\Student\TaskSubmissionController;
use App\Http\Controllers\Student\StudentQuizController;
use App\Http\Controllers\Student\StudentGradebookController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;

use Illuminate\Support\Facades\Route;

// Redirect root to home
Route::get('/', function () {
    return redirect()->route('home');
});

// Home Page
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route Publik Verifikasi Sertifikat
Route::get('/verify-certificate/{code?}', [CertificateVerificationController::class, 'verify'])->name('certificates.verify');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    // CRUD Sertifikat Pengajar (khusus Teacher pada halaman profilnya)
    Route::post('/profile/teacher-certificates', [ProfileController::class, 'storeTeacherCertificate'])->name('profile.teacher-certificates.store');
    Route::put('/profile/teacher-certificates/{certificate}', [ProfileController::class, 'updateTeacherCertificate'])->name('profile.teacher-certificates.update');
    Route::delete('/profile/teacher-certificates/{certificate}', [ProfileController::class, 'destroyTeacherCertificate'])->name('profile.teacher-certificates.destroy');
    
    // =========================================================================
    // ADMIN ROUTES
    // =========================================================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Pengguna (Admin)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.updatePassword');
        Route::delete('/users/{user}/photo', [UserController::class, 'destroyPhoto'])->name('users.photo.destroy');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
        Route::post('/certificates/{certificate}/toggle-status', [AdminCertificateController::class, 'toggleStatus'])->name('certificates.toggle-status');
        Route::post('/certificates/bulk-status', [AdminCertificateController::class, 'bulkStatus'])->name('certificates.bulk-status');
        Route::match(['get', 'post'], '/certificates/download-zip', [AdminCertificateController::class, 'downloadZip'])->name('certificates.download-zip');
        Route::post('/certificates/{certificate}/upload-signed', [AdminCertificateController::class, 'uploadSigned'])->name('certificates.upload-signed');
        Route::post('/certificates/bulk-upload-signed', [AdminCertificateController::class, 'bulkUploadSigned'])->name('certificates.bulk-upload-signed');
        Route::post('/certificates/{certificate}/regenerate', [AdminCertificateController::class, 'regenerate'])->name('certificates.regenerate');

        // Manajemen Pelatihan (Courses)
        Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}', [AdminCourseController::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/edit', [AdminCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');
        Route::post('/courses/{course}/regenerate-key', [AdminCourseController::class, 'regenerateKey'])->name('courses.regenerateKey');

        Route::get('/enrollments', [AdminEnrollmentController::class, 'index'])->name('enrollments.index');
        Route::post('/enrollments', [AdminEnrollmentController::class, 'store'])->name('enrollments.store');
        Route::post('/enrollments/bulk-access', [AdminEnrollmentController::class, 'bulkAccess'])->name('enrollments.bulkAccess');
        Route::get('/enrollments/{enrollment}', [AdminEnrollmentController::class, 'show'])->name('enrollments.show');
        Route::put('/enrollments/{enrollment}', [AdminEnrollmentController::class, 'update'])->name('enrollments.update');
        Route::patch('/enrollments/{enrollment}/approve', [AdminEnrollmentController::class, 'approve'])->name('enrollments.approve');
        Route::patch('/enrollments/{enrollment}/reject', [AdminEnrollmentController::class, 'reject'])->name('enrollments.reject');
        Route::post('/enrollments/{enrollment}/recalculate', [AdminEnrollmentController::class, 'recalculateProgress'])->name('enrollments.recalculate');
        Route::delete('/enrollments/{enrollment}/submissions/{submission}', [AdminEnrollmentController::class, 'resetSubmission'])->name('enrollments.submissions.reset');
        Route::delete('/enrollments/{enrollment}/quiz-attempts/{attempt}', [AdminEnrollmentController::class, 'resetQuizAttempt'])->name('enrollments.quizAttempts.reset');
        Route::delete('/enrollments/{enrollment}', [AdminEnrollmentController::class, 'destroy'])->name('enrollments.destroy');
        Route::post('/enrollments/purge-expired-files', [AdminEnrollmentController::class, 'purgeExpiredFiles'])->name('enrollments.purgeExpiredFiles');
        Route::delete('/enrollments/{enrollment}/purge-files', [AdminEnrollmentController::class, 'purgeFiles'])->name('enrollments.purgeFiles');
    });

    // =========================================================================
    // STUDENT ROUTES
    // =========================================================================
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // Rute Katalog & Pendaftaran (TIDAK dibatasi course.access.valid)
        Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/category/{category}', [StudentCourseController::class, 'index'])->name('courses.category');
        Route::post('/courses/{course}/enroll', [StudentCourseController::class, 'enroll'])->name('courses.enroll');

        // Route Sertifikat Student
        Route::get('/certificates', [StudentCertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{id}', [StudentCertificateController::class, 'show'])->name('certificates.show');
        Route::get('/certificates/{id}/download', [StudentCertificateController::class, 'download'])->name('certificates.download');

        Route::post('/courses/{course}/resubmit-payment', [StudentCourseController::class, 'resubmitPayment'])->name('courses.resubmitPayment');

        // Rute yang WAJIB memiliki akses kelas aktif
        Route::middleware('course.access.valid')->group(function () {
            Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');

            Route::get('/courses/{course}/gradebook', [StudentGradebookController::class, 'show'])->name('courses.gradebook');
            Route::get('/courses/{course}/gradebook/assignments/{assignment}/details', [StudentGradebookController::class, 'detail'])->name('courses.gradebook.detail');

            // Rute Materi, Tugas, dan Kuis yang WAJIB berada dalam jadwal pertemuan aktif
            Route::middleware('meeting.accessible')->group(function () {
                Route::get('/materials/{material}', [StudentMaterialController::class, 'show'])->name('materials.show');

                Route::get('/submissions/{assignment}', [TaskSubmissionController::class, 'show'])->name('submissions.show');

                Route::get('/quizzes/{assignment}', [StudentQuizController::class, 'show'])->name('quizzes.show');
                Route::get('/quizzes/{assignment}/attempts/{attempt}', [StudentQuizController::class, 'attempt'])->name('quizzes.attempt');
                Route::post('/quizzes/{assignment}/attempts/{attempt}/save-answer', [StudentQuizController::class, 'saveAnswer'])->name('quizzes.saveAnswer');
                Route::post('/quizzes/{assignment}/attempts/{attempt}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
                Route::get('/quizzes/{assignment}/attempts/{attempt}/result', [StudentQuizController::class, 'result'])->name('quizzes.result');

                Route::middleware('assignment.open')->group(function () {
                    Route::post('/submissions/{assignment}', [TaskSubmissionController::class, 'store'])->name('submissions.store');
                    Route::put('/submissions/{assignment}/{submission}', [TaskSubmissionController::class, 'update'])->name('submissions.update');
                    Route::delete('/submissions/{assignment}/{submission}', [TaskSubmissionController::class, 'destroy'])->name('submissions.destroy');
                    Route::post('/quizzes/{assignment}/start', [StudentQuizController::class, 'start'])->name('quizzes.start');
                });
            });
        });
    });

    // =========================================================================
    // TEACHER ROUTES
    // =========================================================================
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // Daftar Kelas & Pembuatan Kelas Baru (TIDAK dibatasi teacher.course.access)
        Route::get('/courses', [TeacherCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/category/{category}', [TeacherCourseController::class, 'index'])->name('courses.category');
        Route::get('/courses/create', [TeacherCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [TeacherCourseController::class, 'store'])->name('courses.store');

        // Rute yang WAJIB dimiliki / diampu oleh Teacher tersebut
        Route::middleware('teacher.course.access')->group(function () {
            
            // Detail & Pengaturan Course
            Route::get('/courses/{course}', [TeacherCourseController::class, 'show'])->name('courses.show');
            Route::get('/courses/{course}/edit', [TeacherCourseController::class, 'edit'])->name('courses.edit');
            Route::put('/courses/{course}', [TeacherCourseController::class, 'update'])->name('courses.update');
            Route::delete('/courses/{course}', [TeacherCourseController::class, 'destroy'])->name('courses.destroy');
            Route::post('/courses/{course}/regenerate-key', [TeacherCourseController::class, 'regenerateKey'])->name('courses.regenerateKey');

            // CRUD Pertemuan (Meetings)
            Route::post('/courses/{course}/meetings', [MeetingController::class, 'store'])->name('courses.meetings.store');
            Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
            Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');

            // Manajemen Materi (Materials)
            Route::get('/meetings/{meeting}/materials/create', [MaterialController::class, 'create'])->name('meetings.materials.create');
            Route::post('/meetings/{meeting}/materials', [MaterialController::class, 'store'])->name('meetings.materials.store');
            Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
            Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
            Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
            Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

            // Manajemen Assignment Submission
            Route::get('/meetings/{meeting}/assignments/create', [SubmissionController::class, 'create'])->name('meetings.assignments.create');
            Route::post('/meetings/{meeting}/assignments', [SubmissionController::class, 'store'])->name('meetings.assignments.store');
            Route::get('/assignments/{assignment}', [SubmissionController::class, 'show'])->name('assignments.show');
            Route::get('/assignments/{assignment}/edit', [SubmissionController::class, 'edit'])->name('assignments.edit');
            Route::put('/assignments/{assignment}', [SubmissionController::class, 'update'])->name('assignments.update');
            Route::delete('/assignments/{assignment}', [SubmissionController::class, 'destroy'])->name('assignments.destroy');

            // Penilaian Submission & Gradebook
            Route::get('/submissions/{submission}/grade', [SubmissionGradingController::class, 'edit'])->name('submissions.grade');
            Route::put('/submissions/{submission}/grade', [SubmissionGradingController::class, 'update'])->name('submissions.update-grade');
            Route::get('/submissions/{submission}/media/{media}/download', [SubmissionGradingController::class, 'downloadMedia'])->name('submissions.media.download');
            Route::delete('/submissions/{submission}', [SubmissionGradingController::class, 'destroy'])->name('submissions.destroy');

            Route::get('/courses/{course}/gradebook', [GradebookController::class, 'show'])->name('courses.gradebook.show');
            Route::get('/courses/{course}/gradebook/export', [GradebookController::class, 'exportCsv'])->name('courses.gradebook.export');
            Route::get('/courses/{course}/gradebook/assignments/{assignment}/enrollments/{enrollment}', [GradebookController::class, 'studentDetail'])->name('courses.gradebook.student_detail');

            // Manajemen Quiz & Attempt
            Route::get('/meetings/{meeting}/quizzes/create', [QuizController::class, 'create'])->name('meetings.quizzes.create');
            Route::post('/meetings/{meeting}/quizzes', [QuizController::class, 'store'])->name('meetings.quizzes.store');
            Route::get('/quizzes/{assignment}', [QuizController::class, 'show'])->name('quizzes.show');
            Route::get('/quizzes/{assignment}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
            Route::put('/quizzes/{assignment}', [QuizController::class, 'update'])->name('quizzes.update');
            Route::delete('/quizzes/{assignment}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
            Route::get('/quiz-attempts/{attempt}', [QuizController::class, 'showAttempt'])->name('quizzes.attempts.show');
            Route::delete('/quiz-attempts/{attempt}', [QuizController::class, 'destroyAttempt'])->name('quizzes.attempts.destroy');

            // Bank Soal (Questions)
            Route::get('/quizzes/{assignment}/questions/create', [QuestionController::class, 'create'])->name('quizzes.questions.create');
            Route::post('/quizzes/{assignment}/questions', [QuestionController::class, 'store'])->name('quizzes.questions.store');
            Route::get('/quizzes/{assignment}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('quizzes.questions.edit');
            Route::put('/quizzes/{assignment}/questions/{question}', [QuestionController::class, 'update'])->name('quizzes.questions.update');
            Route::delete('/quizzes/{assignment}/questions/{question}', [QuestionController::class, 'destroy'])->name('quizzes.questions.destroy');
        });
    });
});