<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\MaterialView;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Menampilkan daftar course yang diikuti & katalog course yang tersedia berdasarkan kategori.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $search = $request->input('search');
        $category = $request->input('category');

        $validCategories = ['penyelia_halal', 'juleha', 'auditor_halal'];
        if (!in_array($category, $validCategories)) {
            $category = null;
        }

        // 1. Ambil seluruh enrollment milik student (active & completed) HANYA untuk course yang berstatus PUBLISHED
        $allEnrollments = Enrollment::with(['course.thumbnail', 'course.creator'])
            ->where('user_id', $userId)
            ->whereIn('status', ['active', 'completed'])
            ->whereHas('course', function ($q) use ($search, $category) {
                $q->where('status', 'published');

                if ($category) {
                    $q->where('category', $category);
                }

                if ($search) {
                    $q->where(function ($querySearch) use ($search) {
                        $querySearch->where('title', 'like', "%{$search}%")
                                    ->orWhere('code', 'like', "%{$search}%");
                    });
                }
            })
            ->latest()
            ->get();

        // Filter enrollment yang MASIH BERLAKU AKSESNYA
        $myEnrollments = $allEnrollments->filter(function ($enrollment) {
            return $enrollment->isAccessValid();
        });

        // Ambil ID course yang aksesnya masih aktif agar TIDAK muncul di katalog
        $activeCourseIds = $myEnrollments->pluck('course_id')->toArray();

        // Status enrollment pending / rejected untuk ditampilkan di kartu katalog
        $pendingOrRejectedByCourse = Enrollment::with('paymentProofMedia')
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'rejected'])
            ->whereNotIn('course_id', $activeCourseIds)
            ->latest()
            ->get()
            ->keyBy('course_id');

        // 2. Katalog Course yang tersedia untuk diambil (hanya yang berstatus published)
        $availableCourses = Course::with(['thumbnail', 'creator'])
            ->where('status', 'published')
            ->whereNotIn('id', $activeCourseIds)
            ->when($category, function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categoryLabels = [
            'penyelia_halal' => 'Penyelia Halal',
            'juleha'         => 'Juleha (Juru Sembelih Halal)',
            'auditor_halal'  => 'Auditor Halal',
        ];

        return view('student.courses.index', compact(
            'myEnrollments',
            'availableCourses',
            'pendingOrRejectedByCourse',
            'search',
            'category',
            'categoryLabels'
        ));
    }

    /**
     * Proses pendaftaran/enrollment course menggunakan enrollment key
     * (serta bukti pembayaran jika course berbayar).
     */
    public function enroll(Request $request, Course $course)
    {
        if ($course->status !== 'published') {
            return redirect()->route('student.courses.index')
                ->with('error', 'Pelatihan ini sedang diarsipkan dan tidak menerima pendaftaran baru.');
        }

        $rules = [
            'enrollment_key' => ['required', 'string'],
        ];
        $messages = [
            'enrollment_key.required' => 'Enrollment Key wajib diisi.',
        ];

        if ($course->is_paid) {
            $rules['payment_proof'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            $messages['payment_proof.required'] = 'Bukti pembayaran wajib diunggah untuk pelatihan berbayar.';
            $messages['payment_proof.mimes'] = 'Format bukti pembayaran harus PDF, JPG, JPEG, atau PNG.';
            $messages['payment_proof.max'] = 'Ukuran bukti pembayaran maksimal 5MB.';
        }

        $request->validate($rules, $messages);

        if (strtoupper($request->enrollment_key) !== strtoupper($course->enrollment_key)) {
            return back()->withErrors(['enrollment_key' => 'Enrollment Key yang Anda masukkan salah.'])->withInput();
        }

        $latestEnrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        if ($latestEnrollment && $latestEnrollment->isAccessValid()) {
            return redirect()->route('student.courses.show', $course->id)
                ->with('info', 'Anda masih memiliki akses aktif dalam pelatihan ini.');
        }

        if ($latestEnrollment && $latestEnrollment->status === 'pending') {
            return redirect()->route('student.courses.index')
                ->with('info', 'Bukti pembayaran Anda sebelumnya masih menunggu verifikasi Admin.');
        }

        // Pelatihan GRATIS: langsung aktif tanpa verifikasi Admin
        if (!$course->is_paid) {
            Enrollment::create([
                'course_id'   => $course->id,
                'user_id'     => Auth::id(),
                'enrolled_at' => now(),
                'status'      => 'active',
            ]);

            return redirect()->route('student.courses.show', $course->id)
                ->with('success', 'Berhasil mendaftar ke pelatihan ' . $course->title);
        }

        // Pelatihan BERBAYAR: simpan bukti pembayaran & status pending
        $file = $request->file('payment_proof');
        $path = $file->store('payment_proofs', 'public');
        $mediaType = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'document';

        $media = Media::create([
            'type'        => $mediaType,
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'mime_type'   => $file->getMimeType(),
            'file_size'   => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        Enrollment::create([
            'course_id'              => $course->id,
            'user_id'                => Auth::id(),
            'enrolled_at'            => now(),
            'status'                 => 'pending',
            'payment_proof_media_id' => $media->id,
            'payment_amount'         => $course->price,
            'payment_submitted_at'   => now(),
        ]);

        return redirect()->route('student.courses.index')
            ->with('success', 'Pendaftaran berhasil dikirim. Bukti pembayaran Anda sedang menunggu verifikasi Admin.');
    }

    /**
     * Unggah ulang bukti pembayaran jika enrollment sebelumnya berstatus rejected.
     */
    public function resubmitPayment(Request $request, Course $course)
    {
        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('status', 'rejected')
            ->latest()
            ->firstOrFail();

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'payment_proof.required' => 'Bukti pembayaran baru wajib diunggah.',
            'payment_proof.mimes'    => 'Format bukti pembayaran harus PDF, JPG, JPEG, atau PNG.',
            'payment_proof.max'      => 'Ukuran bukti pembayaran maksimal 5MB.',
        ]);

        $oldMedia = $enrollment->paymentProofMedia;

        $file = $request->file('payment_proof');
        $path = $file->store('payment_proofs', 'public');
        $mediaType = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'document';

        $newMedia = Media::create([
            'type'        => $mediaType,
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'mime_type'   => $file->getMimeType(),
            'file_size'   => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        $enrollment->update([
            'status'                 => 'pending',
            'payment_proof_media_id' => $newMedia->id,
            'payment_amount'         => $course->price,
            'payment_submitted_at'   => now(),
            'verified_by'            => null,
            'verified_at'            => null,
            'rejection_reason'       => null,
        ]);

        if ($oldMedia) {
            if ($oldMedia->file_path && Storage::disk('public')->exists($oldMedia->file_path)) {
                Storage::disk('public')->delete($oldMedia->file_path);
            }
            $oldMedia->delete();
        }

        return redirect()->route('student.courses.index')
            ->with('success', 'Bukti pembayaran baru berhasil diunggah ulang dan sedang menunggu verifikasi Admin.');
    }

    /**
     * Menampilkan isi materi & pertemuan dari course yang di-enroll.
     */
    public function show(Course $course)
    {
        if ($course->status !== 'published') {
            return redirect()->route('student.courses.index')
                ->with('error', 'Pelatihan ini sedang diarsipkan atau tidak tersedia untuk diakses.');
        }

        $userId = Auth::id();

        $enrollment = Enrollment::with('progress')
            ->where('course_id', $course->id)
            ->where('user_id', $userId)
            ->latest()
            ->first();

        $course->load([
            'meetings.materials',
            'meetings.assignments.quiz',
            'thumbnail',
            'creator',
            'instructors'
        ]);

        $viewedMaterialIds = $enrollment
            ? MaterialView::where('enrollment_id', $enrollment->id)
                ->pluck('material_id')
                ->toArray()
            : [];

        return view('student.courses.show', compact(
            'course',
            'enrollment',
            'viewedMaterialIds'
        ));
    }
}
