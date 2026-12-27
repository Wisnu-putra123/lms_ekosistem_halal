@extends('layouts.app')

@section('title', 'Detail & Edit Pengguna - LPP-JPH LMS')
@section('header_title', 'Detail & Edit Pengguna')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Tombol Kembali ke Daftar Pengguna -->
    <div class="flex items-center justify-between gap-2.5">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center space-x-2 text-xs font-bold text-[#123F35] hover:text-[#28745B] transition bg-white px-4 py-2.5 rounded-xl border border-[#28745B]/40 shadow-2xs">
            <svg class="w-4 h-4 text-[#28745B] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <!-- Alert Flash Messages -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-300 text-emerald-800 rounded-2xl text-xs font-semibold flex items-center space-x-2 shadow-2xs">
            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-300 text-red-800 rounded-2xl text-xs font-semibold flex items-center space-x-2 shadow-2xs">
            <svg class="w-4 h-4 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header Title -->
    <div class="space-y-1">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#123F35] flex items-center space-x-2.5">
            <svg class="w-6 h-6 text-[#28745B] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>Detail &amp; Pengaturan Akun Pengguna</span>
        </h2>
        <p class="text-xs sm:text-sm text-slate-500">Lihat informasi lengkap pengguna, periksa berkas identitas persyaratan, serta perbarui data akun atau kata sandi.</p>
    </div>

    <!-- SECTION 1: Informasi Pengguna & Identitas Lengkap -->
    <div class="bg-white rounded-2xl border border-[#28745B]/40 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-[#28745B]">
            <h3 class="font-bold text-white text-sm sm:text-base flex items-center space-x-2">
                <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Informasi Pengguna &amp; Identitas Diri</span>
            </h3>
        </div>
        
        <div class="p-5 sm:p-6 space-y-6">
            <!-- User Summary Box -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-4 bg-[#f9f9f9] border border-[#28745B]/40 rounded-xl">
                <div class="flex items-center space-x-3.5">
                    <img src="{{ $user->profile_photo_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-14 h-14 sm:w-16 sm:h-16 rounded-full object-cover border-2 border-[#28745B] flex-shrink-0 shadow-2xs">
                    <div class="space-y-0.5">
                        <h4 class="font-bold text-[#123F35] text-sm sm:text-base leading-snug">{{ $user->name }}</h4>
                        <div class="my-1 flex flex-wrap items-center gap-1.5">
                            @if($user->role === 'admin')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800 border border-red-200">Administrator</span>
                            @elseif($user->role === 'teacher')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7C982]/30 text-[#123F35] border border-[#E7C982]">Pengajar (Teacher)</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#28745B]/15 text-[#123F35] border border-[#28745B]/30">Peserta (Student)</span>
                            @endif
                            <span class="text-[11px] font-semibold text-slate-500">ID #{{ $user->id }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500">Terdaftar sejak {{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                @if($user->profile_photo)
                    <form action="{{ route('admin.users.photo.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil pengguna ini?');" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full sm:w-auto text-xs font-bold text-red-700 hover:text-red-800 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-xl transition cursor-pointer">
                            Hapus Foto Profil
                        </button>
                    </form>
                @endif
            </div>

            <!-- Form Update Data Pengguna -->
            <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Input Upload Foto Profil & Hak Akses Role -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="profile_photo" class="block text-xs font-bold text-[#123F35] mb-1">Unggah Foto Profil Baru</label>
                        <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 transition border border-slate-300 rounded-xl bg-slate-50/60">
                        <p class="text-[11px] text-slate-400 mt-1">Format berkas: JPG, PNG, WEBP. Maksimal 2MB.</p>
                        @error('profile_photo')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-[#123F35] mb-1">Role / Hak Akses Pengguna <span class="text-red-500">*</span></label>
                        <select id="role" name="role" required onchange="toggleRoleSpecificSections()"
                                class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition cursor-pointer">
                            <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student (Peserta)</option>
                            <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Teacher (Pengajar)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('role')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Grid Data Utama -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-[#123F35] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </span>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        @error('name')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-[#123F35] mb-1">Alamat Email <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        @error('email')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Grid No. Telepon & Asal Instansi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-bold text-[#123F35] mb-1">No. Telepon / WhatsApp <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </span>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        @error('phone')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="institution" class="block text-xs font-bold text-[#123F35] mb-1">Asal Instansi <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V9a2 2 0 012-2h2a2 2 0 012 2v12"></path>
                                </svg>
                            </span>
                            <input type="text" id="institution" name="institution" value="{{ old('institution', $user->institution) }}" required
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        @error('institution')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- KHUSUS STUDENT: KTP, KK, dan Ijazah Terakhir -->
                <div id="student-documents-section" class="space-y-5 pt-2 border-t border-slate-100">
                    <!-- Grid NIK KTP & Berkas KTP -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nik" class="block text-xs font-bold text-[#123F35] mb-1">Nomor NIK KTP <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3 3 0 00-3 3h6a3 3 0 00-3-3z"></path>
                                    </svg>
                                </span>
                                <input type="text" id="nik" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16" required
                                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>
                            @error('nik')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ktp" class="block text-xs font-bold text-[#123F35] mb-1">Perbarui Berkas KTP</label>
                            <input type="file" id="ktp" name="ktp" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                            @error('ktp')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Grid Nomor KK & Berkas KK -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="family_card_number" class="block text-xs font-bold text-[#123F35] mb-1">Nomor Kartu Keluarga (KK) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </span>
                                <input type="text" id="family_card_number" name="family_card_number" value="{{ old('family_card_number', $user->family_card_number) }}" maxlength="16" required
                                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>
                            @error('family_card_number')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kk" class="block text-xs font-bold text-[#123F35] mb-1">Perbarui Berkas KK</label>
                            <input type="file" id="kk" name="kk" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                            @error('kk')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Grid Nomor Ijazah & Berkas Ijazah -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="ijazah_number" class="block text-xs font-bold text-[#123F35] mb-1">Nomor Ijazah Terakhir <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </span>
                                <input type="text" id="ijazah_number" name="ijazah_number" value="{{ old('ijazah_number', $user->ijazah_number) }}" maxlength="100" required
                                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>
                            @error('ijazah_number')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ijazah" class="block text-xs font-bold text-[#123F35] mb-1">Perbarui Berkas Ijazah</label>
                            <input type="file" id="ijazah" name="ijazah" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                            @error('ijazah')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Panel Pratinjau Dokumen Tersimpan (KTP, KK, dan Ijazah) -->
                    <div class="p-4 bg-[#F7F5EE]/80 rounded-2xl border border-[#28745B]/20 space-y-3">
                        <div class="text-xs font-bold text-[#123F35] flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#28745B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Dokumen Persyaratan Tersimpan</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            @php
                                $documents = [
                                    ['label' => 'Berkas KTP', 'media' => $user->ktpMedia, 'url' => $user->ktp_photo_url],
                                    ['label' => 'Berkas Kartu Keluarga (KK)', 'media' => $user->kkMedia, 'url' => $user->kk_photo_url],
                                    ['label' => 'Berkas Ijazah', 'media' => $user->ijazahMedia, 'url' => $user->ijazah_url],
                                ];
                            @endphp

                            @foreach($documents as $doc)
                                <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col justify-between gap-2.5">
                                    <div>
                                        <span class="font-bold text-[#123F35] block">{{ $doc['label'] }}</span>
                                        @if($doc['media'] && $doc['url'])
                                            <span class="text-[10px] text-slate-400 truncate block mt-0.5" title="{{ $doc['media']->file_name }}">
                                                {{ $doc['media']->file_name }}
                                            </span>
                                        @else
                                            <span class="text-[10px] text-amber-600 font-semibold block mt-0.5">Belum diunggah</span>
                                        @endif
                                    </div>

                                    @if($doc['media'] && $doc['url'])
                                        @if($doc['media']->type === 'image')
                                            <a href="{{ $doc['url'] }}" target="_blank" class="block group relative h-20 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                                                <img src="{{ $doc['url'] }}" alt="{{ $doc['label'] }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                                <span class="absolute bottom-1 right-1 bg-[#123F35]/90 text-white text-[9px] font-bold px-2 py-0.5 rounded">
                                                    Lihat Penuh &nearr;
                                                </span>
                                            </a>
                                        @else
                                            <a href="{{ $doc['url'] }}" target="_blank"
                                               class="inline-flex items-center justify-center space-x-1.5 w-full py-2 px-3 bg-[#28745B]/10 hover:bg-[#28745B] text-[#123F35] hover:text-white font-bold text-[11px] rounded-lg transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                                <span>Buka PDF di Tab Baru</span>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- KHUSUS TEACHER: CRUD Bukti Sertifikat Pengajar -->
                <div id="teacher-certificates-section" class="hidden space-y-5 pt-3 border-t border-slate-100">
                    <!-- Daftar Sertifikat Tersimpan (READ, UPDATE, DELETE) -->
                    <div class="p-4 bg-[#F7F5EE]/80 rounded-2xl border border-[#28745B]/20 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="text-xs font-bold text-[#123F35] flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#28745B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Sertifikat Pengajar Tersimpan</span>
                            </div>
                            <span class="text-[10px] text-slate-500">Perubahan atau penghapusan akan diterapkan saat menekan <strong>Simpan Perubahan Informasi Pengguna</strong>.</span>
                        </div>

                        @if($user->teacherCertificates && $user->teacherCertificates->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($user->teacherCertificates as $cert)
                                    <div class="existing-cert-card bg-white p-4 rounded-xl border border-slate-200 space-y-3 transition" data-cert-id="{{ $cert->id }}">
                                        <!-- Mode Ringkasan (Read) -->
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <div class="space-y-0.5">
                                                <span class="font-bold text-[#123F35] text-xs block">{{ $cert->title }}</span>
                                                <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-500">
                                                    @if($cert->certificate_number)
                                                        <span>No: {{ $cert->certificate_number }}</span>
                                                    @endif
                                                    @if($cert->issuer)
                                                        <span>Penerbit: {{ $cert->issuer }}</span>
                                                    @endif
                                                    @if($cert->issued_at)
                                                        <span>Terbit: {{ \Carbon\Carbon::parse($cert->issued_at)->format('d M Y') }}</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-2">
                                                @if($cert->media && $cert->file_url)
                                                    <a href="{{ $cert->file_url }}" target="_blank"
                                                       class="inline-flex items-center px-3 py-1.5 bg-[#28745B]/10 hover:bg-[#28745B] text-[#123F35] hover:text-white font-bold text-[11px] rounded-lg transition">
                                                        Lihat Berkas &nearr;
                                                    </a>
                                                @endif

                                                <button type="button" onclick="toggleEditExistingCert({{ $cert->id }})"
                                                        class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] rounded-lg transition cursor-pointer">
                                                    Edit
                                                </button>

                                                <label class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-[11px] rounded-lg transition cursor-pointer select-none">
                                                    <input type="checkbox" name="delete_teacher_certificates[]" value="{{ $cert->id }}"
                                                           onchange="toggleMarkDeleteCert(this, {{ $cert->id }})"
                                                           class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                                    <span>Hapus</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Mode Form Edit Inline (Update) -->
                                        <div id="edit-cert-fields-{{ $cert->id }}" class="hidden pt-3 border-t border-slate-100 space-y-3">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Judul / Nama Sertifikat</label>
                                                    <input type="text" name="existing_teacher_certificates[{{ $cert->id }}][title]"
                                                           value="{{ old('existing_teacher_certificates.' . $cert->id . '.title', $cert->title) }}"
                                                           class="w-full px-3 py-2 bg-slate-50/60 border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Nomor Sertifikat (Opsional)</label>
                                                    <input type="text" name="existing_teacher_certificates[{{ $cert->id }}][certificate_number]"
                                                           value="{{ old('existing_teacher_certificates.' . $cert->id . '.certificate_number', $cert->certificate_number) }}"
                                                           class="w-full px-3 py-2 bg-slate-50/60 border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Lembaga Penerbit (Opsional)</label>
                                                    <input type="text" name="existing_teacher_certificates[{{ $cert->id }}][issuer]"
                                                           value="{{ old('existing_teacher_certificates.' . $cert->id . '.issuer', $cert->issuer) }}"
                                                           class="w-full px-3 py-2 bg-slate-50/60 border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Tanggal Terbit (Opsional)</label>
                                                    <input type="date" name="existing_teacher_certificates[{{ $cert->id }}][issued_at]"
                                                           value="{{ old('existing_teacher_certificates.' . $cert->id . '.issued_at', $cert->issued_at ? \Carbon\Carbon::parse($cert->issued_at)->format('Y-m-d') : '') }}"
                                                           class="w-full px-3 py-2 bg-slate-50/60 border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-[#123F35] mb-1">Ganti Berkas Sertifikat (Opsional)</label>
                                                <input type="file" name="existing_teacher_certificates[{{ $cert->id }}][file]" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                                       class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                                                <p class="text-[10px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti berkas saat ini.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-[11px] text-slate-500">Belum ada bukti sertifikat pengajar yang tersimpan.</p>
                        @endif
                    </div>

                    <!-- Tambah Sertifikat Baru (CREATE) -->
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-[#123F35]">Tambah Bukti Sertifikat Pengajar Baru</h4>
                                <p class="text-[11px] text-slate-500">Tambahkan satu atau lebih bukti sertifikat baru (PDF, JPG, JPEG, PNG. Maks 5MB per file).</p>
                            </div>
                            <button type="button" onclick="addCertificateRow()"
                                    class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-[#28745B]/10 hover:bg-[#28745B] text-[#123F35] hover:text-white text-xs font-bold transition cursor-pointer">
                                + Tambah Sertifikat Baru
                            </button>
                        </div>

                        <div id="certificates-container" class="space-y-3">
                            <div class="certificate-row p-4 bg-[#F7F5EE]/80 rounded-2xl border border-[#28745B]/25 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold text-[#123F35]">Sertifikat Baru #1</span>
                                    <button type="button" onclick="removeCertificateRow(this)" class="text-[11px] font-bold text-red-600 hover:text-red-800 cursor-pointer hidden btn-remove-cert">
                                        Hapus Baris
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-[#123F35] mb-1">Judul / Nama Sertifikat</label>
                                        <input type="text" name="teacher_certificates[0][title]" placeholder="Contoh: Sertifikat Penyelia Halal"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-[#123F35] mb-1">Nomor Sertifikat (Opsional)</label>
                                        <input type="text" name="teacher_certificates[0][certificate_number]" placeholder="Contoh: CERT-2026-001"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-[#123F35] mb-1">Lembaga Penerbit (Opsional)</label>
                                        <input type="text" name="teacher_certificates[0][issuer]" placeholder="Contoh: BPJPH / BNSP"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-[#123F35] mb-1">Tanggal Terbit (Opsional)</label>
                                        <input type="date" name="teacher_certificates[0][issued_at]"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Berkas Sertifikat</label>
                                    <input type="file" name="teacher_certificates[0][file]" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                           class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-white focus:outline-none cursor-pointer transition">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Alamat Lengkap -->
                <div>
                    <label for="address" class="block text-xs font-bold text-[#123F35] mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full p-3 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.users.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold px-6 py-3 rounded-xl transition shadow-md cursor-pointer">
                        Simpan Perubahan Informasi Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SECTION 2: Container Reset / Ubah Kata Sandi Pengguna -->
    <div class="bg-white rounded-2xl border border-[#28745B]/40 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-[#28745B]">
            <h3 class="font-bold text-white text-sm sm:text-base flex items-center space-x-2">
                <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
                <span>Atur Ulang Kata Sandi Pengguna</span>
            </h3>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
            <p class="text-xs text-slate-500 leading-relaxed">
                Gunakan formulir ini apabila pengguna lupa kata sandi atau membutuhkan pengaturan ulang akses masuk (minimal 8 karakter).
            </p>

            <!-- Form Ubah Password oleh Admin -->
            <form action="{{ route('admin.users.updatePassword', $user) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Grid Password Baru & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#123F35] mb-1">Kata Sandi Baru <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required
                                   class="w-full pl-9 pr-10 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                            <button type="button" onclick="toggleAdminUserPassword('password', this)" aria-label="Tampilkan kata sandi baru"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#123F35] transition cursor-pointer">
                                <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#123F35] mb-1">Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" required
                                   class="w-full pl-9 pr-10 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                            <button type="button" onclick="toggleAdminUserPassword('password_confirmation', this)" aria-label="Tampilkan konfirmasi kata sandi baru"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#123F35] transition cursor-pointer">
                                <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-extrabold px-6 py-3 rounded-xl transition shadow-md cursor-pointer">
                        Perbarui Kata Sandi Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    let certIndex = 1;

    function toggleAdminUserPassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }

    function setSectionInputsDisabled(sectionEl, isDisabled) {
        if (!sectionEl) return;
        sectionEl.querySelectorAll('input, select, textarea').forEach(el => {
            el.disabled = isDisabled;
            if (isDisabled) {
                el.removeAttribute('required');
            }
        });
    }

    function toggleRoleSpecificSections() {
        const role = document.getElementById('role').value;
        const studentSection = document.getElementById('student-documents-section');
        const teacherSection = document.getElementById('teacher-certificates-section');

        if (role === 'student') {
            studentSection.classList.remove('hidden');
            setSectionInputsDisabled(studentSection, false);
            ['nik', 'family_card_number', 'ijazah_number'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.setAttribute('required', 'required');
            });

            teacherSection.classList.add('hidden');
            setSectionInputsDisabled(teacherSection, true);
        } else if (role === 'teacher') {
            studentSection.classList.add('hidden');
            setSectionInputsDisabled(studentSection, true);

            teacherSection.classList.remove('hidden');
            setSectionInputsDisabled(teacherSection, false);
        } else {
            studentSection.classList.add('hidden');
            setSectionInputsDisabled(studentSection, true);

            teacherSection.classList.add('hidden');
            setSectionInputsDisabled(teacherSection, true);
        }
    }

    function toggleEditExistingCert(certId) {
        const fields = document.getElementById(`edit-cert-fields-${certId}`);
        if (fields) {
            fields.classList.toggle('hidden');
        }
    }

    function toggleMarkDeleteCert(checkbox, certId) {
        const card = checkbox.closest('.existing-cert-card');
        if (!card) return;
        if (checkbox.checked) {
            card.classList.add('opacity-60', 'border-red-300', 'bg-red-50/40');
            card.classList.remove('bg-white', 'border-slate-200');
            const editFields = document.getElementById(`edit-cert-fields-${certId}`);
            if (editFields) editFields.classList.add('hidden');
        } else {
            card.classList.remove('opacity-60', 'border-red-300', 'bg-red-50/40');
            card.classList.add('bg-white', 'border-slate-200');
        }
    }

    function addCertificateRow() {
        const container = document.getElementById('certificates-container');
        const idx = certIndex++;
        const row = document.createElement('div');
        row.className = 'certificate-row p-4 bg-[#F7F5EE]/80 rounded-2xl border border-[#28745B]/25 space-y-3';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-[#123F35] cert-number-label">Sertifikat Baru</span>
                <button type="button" onclick="removeCertificateRow(this)" class="text-[11px] font-bold text-red-600 hover:text-red-800 cursor-pointer btn-remove-cert">
                    Hapus Baris
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Judul / Nama Sertifikat</label>
                    <input type="text" name="teacher_certificates[${idx}][title]" placeholder="Contoh: Sertifikat Penyelia Halal"
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Nomor Sertifikat (Opsional)</label>
                    <input type="text" name="teacher_certificates[${idx}][certificate_number]" placeholder="Contoh: CERT-2026-001"
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Lembaga Penerbit (Opsional)</label>
                    <input type="text" name="teacher_certificates[${idx}][issuer]" placeholder="Contoh: BPJPH / BNSP"
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#123F35] mb-1">Tanggal Terbit (Opsional)</label>
                    <input type="date" name="teacher_certificates[${idx}][issued_at]"
                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#28745B]">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#123F35] mb-1">Berkas Sertifikat</label>
                <input type="file" name="teacher_certificates[${idx}][file]" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#123F35] file:text-white hover:file:bg-[#28745B] border border-slate-300 rounded-xl bg-white focus:outline-none cursor-pointer transition">
            </div>
        `;
        container.appendChild(row);
        updateCertificateRowLabels();
    }

    function removeCertificateRow(btn) {
        const row = btn.closest('.certificate-row');
        if (row) {
            row.remove();
            updateCertificateRowLabels();
        }
    }

    function updateCertificateRowLabels() {
        const rows = document.querySelectorAll('#certificates-container .certificate-row');
        rows.forEach((row, index) => {
            const label = row.querySelector('span');
            if (label) label.textContent = `Sertifikat Baru #${index + 1}`;
            const removeBtn = row.querySelector('.btn-remove-cert');
            if (removeBtn) {
                removeBtn.classList.toggle('hidden', rows.length === 1);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleRoleSpecificSections();
        updateCertificateRowLabels();
    });
</script>
@endsection
