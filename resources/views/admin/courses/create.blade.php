@extends('layouts.app')

@section('title', 'Buat Pelatihan Baru - LPP-JPH LMS')
@section('header_title', 'Buat Pelatihan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <!-- Tombol Navigasi Kembali -->
    <div class="flex items-center justify-start">
        <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 hover:text-[#123F35] transition bg-white px-3.5 py-2 rounded-xl border border-slate-300 shadow-2xs">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Manajemen Pelatihan</span>
        </a>
    </div>

    <!-- Container Utama -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-2xs overflow-hidden">

        <!-- Header Container Warna Hijau bg-[#28745B] -->
        <div class="bg-[#28745B] p-4 sm:p-5 px-6 text-white flex items-center space-x-2.5">
            <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <h2 class="text-base font-bold text-white tracking-wide">Informasi Pelatihan Baru</h2>
        </div>

        <!-- Body Form -->
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <!-- Kode & Judul -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-xs font-bold text-[#123F35] mb-1">Kode Pelatihan <span class="text-red-500">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="SJH-2026" required
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-bold uppercase text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                    @error('code')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-bold text-[#123F35] mb-1">Judul Pelatihan <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Pelatihan Sistem Jaminan Produk Halal" required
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
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih Kategori Pelatihan</option>
                    <option value="penyelia_halal" {{ old('category') === 'penyelia_halal' ? 'selected' : '' }}>Penyelia Halal</option>
                    <option value="juleha" {{ old('category') === 'juleha' ? 'selected' : '' }}>Juleha (Juru Sembelih Halal)</option>
                    <option value="auditor_halal" {{ old('category') === 'auditor_halal' ? 'selected' : '' }}>Auditor Halal</option>
                </select>
                @error('category')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis & Biaya Pelatihan (Gratis / Berbayar) -->
            <div x-data="{ isPaid: {{ old('is_paid', '0') == '1' ? 'true' : 'false' }} }"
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
                               value="{{ old('price', 0) }}"
                               min="1" step="1000" placeholder="150000"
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

            <!-- Upload Thumbnail Gambar -->
            <div>
                <label for="thumbnail" class="block text-xs font-bold text-[#123F35] mb-1">Gambar Thumbnail Pelatihan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/15 file:text-[#123F35] hover:file:bg-[#28745B]/25 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl cursor-pointer">
                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP. Ukuran maksimal 2MB.</p>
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
                <div class="space-y-1.5">
                    <label for="certificate_background" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="file" id="certificate_background" name="certificate_background" accept="image/jpeg,image/png,image/jpg,image/webp" required
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">Wajib mengunggah template gambar background halaman awal sertifikat berorientasi landscape (A4, format JPG/PNG/WEBP, maks. 3MB).</p>
                    @error('certificate_background')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Background Halaman Kompetensi -->
                <div class="space-y-1.5 pt-3 border-t border-slate-300/70">
                    <label for="certificate_competency_background" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Kompetensi <span class="text-red-500">*</span>
                    </label>
                    <input type="file" id="certificate_competency_background" name="certificate_competency_background" accept="image/jpeg,image/png,image/jpg,image/webp" required
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">Wajib mengunggah template gambar background halaman kompetensi/nilai sertifikat berorientasi landscape (A4, format JPG/PNG/WEBP, maks. 3MB).</p>
                    @error('certificate_competency_background')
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
                       value="{{ old('enrollment_key', $generatedKey) }}"
                       placeholder="Contoh: HALAL2026"
                       class="w-full px-3.5 py-2.5 bg-[#F7F5EE] border border-slate-300 rounded-xl text-sm font-extrabold text-[#123F35] uppercase focus:outline-none focus:ring-2 focus:ring-[#28745B] tracking-wider transition">
                <p class="text-[11px] text-slate-400 mt-1">Kunci ini digunakan peserta untuk mendaftar ke kelas. Anda dapat mengubah atau mengosongkannya jika kelas terbuka tanpa kunci.</p>
                @error('enrollment_key')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Assign Pengajar (Instruktur) -->
            <div>
                <label class="block text-xs font-bold text-[#123F35] mb-1">Tugaskan Pengajar (Instruktur)</label>
                <div class="bg-[#F7F5EE]/60 border border-slate-300 rounded-xl p-3 max-h-44 overflow-y-auto space-y-2">
                    @forelse($teachers as $teacher)
                        <label class="flex items-center space-x-2.5 text-xs text-slate-700 cursor-pointer hover:bg-white p-1.5 rounded-lg transition">
                            <input type="checkbox" name="instructors[]" value="{{ $teacher->id }}"
                                   {{ is_array(old('instructors')) && in_array($teacher->id, old('instructors')) ? 'checked' : '' }}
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
                <p class="text-[11px] text-slate-400 mt-1">Pilih satu atau lebih pengajar yang akan mengelola silabus dan penilaian kelas ini.</p>
                @error('instructors')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold text-[#123F35] mb-1">Deskripsi Pelatihan</label>
                <textarea id="description" name="description" rows="4" placeholder="Jelaskan gambaran umum pelatihan, tujuan kompetensi, dan persyaratan peserta..."
                          class="w-full p-3.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Pelatihan -->
            <div>
                <label for="status" class="block text-xs font-bold text-[#123F35] mb-1">Status Publikasi <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                        class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition cursor-pointer">
                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft (Belum Dipublikasikan)</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published (Aktif &amp; Dapat Diakses Peserta)</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived (Diarsipkan)</option>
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
                    Simpan Pelatihan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
