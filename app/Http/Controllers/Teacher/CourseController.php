<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $search = $request->input('search');
        $category = $request->input('category');

        $validCategories = ['penyelia_halal', 'juleha', 'auditor_halal'];
        if (!in_array($category, $validCategories)) {
            $category = null;
        }

        // 1. SECTION 1: Semua course (draft/published/archived) yang diampu oleh Teacher saat ini
        $myCourses = Course::with(['thumbnail', 'certificateBackground', 'certificateCompetencyBackground', 'creator', 'instructors'])
            ->where(function ($query) use ($userId) {
                $query->where('created_by', $userId)
                    ->orWhereHas('instructors', function ($q) use ($userId) {
                        $q->where('users.id', $userId);
                    });
            })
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
            ->get();

        // 2. SECTION 2: Hanya course berstatus 'published' yang TIDAK diampu oleh Teacher ini
        $availableCourses = Course::with(['thumbnail', 'creator', 'instructors'])
            ->where('status', 'published')
            ->where('created_by', '!=', $userId)
            ->whereDoesntHave('instructors', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            })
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

        return view('teacher.courses.index', compact(
            'myCourses', 
            'availableCourses', 
            'search', 
            'category', 
            'categoryLabels'
        ));
    }

    public function create()
    {
        $generatedKey = Course::generateEnrollmentKey();
        
        $teachers = User::where('role', 'teacher')
            ->where('id', '!=', Auth::id())
            ->orderBy('name', 'asc')
            ->get();

        return view('teacher.courses.create', compact('generatedKey', 'teachers'));
    }

    public function store(Request $request)
    {
        $isPaid = $request->boolean('is_paid');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:courses,code'],
            'category' => ['required', Rule::in(['penyelia_halal', 'juleha', 'auditor_halal'])],
            'description' => ['nullable', 'string'],
            'enrollment_key' => ['required', 'string', 'max:100', 'unique:courses,enrollment_key'],
            'is_paid' => ['nullable', 'boolean'],
            'price' => $isPaid ? ['required', 'numeric', 'min:1'] : ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'certificate_background' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'certificate_competency_background' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'instructors' => ['nullable', 'array'],
            'instructors.*' => ['exists:users,id'],
        ], [
            'title.required' => 'Judul kursus wajib diisi.',
            'code.required' => 'Kode kursus wajib diisi.',
            'code.unique' => 'Kode kursus sudah digunakan.',
            'category.required' => 'Kategori kursus wajib dipilih.',
            'category.in' => 'Kategori kursus tidak valid.',
            'enrollment_key.required' => 'Enrollment key wajib diisi.',
            'enrollment_key.unique' => 'Enrollment key sudah digunakan.',
            'price.required' => 'Biaya pelatihan wajib diisi untuk kursus berbayar.',
            'price.numeric' => 'Biaya pelatihan harus berupa angka.',
            'price.min' => 'Biaya pelatihan berbayar harus lebih dari 0.',
            'status.required' => 'Status kursus wajib dipilih.',
            'status.in' => 'Status kursus tidak valid.',
            'thumbnail.image' => 'Berkas thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB.',
            'certificate_background.required' => 'Template background sertifikat wajib diunggah.',
            'certificate_background.image' => 'Background sertifikat harus berupa gambar.',
            'certificate_background.max' => 'Ukuran background sertifikat maksimal 3MB.',
            'certificate_competency_background.image' => 'Background kompetensi sertifikat harus berupa gambar.',
            'certificate_competency_background.max' => 'Ukuran background kompetensi sertifikat maksimal 3MB.',
        ]);

        $thumbnailMediaId = null;
        $certificateBgMediaId = null;
        $certificateCompetencyBgMediaId = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $path = $file->store('thumbnails', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $thumbnailMediaId = $media->id;
        }

        if ($request->hasFile('certificate_background')) {
            $file = $request->file('certificate_background');
            $path = $file->store('certificate_backgrounds', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $certificateBgMediaId = $media->id;
        }

        if ($request->hasFile('certificate_competency_background')) {
            $file = $request->file('certificate_competency_background');
            $path = $file->store('certificate_competency_backgrounds', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $certificateCompetencyBgMediaId = $media->id;
        }

        $course = Course::create([
            'title' => $validated['title'],
            'code' => strtoupper($validated['code']),
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'thumbnail_media_id' => $thumbnailMediaId,
            'certificate_bg_media_id' => $certificateBgMediaId,
            'certificate_competency_bg_media_id' => $certificateCompetencyBgMediaId,
            'enrollment_key' => strtoupper($validated['enrollment_key']),
            'is_paid' => $isPaid,
            'price' => $isPaid ? (float) $validated['price'] : 0,
            'status' => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        $instructorIds = $validated['instructors'] ?? [];
        if (!in_array(Auth::id(), $instructorIds)) {
            $instructorIds[] = Auth::id();
        }

        $course->instructors()->attach($instructorIds);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Pelatihan baru berhasil ditambahkan!');
    }

    public function show(Course $course)
    {
        $userId = Auth::id();
        $isAssigned = $course->created_by === $userId
            || $course->instructors()->where('users.id', $userId)->exists();

        if ($course->status !== 'published' && !$isAssigned) {
            abort(403, 'Kursus ini belum dipublikasikan dan tidak Anda ampu.');
        }

        $course->load(['meetings', 'thumbnail', 'certificateBackground', 'certificateCompetencyBackground', 'instructors']);
        return view('teacher.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $teachers = User::where('role', 'teacher')
            ->where('id', '!=', $course->created_by)
            ->orderBy('name', 'asc')
            ->get();

        $assignedInstructorIds = $course->instructors()
            ->where('users.id', '!=', $course->created_by)
            ->pluck('users.id')
            ->toArray();

        return view('teacher.courses.edit', compact('course', 'teachers', 'assignedInstructorIds'));
    }

    public function update(Request $request, Course $course)
    {
        $isPaid = $request->boolean('is_paid');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('courses', 'code')->ignore($course->id)],
            'category' => ['required', Rule::in(['penyelia_halal', 'juleha', 'auditor_halal'])],
            'description' => ['nullable', 'string'],
            'enrollment_key' => ['required', 'string', 'max:100', Rule::unique('courses', 'enrollment_key')->ignore($course->id)],
            'is_paid' => ['nullable', 'boolean'],
            'price' => $isPaid ? ['required', 'numeric', 'min:1'] : ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'certificate_background' => [
                $course->certificate_bg_media_id ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:3072',
            ],
            'certificate_competency_background' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'instructors' => ['nullable', 'array'],
            'instructors.*' => ['exists:users,id'],
        ], [
            'title.required' => 'Judul kursus wajib diisi.',
            'code.required' => 'Kode kursus wajib diisi.',
            'code.unique' => 'Kode kursus sudah digunakan.',
            'category.required' => 'Kategori kursus wajib dipilih.',
            'category.in' => 'Kategori kursus tidak valid.',
            'enrollment_key.required' => 'Enrollment key wajib diisi.',
            'enrollment_key.unique' => 'Enrollment key sudah digunakan.',
            'price.required' => 'Biaya pelatihan wajib diisi untuk kursus berbayar.',
            'price.numeric' => 'Biaya pelatihan harus berupa angka.',
            'price.min' => 'Biaya pelatihan berbayar harus lebih dari 0.',
            'status.required' => 'Status kursus wajib dipilih.',
            'status.in' => 'Status kursus tidak valid.',
            'thumbnail.image' => 'Berkas thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB.',
            'certificate_background.required' => 'Template background sertifikat wajib diunggah.',
            'certificate_background.image' => 'Background sertifikat harus berupa gambar.',
            'certificate_background.max' => 'Ukuran background sertifikat maksimal 3MB.',
            'certificate_competency_background.image' => 'Background kompetensi sertifikat harus berupa gambar.',
            'certificate_competency_background.max' => 'Ukuran background kompetensi sertifikat maksimal 3MB.',
        ]);

        $thumbnailMediaId = $course->thumbnail_media_id;
        $certificateBgMediaId = $course->certificate_bg_media_id;
        $certificateCompetencyBgMediaId = $course->certificate_competency_bg_media_id;

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail->file_path);
                $oldThumb = $course->thumbnail;
                $course->update(['thumbnail_media_id' => null]);
                $oldThumb->delete();
            }

            $file = $request->file('thumbnail');
            $path = $file->store('thumbnails', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $thumbnailMediaId = $media->id;
        } elseif ($request->boolean('remove_thumbnail') && $course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail->file_path);
            $oldThumb = $course->thumbnail;
            $course->update(['thumbnail_media_id' => null]);
            $oldThumb->delete();

            $thumbnailMediaId = null;
        }

        if ($request->hasFile('certificate_background')) {
            if ($course->certificateBackground) {
                Storage::disk('public')->delete($course->certificateBackground->file_path);
                $oldBg = $course->certificateBackground;
                $course->update(['certificate_bg_media_id' => null]);
                $oldBg->delete();
            }

            $file = $request->file('certificate_background');
            $path = $file->store('certificate_backgrounds', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $certificateBgMediaId = $media->id;
        }

        if ($request->hasFile('certificate_competency_background')) {
            if ($course->certificateCompetencyBackground) {
                Storage::disk('public')->delete($course->certificateCompetencyBackground->file_path);
                $oldCompBg = $course->certificateCompetencyBackground;
                $course->update(['certificate_competency_bg_media_id' => null]);
                $oldCompBg->delete();
            }

            $file = $request->file('certificate_competency_background');
            $path = $file->store('certificate_competency_backgrounds', 'public');

            $media = Media::create([
                'type' => 'image',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            $certificateCompetencyBgMediaId = $media->id;
        }

        $course->update([
            'title' => $validated['title'],
            'code' => strtoupper($validated['code']),
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'thumbnail_media_id' => $thumbnailMediaId,
            'certificate_bg_media_id' => $certificateBgMediaId,
            'certificate_competency_bg_media_id' => $certificateCompetencyBgMediaId,
            'enrollment_key' => strtoupper($validated['enrollment_key']),
            'is_paid' => $isPaid,
            'price' => $isPaid ? (float) $validated['price'] : 0,
            'status' => $validated['status'],
        ]);

        $instructorIds = $validated['instructors'] ?? [];
        if (!in_array($course->created_by, $instructorIds)) {
            $instructorIds[] = $course->created_by;
        }

        $course->instructors()->sync($instructorIds);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Data pelatihan berhasil diperbarui!');
    }

    public function regenerateKey(Course $course)
    {
        $newKey = Course::generateEnrollmentKey();
        $course->update(['enrollment_key' => $newKey]);

        return back()->with('success', "Enrollment Key baru berhasil dibuat: {$newKey}");
    }

    public function destroy(Course $course)
    {
        $hasCompletedEnrollment = $course->enrollments()->where('status', 'completed')->exists();
        $hasPublishedCertificate = Certificate::where('status', 'published')
            ->where(function ($q) use ($course) {
                $q->whereHas('enrollment', fn ($eq) => $eq->where('course_id', $course->id))
                  ->orWhere('course_code', $course->code);
            })
            ->exists();

        if ($hasCompletedEnrollment || $hasPublishedCertificate) {
            return back()->with(
                'error',
                'Pelatihan tidak dapat dihapus karena sudah memiliki peserta lulus (completed) atau sertifikat yang telah terbit (published). Ubah status kelas menjadi Archived untuk menutup pelatihan.'
            );
        }

        if ($course->enrollments()->exists()) {
            return back()->with(
                'error',
                'Pelatihan tidak dapat dihapus karena sudah memiliki peserta terdaftar (enrollment). Ubah status menjadi Archived jika ingin menutup kelas.'
            );
        }

        DB::transaction(function () use ($course) {
            $thumbnail = $course->thumbnail;
            $certificateBg = $course->certificateBackground;
            $certificateCompetencyBg = $course->certificateCompetencyBackground;

            $course->instructors()->detach();
            $course->delete();

            if ($thumbnail) {
                Storage::disk('public')->delete($thumbnail->file_path);
                $thumbnail->delete();
            }

            if ($certificateBg) {
                Storage::disk('public')->delete($certificateBg->file_path);
                $certificateBg->delete();
            }

            if ($certificateCompetencyBg) {
                Storage::disk('public')->delete($certificateCompetencyBg->file_path);
                $certificateCompetencyBg->delete();
            }
        });

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Pelatihan berhasil dihapus.');
    }
}
