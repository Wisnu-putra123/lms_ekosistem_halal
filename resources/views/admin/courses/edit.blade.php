@extends('layouts.app')

@section('title', 'Edit Pelatihan - LPP-JPH LMS')
@section('header_title', 'Edit Pelatihan')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <!-- Tombol Navigasi Kembali -->
    <div class="flex items-center justify-between gap-2">
        <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 hover:text-[#123F35] transition bg-white px-3.5 py-2 rounded-xl border border-slate-300 shadow-2xs">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Daftar</span>
        </a>

        <a href="{{ route('admin.courses.show', $course) }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-[#123F35] hover:text-[#28745B] transition bg-[#F7F5EE] px-3.5 py-2 rounded-xl border border-[#28745B]/30">
            <span>Lihat Detail Pelatihan</span>
            <span>&rarr;</span>
        </a>
    </div>

    <!-- Container Utama -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-2xs overflow-hidden">

        <!-- Header Container Warna Hijau bg-[#28745B] -->
        <div class="bg-[#28745B] p-4 sm:p-5 px-6 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <h2 class="text-base font-bold text-white tracking-wide">Edit Informasi Pelatihan</h2>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white/15 text-[#E7C982] font-mono text-xs font-bold">
                {{ $course->code }}
            </span>
        </div>

        <!-- Body Form -->
        <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Kode & Judul -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-xs font-bold text-[#123F35] mb-1">Kode Pelatihan <span class="text-red-500">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-bold uppercase text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                    @error('code')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-bold text-[#123F35] mb-1">Judul Pelatihan <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                    @error('title')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kategori Pelatihan -->
            <div>
                <label for="category" class="block text-xs font-bold text-[#123F35] mb-1">Kategori Pelatihan <span class="text-red-500">*</span></label>
                <select id="category" name="category" required
                        class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition cursor-pointer">
                    <option value="penyelia_halal" {{ old('category', $course->category) === 'penyelia_halal' ? 'selected' : '' }}>Penyelia Halal</option>
                    <option value="juleha" {{ old('category', $course->category) === 'juleha' ? 'selected' : '' }}>Juleha (Juru Sembelih Halal)</option>
                    <option value="auditor_halal" {{ old('category', $course->category) === 'auditor_halal' ? 'selected' : '' }}>Auditor Halal</option>
                </select>
                @error('category')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis & Biaya Pelatihan (Gratis / Berbayar) -->
            <div x-data="{ isPaid: {{ old('is_paid', $course->is_paid ? '1' : '0') == '1' ? 'true' : 'false' }} }"
                 class="p-4 bg-[#F7F5EE] rounded-2xl border border-slate-300 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <label class="block text-xs font-bold text-[#123F35]">
                        Biaya Pelatihan <span class="text-red-500">*</span>
                    </label>
                    <div class="inline-flex rounded-xl border border-slate-300 bg-white p-1 gap-1 w-fit">
                        <label class="cursor-pointer">
                            <input type="radio" name="is_paid" value="0" class="sr-only"
                                   :checked="!isPaid" @change="isPaid = false">
                            <span class="block px-3.5 py-1.5 rounded-lg text-xs font-bold transition"
                                  :class="!isPaid ? 'bg-[#28745B] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'">
                                Gratis
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="is_paid" value="1" class="sr-only"
                                   :checked="isPaid" @change="isPaid = true">
                            <span class="block px-3.5 py-1.5 rounded-lg text-xs font-bold transition"
                                  :class="isPaid ? 'bg-[#28745B] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'">
                                Berbayar
                            </span>
                        </label>
                    </div>
                </div>

                <div x-show="isPaid" x-cloak class="space-y-1.5 pt-1">
                    <label for="price" class="block text-xs font-bold text-[#123F35]">
                        Nominal Biaya (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-500 pointer-events-none">
                            Rp
                        </span>
                        <input type="number" id="price" name="price"
                               value="{{ old('price', (int) $course->price) }}"
                               min="1" placeholder="150000"
                               :disabled="!isPaid"
                               :required="isPaid"
                               class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] disabled:bg-slate-100 disabled:text-slate-400 transition">
                    </div>
                    <p class="text-[11px] text-slate-500">Peserta wajib mengunggah bukti pembayaran saat mendaftar dan menunggu verifikasi Admin.</p>
                </div>

                <p x-show="!isPaid" class="text-[11px] text-slate-500">
                    Peserta dapat langsung aktif mengikuti pelatihan setelah memasukkan Enrollment Key yang sesuai.
                </p>

                @error('price')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
                @error('is_paid')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload & Hapus Thumbnail Gambar -->
            <div x-data="{ removeThumbnail: false }" class="space-y-2">
                <label for="thumbnail" class="block text-xs font-bold text-[#123F35]">Gambar Thumbnail Pelatihan <span class="text-slate-400 font-normal">(Opsional)</span></label>

                <input type="hidden" name="remove_thumbnail" :value="removeThumbnail ? 1 : 0">

                @if($course->thumbnail)
                    <div class="flex items-center justify-between gap-3 p-3 bg-[#F7F5EE]/60 rounded-xl border border-slate-300">
                        <div class="flex items-center space-x-3 min-w-0">
                            <img src="{{ asset('storage/' . $course->thumbnail->file_path) }}" alt="Thumbnail saat ini"
                                 :class="removeThumbnail ? 'opacity-40 grayscale' : ''"
                                 class="w-16 h-12 rounded-lg object-cover border border-slate-300 flex-shrink-0 transition">
                            <div class="min-w-0 text-[11px]">
                                <p class="font-bold text-[#123F35] truncate" x-show="!removeThumbnail">{{ $course->thumbnail->file_name }}</p>
                                <p class="font-bold text-red-600 truncate" x-show="removeThumbnail" x-cloak>Thumbnail ditandai untuk dihapus</p>
                                <p class="text-slate-500" x-show="!removeThumbnail">Unggah file baru di bawah jika ingin mengganti thumbnail ini.</p>
                                <p class="text-red-500" x-show="removeThumbnail" x-cloak>Klik "Simpan Perubahan" untuk menghapus thumbnail secara permanen.</p>
                            </div>
                        </div>

                        <button type="button"
                                @click="removeThumbnail = !removeThumbnail"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition cursor-pointer"
                                :class="removeThumbnail ? 'bg-slate-200 text-slate-700 hover:bg-slate-300' : 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span x-text="removeThumbnail ? 'Batalkan' : 'Hapus'"></span>
                        </button>
                    </div>
                @endif

                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp"
                       @change="if ($event.target.files.length > 0) removeThumbnail = false"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/15 file:text-[#123F35] hover:file:bg-[#28745B]/25 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl cursor-pointer">
                <p class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP. Ukuran maksimal 2MB.</p>
                @error('thumbnail')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Template Background Sertifikat (Halaman Awal & Kompetensi - Wajib) -->
            <div class="p-4 bg-[#F7F5EE] rounded-2xl border border-slate-300 space-y-4">
                <div class="flex items-center space-x-1.5 border-b border-slate-300/70 pb-2">
                    <svg class="w-4 h-4 text-[#28745B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    <span class="text-xs font-bold text-[#123F35]">Template Background Sertifikat <span class="text-red-500">*</span></span>
                </div>

                <!-- Background Halaman Awal -->
                <div class="space-y-2">
                    <label for="certificate_bg" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Awal <span class="text-red-500">*</span>
                    </label>

                    @if($course->certificateBackground)
                        <div class="flex items-center space-x-3 p-2.5 bg-white rounded-xl border border-slate-300">
                            <img src="{{ asset('storage/' . $course->certificateBackground->file_path) }}" alt="Background sertifikat saat ini"
                                 class="w-16 h-12 rounded-lg object-cover border border-slate-300 flex-shrink-0">
                            <div class="min-w-0 text-[11px]">
                                <p class="font-bold text-[#123F35] truncate">{{ $course->certificateBackground->file_name }}</p>
                                <p class="text-slate-500">Template background aktif. Unggah file baru untuk menggantinya.</p>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-red-600 font-medium">Belum ada template background halaman awal. Wajib mengunggah gambar background sertifikat.</p>
                    @endif

                    <input type="file" id="certificate_bg" name="certificate_bg" accept="image/jpeg,image/png,image/jpg,image/webp"
                           {{ $course->certificateBackground ? '' : 'required' }}
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">
                        {{ $course->certificateBackground ? 'Biarkan kosong jika tidak ingin mengganti template background halaman awal saat ini.' : 'Wajib mengunggah template gambar background halaman awal landscape A4 (JPG, PNG, WEBP, maks. 5MB).' }}
                    </p>
                    @error('certificate_bg')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Background Halaman Kompetensi -->
                <div class="space-y-2 pt-3 border-t border-slate-300/70">
                    <label for="certificate_competency_bg" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Kompetensi <span class="text-red-500">*</span>
                    </label>

                    @if($course->certificateCompetencyBackground)
                        <div class="flex items-center space-x-3 p-2.5 bg-white rounded-xl border border-slate-300">
                            <img src="{{ asset('storage/' . $course->certificateCompetencyBackground->file_path) }}" alt="Background kompetensi sertifikat saat ini"
                                 class="w-16 h-12 rounded-lg object-cover border border-slate-300 flex-shrink-0">
                            <div class="min-w-0 text-[11px]">
                                <p class="font-bold text-[#123F35] truncate">{{ $course->certificateCompetencyBackground->file_name }}</p>
                                <p class="text-slate-500">Template background kompetensi aktif. Unggah file baru untuk menggantinya.</p>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-red-600 font-medium">Belum ada template background halaman kompetensi. Wajib mengunggah gambar background kompetensi.</p>
                    @endif

                    <input type="file" id="certificate_competency_bg" name="certificate_competency_bg" accept="image/jpeg,image/png,image/jpg,image/webp"
                           {{ $course->certificateCompetencyBackground ? '' : 'required' }}
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">
                        {{ $course->certificateCompetencyBackground ? 'Biarkan kosong jika tidak ingin mengganti template background halaman kompetensi saat ini.' : 'Wajib mengunggah template gambar background halaman kompetensi landscape A4 (JPG, PNG, WEBP, maks. 5MB).' }}
                    </p>
                    @error('certificate_competency_bg')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>


            <!-- Enrollment Key -->
            <div>
                <label for="enrollment_key" class="block text-xs font-bold text-[#123F35] mb-1">
                    Enrollment Key (Kunci Pendaftaran Peserta)
                </label>
                <input type="text" id="enrollment_key" name="enrollment_key"
                       value="{{ old('enrollment_key', $course->enrollment_key) }}"
                       placeholder="Kosongkan jika pendaftaran terbuka tanpa kunci"
                       class="w-full px-3.5 py-2.5 bg-[#F7F5EE] border border-slate-300 rounded-xl text-sm font-extrabold text-[#123F35] uppercase focus:outline-none focus:ring-2 focus:ring-[#28745B] tracking-wider transition">
                @error('enrollment_key')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Assign Pengajar (Instruktur) -->
            @php
                $selectedInstructors = old('instructors', $assignedInstructorIds);
            @endphp
            <div>
                <label class="block text-xs font-bold text-[#123F35] mb-1">Tugaskan Pengajar (Instruktur)</label>
                <div class="bg-[#F7F5EE]/60 border border-slate-300 rounded-xl p-3 max-h-44 overflow-y-auto space-y-2">
                    @forelse($teachers as $teacher)
                        <label class="flex items-center space-x-2.5 text-xs text-slate-700 cursor-pointer hover:bg-white p-1.5 rounded-lg transition">
                            <input type="checkbox" name="instructors[]" value="{{ $teacher->id }}"
                                   {{ is_array($selectedInstructors) && in_array($teacher->id, $selectedInstructors) ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#28745B] border-slate-300 rounded focus:ring-[#28745B]">
                            <span class="font-semibold text-[#123F35]">
                                {{ $teacher->name }}
                                <span class="text-slate-400 font-normal">({{ $teacher->email }})</span>
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada akun pengajar (role teacher) yang tersedia.</p>
                    @endforelse
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Centang pengajar yang ditugaskan untuk mengelola dan mengajar kelas ini.</p>
                @error('instructors')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold text-[#123F35] mb-1">Deskripsi Pelatihan</label>
                <textarea id="description" name="description" rows="4" placeholder="Jelaskan gambaran umum pelatihan..."
                          class="w-full p-3.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Pelatihan -->
            <div>
                <label for="status" class="block text-xs font-bold text-[#123F35] mb-1">Status Publikasi <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                        class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition cursor-pointer">
                    <option value="draft" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>Draft (Belum Dipublikasikan)</option>
                    <option value="published" {{ old('status', $course->status) === 'published' ? 'selected' : '' }}>Published (Aktif &amp; Dapat Diakses Peserta)</option>
                    <option value="archived" {{ old('status', $course->status) === 'archived' ? 'selected' : '' }}>Archived (Diarsipkan)</option>
                </select>
                @error('status')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-200">
                <a href="{{ route('admin.courses.index') }}" class="px-4 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-xs cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
