<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\TeacherCertificate;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman formulir profil dan ubah kata sandi pengguna.
     */
    public function edit(Request $request)
    {
        $relations = ['profilePhotoMedia'];

        if ($request->user()->role === 'student') {
            $relations = array_merge($relations, ['ktpMedia', 'kkMedia', 'ijazahMedia']);
        } elseif ($request->user()->role === 'teacher') {
            $relations[] = 'teacherCertificates.media';
        }

        $user = $request->user()->load($relations);

        return view('profile.edit', compact('user'));
    }

    /**
     * Perbarui data informasi profil pengguna.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $isStudent = $user->role === 'student';
        $isTeacher = $user->role === 'teacher';

        $rules = [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'phone'         => ['required', 'string', 'max:20'],
            'address'       => ['required', 'string'],
            'institution'   => ['required', 'string', 'max:255'],
        ];

        $messages = [
            'name.required'        => 'Nama lengkap wajib diisi.',
            'name.max'             => 'Nama lengkap maksimal 255 karakter.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Email sudah digunakan oleh pengguna lain.',
            'profile_photo.image'  => 'Berkas foto profil harus berupa gambar.',
            'profile_photo.mimes'  => 'Format foto profil harus jpeg, png, jpg, atau webp.',
            'profile_photo.max'    => 'Ukuran foto profil maksimal 2MB.',
            'phone.required'       => 'Nomor telepon wajib diisi.',
            'phone.max'            => 'Nomor telepon maksimal 20 karakter.',
            'address.required'     => 'Alamat lengkap wajib diisi.',
            'institution.required' => 'Asal instansi wajib diisi.',
        ];

        if ($isStudent) {
            $rules = array_merge($rules, [
                'nik'                => ['required', 'string', 'size:16'],
                'ktp'                => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'],
                'family_card_number' => ['required', 'string', 'size:16'],
                'kk'                 => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'],
                'ijazah_number'      => ['required', 'string', 'max:100'],
                'ijazah'             => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:2048'],
            ]);

            $messages = array_merge($messages, [
                'nik.required'                => 'Nomor NIK KTP wajib diisi.',
                'nik.size'                    => 'Nomor NIK KTP harus terdiri dari 16 digit.',
                'ktp.mimes'                   => 'Format berkas KTP harus berupa JPEG, PNG, JPG, atau PDF.',
                'ktp.max'                     => 'Ukuran berkas KTP maksimal 2MB.',
                'family_card_number.required' => 'Nomor Kartu Keluarga (KK) wajib diisi.',
                'family_card_number.size'     => 'Nomor Kartu Keluarga (KK) harus terdiri dari 16 digit.',
                'kk.mimes'                    => 'Format berkas KK harus berupa JPEG, PNG, JPG, atau PDF.',
                'kk.max'                      => 'Ukuran berkas KK maksimal 2MB.',
                'ijazah_number.required'      => 'Nomor Ijazah wajib diisi.',
                'ijazah_number.max'           => 'Nomor Ijazah maksimal 100 karakter.',
                'ijazah.mimes'                => 'Format berkas Ijazah harus berupa JPEG, PNG, JPG, atau PDF.',
                'ijazah.max'                  => 'Ukuran berkas Ijazah maksimal 2MB.',
            ]);
        }

        if ($isTeacher) {
            $rules = array_merge($rules, [
                'teacher_certificates'                      => ['nullable', 'array'],
                'teacher_certificates.*.title'              => ['nullable', 'string', 'max:255'],
                'teacher_certificates.*.certificate_number' => ['nullable', 'string', 'max:100'],
                'teacher_certificates.*.issuer'             => ['nullable', 'string', 'max:255'],
                'teacher_certificates.*.issued_at'          => ['nullable', 'date'],
                'teacher_certificates.*.file'               => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ]);

            $messages = array_merge($messages, [
                'teacher_certificates.*.file.mimes' => 'Format file sertifikat harus PDF, JPG, JPEG, atau PNG.',
                'teacher_certificates.*.file.max'   => 'Ukuran file sertifikat maksimal 5MB.',
            ]);
        }

        $validated = $request->validate($rules, $messages);

        $updateData = [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'],
            'address'     => $validated['address'],
            'institution' => $validated['institution'],
        ];

        // 1. Foto profil
        if ($request->hasFile('profile_photo')) {
            $oldProfileMedia = $user->profilePhotoMedia;
            $newMedia = $this->storeMediaFile($request->file('profile_photo'), 'profile-photos', $user->id, 'image');
            $updateData['profile_photo'] = $newMedia->id;

            if ($oldProfileMedia) {
                $this->deleteMedia($oldProfileMedia);
            }
        }

        // 2. Dokumen KTP, KK, Ijazah (khusus Student)
        if ($isStudent) {
            $updateData['nik']                = $validated['nik'];
            $updateData['family_card_number'] = $validated['family_card_number'];
            $updateData['ijazah_number']      = $validated['ijazah_number'];

            $docMap = [
                'ktp'    => ['column' => 'ktp_media_id', 'relation' => 'ktpMedia', 'folder' => 'ktp'],
                'kk'     => ['column' => 'kk_media_id', 'relation' => 'kkMedia', 'folder' => 'kk'],
                'ijazah' => ['column' => 'ijazah_media_id', 'relation' => 'ijazahMedia', 'folder' => 'ijazah'],
            ];

            foreach ($docMap as $input => $cfg) {
                if ($request->hasFile($input)) {
                    $oldMedia = $user->{$cfg['relation']};
                    $newMedia = $this->storeMediaFile($request->file($input), $cfg['folder'], $user->id);
                    $updateData[$cfg['column']] = $newMedia->id;

                    if ($oldMedia) {
                        $this->deleteMedia($oldMedia);
                    }
                }
            }
        } else {
            // Admin & Teacher: pastikan kolom KTP, KK, Ijazah bernilai null
            $updateData['nik']                = null;
            $updateData['family_card_number'] = null;
            $updateData['ijazah_number']      = null;
        }

        $user->update($updateData);

        // 3. Jika Teacher mengunggah sertifikat baru sekaligus di form update profil
        if ($isTeacher && $request->has('teacher_certificates')) {
            foreach ($request->input('teacher_certificates', []) as $index => $certData) {
                $file = $request->file("teacher_certificates.{$index}.file");
                if (!$file) {
                    continue;
                }

                $media = $this->storeMediaFile($file, 'teacher-certificates', $user->id);

                $user->teacherCertificates()->create([
                    'media_id'           => $media->id,
                    'title'              => !empty($certData['title']) ? $certData['title'] : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'certificate_number' => $certData['certificate_number'] ?? null,
                    'issuer'             => $certData['issuer'] ?? null,
                    'issued_at'          => $certData['issued_at'] ?? null,
                ]);
            }
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Informasi profil Anda berhasil diperbarui!');
    }

    /**
     * [CRUD Teacher - CREATE] Tambah satu bukti sertifikat pengajar.
     */
    public function storeTeacherCertificate(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'teacher', 403, 'Hanya pengajar yang dapat mengelola sertifikat pengajar.');

        $validated = $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'issuer'             => ['nullable', 'string', 'max:255'],
            'issued_at'          => ['nullable', 'date'],
            'file'               => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'title.required' => 'Judul sertifikat wajib diisi.',
            'file.required'  => 'Berkas sertifikat wajib diunggah.',
            'file.mimes'     => 'Format berkas sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'file.max'       => 'Ukuran berkas sertifikat maksimal 5MB.',
        ]);

        $media = $this->storeMediaFile($request->file('file'), 'teacher-certificates', $user->id);

        $user->teacherCertificates()->create([
            'media_id'           => $media->id,
            'title'              => $validated['title'],
            'certificate_number' => $validated['certificate_number'] ?? null,
            'issuer'             => $validated['issuer'] ?? null,
            'issued_at'          => $validated['issued_at'] ?? null,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Sertifikat pengajar berhasil ditambahkan!');
    }

    /**
     * [CRUD Teacher - UPDATE] Perbarui data atau berkas sertifikat pengajar milik sendiri.
     */
    public function updateTeacherCertificate(Request $request, TeacherCertificate $certificate)
    {
        $user = $request->user();
        abort_if($user->role !== 'teacher' || $certificate->user_id !== $user->id, 403);

        $validated = $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'issuer'             => ['nullable', 'string', 'max:255'],
            'issued_at'          => ['nullable', 'date'],
            'file'               => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'title.required' => 'Judul sertifikat wajib diisi.',
            'file.mimes'     => 'Format berkas sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'file.max'       => 'Ukuran berkas sertifikat maksimal 5MB.',
        ]);

        $updateData = [
            'title'              => $validated['title'],
            'certificate_number' => $validated['certificate_number'] ?? null,
            'issuer'             => $validated['issuer'] ?? null,
            'issued_at'          => $validated['issued_at'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $oldMedia = $certificate->media;
            $newMedia = $this->storeMediaFile($request->file('file'), 'teacher-certificates', $user->id);
            $updateData['media_id'] = $newMedia->id;

            $certificate->update($updateData);

            if ($oldMedia) {
                $this->deleteMedia($oldMedia);
            }
        } else {
            $certificate->update($updateData);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Sertifikat pengajar berhasil diperbarui!');
    }

    /**
     * [CRUD Teacher - DELETE] Hapus sertifikat pengajar milik sendiri beserta file fisik & record media.
     */
    public function destroyTeacherCertificate(Request $request, TeacherCertificate $certificate)
    {
        $user = $request->user();
        abort_if($user->role !== 'teacher' || $certificate->user_id !== $user->id, 403);

        $media = $certificate->media;
        $certificate->delete();

        if ($media) {
            $this->deleteMedia($media);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Sertifikat pengajar berhasil dihapus!');
    }

    /**
     * Perbarui kata sandi (password) pengguna.
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak cocok dengan data kami.',
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }

    /**
     * Hapus foto profil pengguna dan kembalikan ke avatar bawaan.
     */
    public function destroyPhoto(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo) {
            $media = Media::find($user->profile_photo);
            $user->update(['profile_photo' => null]);

            if ($media) {
                $this->deleteMedia($media);
            }
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus!');
    }

    private function storeMediaFile(UploadedFile $file, string $folder, int $uploadedBy, ?string $forcedType = null): Media
    {
        $path = $file->store($folder, 'public');
        $type = $forcedType ?? (str_contains($file->getMimeType() ?? '', 'pdf') ? 'document' : 'image');

        return Media::create([
            'type'        => $type,
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'file_size'   => $file->getSize(),
            'mime_type'   => $file->getMimeType(),
            'uploaded_by' => $uploadedBy,
        ]);
    }

    private function deleteMedia(Media $media): void
    {
        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();
    }
}
