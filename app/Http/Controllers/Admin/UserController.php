<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\TeacherCertificate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const STUDENT_FILE_FIELDS = [
        'ktp' => [
            'column' => 'ktp_media_id',
            'folder' => 'users/documents/ktp',
            'type'   => 'document',
        ],
        'kk' => [
            'column' => 'kk_media_id',
            'folder' => 'users/documents/kk',
            'type'   => 'document',
        ],
        'ijazah' => [
            'column' => 'ijazah_media_id',
            'folder' => 'users/documents/ijazah',
            'type'   => 'document',
        ],
    ];

    public function index(Request $request)
    {
        $query = User::with(['profilePhotoMedia'])->withCount('teacherCertificates');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->input('role'), ['admin', 'student', 'teacher'])) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

            if ($request->filled('profile_status')) {
            if ($request->input('profile_status') === 'incomplete') {
                $query->where(function ($q) {
                    $q->where(function ($studentQ) {
                        $studentQ->where('role', 'student')
                            ->where(function ($f) {
                                $f->whereNull('profile_photo')
                                  ->orWhereNull('phone')->orWhere('phone', '')
                                  ->orWhereNull('address')->orWhere('address', '')
                                  ->orWhereNull('institution')->orWhere('institution', '')
                                  ->orWhereNull('nik')->orWhere('nik', '')
                                  ->orWhereNull('family_card_number')->orWhere('family_card_number', '')
                                  ->orWhereNull('ijazah_number')->orWhere('ijazah_number', '')
                                  ->orWhereNull('ktp_media_id')
                                  ->orWhereNull('kk_media_id')
                                  ->orWhereNull('ijazah_media_id');
                            });
                    })->orWhere(function ($teacherQ) {
                        $teacherQ->where('role', 'teacher')
                            ->where(function ($f) {
                                $f->whereNull('profile_photo')
                                  ->orWhereNull('phone')->orWhere('phone', '')
                                  ->orWhereNull('address')->orWhere('address', '')
                                  ->orWhereNull('institution')->orWhere('institution', '')
                                  ->orDoesntHave('teacherCertificates');
                            });
                    });
                });
            } elseif ($request->input('profile_status') === 'complete') {
                $query->where(function ($q) {
                    $q->where(function ($studentQ) {
                        $studentQ->where('role', 'student')
                            ->whereNotNull('profile_photo')
                            ->whereNotNull('phone')->where('phone', '!=', '')
                            ->whereNotNull('address')->where('address', '!=', '')
                            ->whereNotNull('institution')->where('institution', '!=', '')
                            ->whereNotNull('nik')->where('nik', '!=', '')
                            ->whereNotNull('family_card_number')->where('family_card_number', '!=', '')
                            ->whereNotNull('ijazah_number')->where('ijazah_number', '!=', '')
                            ->whereNotNull('ktp_media_id')
                            ->whereNotNull('kk_media_id')
                            ->whereNotNull('ijazah_media_id');
                    })->orWhere(function ($teacherQ) {
                        $teacherQ->where('role', 'teacher')
                            ->whereNotNull('profile_photo')
                            ->whereNotNull('phone')->where('phone', '!=', '')
                            ->whereNotNull('address')->where('address', '!=', '')
                            ->whereNotNull('institution')->where('institution', '!=', '')
                            ->has('teacherCertificates');
                    });
                });
            }
        }


        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $role = $request->input('role');
        $isStudent = $role === 'student';
        $isTeacher = $role === 'teacher';

        $rules = [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'role'          => ['required', Rule::in(['admin', 'student', 'teacher'])],
            'phone'         => ['nullable', 'string', 'max:255'],
            'address'       => ['nullable', 'string'],
            'institution'   => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($isStudent) {
            $rules = array_merge($rules, [
                'nik'                => ['nullable', 'digits:16', 'unique:users,nik'],
                'family_card_number' => ['nullable', 'digits:16'],
                'ijazah_number'      => ['nullable', 'string', 'max:100'],
                'ktp'                => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'kk'                 => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'ijazah'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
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
        }

        $validated = $request->validate($rules, [
            'name.required'             => 'Nama lengkap wajib diisi.',
            'email.required'            => 'Email wajib diisi.',
            'email.unique'              => 'Email sudah terdaftar.',
            'password.required'         => 'Kata sandi wajib diisi.',
            'password.min'              => 'Kata sandi minimal 8 karakter.',
            'role.required'             => 'Role pengguna wajib dipilih.',
            'role.in'                   => 'Role tidak valid.',
            'nik.digits'                => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'                => 'NIK sudah terdaftar pada pengguna lain.',
            'family_card_number.digits' => 'Nomor Kartu Keluarga harus terdiri dari 16 digit angka.',
            'profile_photo.image'       => 'Foto profil harus berupa gambar.',
            'profile_photo.max'         => 'Ukuran foto profil maksimal 2MB.',
            'ktp.mimes'                 => 'Berkas KTP harus berformat PDF, JPG, JPEG, atau PNG.',
            'kk.mimes'                  => 'Berkas Kartu Keluarga harus berformat PDF, JPG, JPEG, atau PNG.',
            'ijazah.mimes'              => 'Berkas Ijazah harus berformat PDF, JPG, JPEG, atau PNG.',
            'teacher_certificates.*.file.mimes' => 'Format file sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'teacher_certificates.*.file.max'   => 'Ukuran file sertifikat maksimal 5MB.',
        ]);

        $user = DB::transaction(function () use ($request, $validated, $isStudent, $isTeacher) {
            $userData = [
                'name'               => $validated['name'],
                'email'              => $validated['email'],
                'password'           => Hash::make($validated['password']),
                'role'               => $validated['role'],
                'phone'              => $validated['phone'] ?? null,
                'nik'                => $isStudent ? ($validated['nik'] ?? null) : null,
                'family_card_number' => $isStudent ? ($validated['family_card_number'] ?? null) : null,
                'ijazah_number'      => $isStudent ? ($validated['ijazah_number'] ?? null) : null,
                'ktp_media_id'       => null,
                'kk_media_id'        => null,
                'ijazah_media_id'    => null,
                'address'            => $validated['address'] ?? null,
                'institution'        => $validated['institution'] ?? null,
            ];

            if ($request->hasFile('profile_photo')) {
                $media = $this->storeMediaFile($request->file('profile_photo'), 'users/photos', 'image');
                $userData['profile_photo'] = $media->id;
            }

            if ($isStudent) {
                foreach (self::STUDENT_FILE_FIELDS as $inputName => $config) {
                    if ($request->hasFile($inputName)) {
                        $media = $this->storeMediaFile($request->file($inputName), $config['folder'], $config['type']);
                        $userData[$config['column']] = $media->id;
                    }
                }
            }

            $user = User::create($userData);

            if ($isTeacher && $request->has('teacher_certificates')) {
                $this->saveTeacherCertificates($request, $user);
            }

            return $user;
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna baru '{$user->name}' berhasil ditambahkan.");
    }

    public function show(User $user)
    {
        return $this->edit($user);
    }

    public function edit(User $user)
    {
        $user->load([
            'profilePhotoMedia',
            'ktpMedia',
            'kkMedia',
            'ijazahMedia',
            'teacherCertificates.media',
        ]);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $role = $request->input('role');
        $isStudent = $role === 'student';
        $isTeacher = $role === 'teacher';

        $rules = [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'          => ['required', Rule::in(['admin', 'student', 'teacher'])],
            'phone'         => ['nullable', 'string', 'max:255'],
            'address'       => ['nullable', 'string'],
            'institution'   => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($isStudent) {
            $rules = array_merge($rules, [
                'nik'                => ['nullable', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
                'family_card_number' => ['nullable', 'digits:16'],
                'ijazah_number'      => ['nullable', 'string', 'max:100'],
                'ktp'                => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'kk'                 => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'ijazah'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ]);
        }

        if ($isTeacher) {
            $rules = array_merge($rules, [
                // Create sertifikat baru
                'teacher_certificates'                      => ['nullable', 'array'],
                'teacher_certificates.*.title'              => ['nullable', 'string', 'max:255'],
                'teacher_certificates.*.certificate_number' => ['nullable', 'string', 'max:100'],
                'teacher_certificates.*.issuer'             => ['nullable', 'string', 'max:255'],
                'teacher_certificates.*.issued_at'          => ['nullable', 'date'],
                'teacher_certificates.*.file'               => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

                // Update sertifikat tersimpan
                'existing_teacher_certificates'                      => ['nullable', 'array'],
                'existing_teacher_certificates.*.title'              => ['nullable', 'string', 'max:255'],
                'existing_teacher_certificates.*.certificate_number' => ['nullable', 'string', 'max:100'],
                'existing_teacher_certificates.*.issuer'             => ['nullable', 'string', 'max:255'],
                'existing_teacher_certificates.*.issued_at'          => ['nullable', 'date'],
                'existing_teacher_certificates.*.file'               => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

                // Delete sertifikat tersimpan
                'delete_teacher_certificates'   => ['nullable', 'array'],
                'delete_teacher_certificates.*' => ['integer'],
            ]);
        }

        $validated = $request->validate($rules, [
            'name.required'             => 'Nama lengkap wajib diisi.',
            'email.required'            => 'Email wajib diisi.',
            'email.unique'              => 'Email sudah digunakan pengguna lain.',
            'role.required'             => 'Role pengguna wajib dipilih.',
            'role.in'                   => 'Role tidak valid.',
            'nik.digits'                => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'                => 'NIK sudah terdaftar pada pengguna lain.',
            'family_card_number.digits' => 'Nomor Kartu Keluarga harus terdiri dari 16 digit angka.',
            'profile_photo.image'       => 'Foto profil harus berupa gambar.',
            'profile_photo.max'         => 'Ukuran foto profil maksimal 2MB.',
            'ktp.mimes'                 => 'Berkas KTP harus berformat PDF, JPG, JPEG, atau PNG.',
            'kk.mimes'                  => 'Berkas Kartu Keluarga harus berformat PDF, JPG, JPEG, atau PNG.',
            'ijazah.mimes'              => 'Berkas Ijazah harus berformat PDF, JPG, JPEG, atau PNG.',
            'teacher_certificates.*.file.mimes'          => 'Format file sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'teacher_certificates.*.file.max'            => 'Ukuran file sertifikat maksimal 5MB.',
            'existing_teacher_certificates.*.file.mimes' => 'Format file sertifikat harus PDF, JPG, JPEG, atau PNG.',
            'existing_teacher_certificates.*.file.max'   => 'Ukuran file sertifikat maksimal 5MB.',
        ]);

        DB::transaction(function () use ($request, $validated, $user, $isStudent, $isTeacher) {
            $data = [
                'name'        => $validated['name'],
                'email'       => $validated['email'],
                'role'        => $validated['role'],
                'phone'       => $validated['phone'] ?? null,
                'address'     => $validated['address'] ?? null,
                'institution' => $validated['institution'] ?? null,
            ];

            if ($request->hasFile('profile_photo')) {
                $oldMediaId = $user->profile_photo;
                $newMedia = $this->storeMediaFile($request->file('profile_photo'), 'users/photos', 'image');
                $data['profile_photo'] = $newMedia->id;

                if ($oldMediaId) {
                    $this->deleteMediaById($oldMediaId);
                }
            }

            if ($isStudent) {
                $data['nik']                = $validated['nik'] ?? null;
                $data['family_card_number'] = $validated['family_card_number'] ?? null;
                $data['ijazah_number']      = $validated['ijazah_number'] ?? null;

                foreach (self::STUDENT_FILE_FIELDS as $inputName => $config) {
                    if ($request->hasFile($inputName)) {
                        $column = $config['column'];
                        $oldMediaId = $user->{$column};

                        $newMedia = $this->storeMediaFile($request->file($inputName), $config['folder'], $config['type']);
                        $data[$column] = $newMedia->id;

                        if ($oldMediaId) {
                            $this->deleteMediaById($oldMediaId);
                        }
                    }
                }
            } else {
                $data['nik']                = null;
                $data['family_card_number'] = null;
                $data['ijazah_number']      = null;
                $data['ktp_media_id']       = null;
                $data['kk_media_id']        = null;
                $data['ijazah_media_id']    = null;
            }

            $user->update($data);

            if ($isTeacher) {
                // 1. DELETE sertifikat yang dicentang hapus
                $deleteIds = $request->input('delete_teacher_certificates', []);
                if (!empty($deleteIds)) {
                    $toDelete = $user->teacherCertificates()->whereIn('id', $deleteIds)->get();
                    foreach ($toDelete as $cert) {
                        $mediaId = $cert->media_id;
                        $cert->delete();
                        if ($mediaId) {
                            $this->deleteMediaById($mediaId);
                        }
                    }
                }

                // 2. UPDATE sertifikat tersimpan (yang tidak ikut dihapus)
                $existingCerts = $request->input('existing_teacher_certificates', []);
                foreach ($existingCerts as $certId => $certData) {
                    if (in_array((int) $certId, array_map('intval', $deleteIds), true)) {
                        continue;
                    }

                    $certificate = $user->teacherCertificates()->find($certId);
                    if (!$certificate) {
                        continue;
                    }

                    $updateData = [
                        'title'              => !empty($certData['title']) ? $certData['title'] : $certificate->title,
                        'certificate_number' => $certData['certificate_number'] ?? null,
                        'issuer'             => $certData['issuer'] ?? null,
                        'issued_at'          => $certData['issued_at'] ?? null,
                    ];

                    $newFile = $request->file("existing_teacher_certificates.{$certId}.file");
                    if ($newFile) {
                        $oldMediaId = $certificate->media_id;
                        $newMedia = $this->storeMediaFile($newFile, 'teacher-certificates', 'document');
                        $updateData['media_id'] = $newMedia->id;

                        if ($oldMediaId) {
                            $this->deleteMediaById($oldMediaId);
                        }
                    }

                    $certificate->update($updateData);
                }

                // 3. CREATE sertifikat baru
                if ($request->has('teacher_certificates')) {
                    $this->saveTeacherCertificates($request, $user);
                }
            }
        });

        return redirect()->route('admin.users.edit', $user->id)
            ->with('success', "Informasi profil pengguna '{$user->name}' berhasil diperbarui.");
    }


    /**
     * Hapus sertifikat pengajar tertentu oleh Admin.
     */
    public function destroyTeacherCertificate(User $user, TeacherCertificate $certificate)
    {
        abort_if($certificate->user_id !== $user->id, 404);

        $mediaId = $certificate->media_id;
        $certificate->delete();

        if ($mediaId) {
            $this->deleteMediaById($mediaId);
        }

        return redirect()->route('admin.users.edit', $user->id)
            ->with('success', 'Sertifikat pengajar berhasil dihapus.');
    }

    public function updatePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.edit', $user->id)
            ->with('success', "Kata sandi untuk '{$user->name}' berhasil diperbarui.");
    }

    public function destroyPhoto(User $user)
    {
        if ($user->profile_photo) {
            $oldMediaId = $user->profile_photo;
            $user->update(['profile_photo' => null]);
            $this->deleteMediaById($oldMediaId);
        }

        return redirect()->route('admin.users.edit', $user->id)
            ->with('success', "Foto profil '{$user->name}' berhasil dihapus.");
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'student', 'teacher'])],
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.in'       => 'Role tidak valid.',
        ]);

        $oldRole = ucfirst($user->role);
        $user->update(['role' => $validated['role']]);
        $newRole = ucfirst($user->role);

        return redirect()->back()
            ->with('success', "Role '{$user->name}' berhasil diubah dari {$oldRole} menjadi {$newRole}.");
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;

        DB::transaction(function () use ($user) {
            $mediaIds = array_filter([
                $user->profile_photo,
                $user->ktp_media_id,
                $user->kk_media_id,
                $user->ijazah_media_id,
            ]);

            // Kumpulkan media_id dari seluruh sertifikat pengajar sebelum user dihapus
            $certMediaIds = $user->teacherCertificates()->pluck('media_id')->filter()->toArray();
            $user->teacherCertificates()->delete();

            $user->delete();

            foreach (array_unique(array_merge($mediaIds, $certMediaIds)) as $mediaId) {
                $this->deleteMediaById($mediaId);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna '{$userName}' berhasil dihapus.");
    }

    private function saveTeacherCertificates(Request $request, User $user): void
    {
        foreach ($request->input('teacher_certificates', []) as $index => $certData) {
            $file = $request->file("teacher_certificates.{$index}.file");
            if (!$file) {
                continue;
            }

            $media = $this->storeMediaFile($file, 'teacher-certificates', 'document');

            $user->teacherCertificates()->create([
                'media_id'           => $media->id,
                'title'              => !empty($certData['title']) ? $certData['title'] : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'certificate_number' => $certData['certificate_number'] ?? null,
                'issuer'             => $certData['issuer'] ?? null,
                'issued_at'          => $certData['issued_at'] ?? null,
            ]);
        }
    }

    private function storeMediaFile(UploadedFile $file, string $folder, string $mediaType): Media
    {
        $path = $file->store($folder, 'public');
        $detectedType = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : $mediaType;

        return Media::create([
            'type'        => $detectedType,
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'mime_type'   => $file->getMimeType(),
            'file_size'   => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);
    }

    private function deleteMediaById(int $mediaId): void
    {
        $media = Media::find($mediaId);
        if (!$media) {
            return;
        }

        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();
    }
}
