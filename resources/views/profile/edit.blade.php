@extends('layouts.app')

@section('title', 'Pengaturan Profil - LPP-JPH LMS')
@section('header_title', 'Pengaturan Profil')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Tombol Kembali ke Dashboard Sesuai Role -->
    <div class="flex items-center justify-start">
        @php
            $dashboardRoute = match(Auth::user()->role) {
                'admin' => route('admin.dashboard'),
                'teacher' => route('teacher.dashboard'),
                default => route('student.dashboard'),
            };
        @endphp

        <a href="{{ $dashboardRoute }}" class="inline-flex items-center space-x-2 text-xs font-bold text-[#123F35] hover:text-[#28745B] transition bg-white px-4 py-2.5 rounded-xl border border-[#28745B]/40 shadow-2xs">
            <svg class="w-4 h-4 text-[#28745B] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Page Header Title -->
    <div class="space-y-1">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#123F35] flex items-center space-x-2.5">
            <svg class="w-6 h-6 text-[#28745B] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Pengaturan Profil</span>
        </h2>
        <p class="text-xs sm:text-sm text-slate-500">
            @if($user->isStudent())
                Kelola informasi data akun, berkas identitas (KTP, KK, Ijazah), dan perbarui kata sandi Anda secara berkala.
            @elseif($user->isTeacher())
                Kelola informasi data akun, bukti sertifikat pengajar, dan perbarui kata sandi Anda secara berkala.
            @else
                Kelola informasi data akun dan perbarui kata sandi Anda secara berkala.
            @endif
        </p>
    </div>

    <!-- SECTION 1: Informasi Pengguna & Identitas Lengkap -->
    <div class="bg-white rounded-2xl border border-[#28745B]/40 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-[#28745B]">
            <h3 class="font-bold text-white text-sm sm:text-base flex items-center space-x-2">
                <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Informasi Pengguna & Identitas Diri</span>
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
                        <div class="my-1">
                            @if($user->isAdmin())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800 border border-red-200">Administrator</span>
                            @elseif($user->isTeacher())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7C982]/30 text-[#123F35] border border-[#E7C982]">Pengajar (Teacher)</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#28745B]/15 text-[#123F35] border border-[#28745B]/30">Peserta (Student)</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500">Terdaftar sejak {{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                @if($user->profile_photo)
                    <form action="{{ route('profile.photo.destroy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?');" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full sm:w-auto text-xs font-bold text-red-700 hover:text-red-800 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-xl transition cursor-pointer">
                            Hapus Foto Profil
                        </button>
                    </form>
                @endif
            </div>

            <!-- Form Update Profil -->
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Input Upload Foto Profil -->
                <div>
                    <label for="profile_photo" class="block text-xs font-bold text-[#123F35] mb-1">Unggah Foto Profil Baru</label>
                    <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 transition border border-slate-300 rounded-xl bg-slate-50/60">
                    <p class="text-[11px] text-slate-400 mt-1">Format berkas: JPG, PNG, WEBP. Maksimal 2MB.</p>
                    @error('profile_photo')
                        <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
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
                            <input type="text" id="institution" name="institution" value="{{ old('institution', $user->institution ?? 'Telkom University') }}" required
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        @error('institution')
                            <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- KHUSUS STUDENT: KTP, KK, dan Ijazah Terakhir -->
                @if($user->isStudent())
                    <!-- Grid NIK KTP & Berkas KTP -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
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
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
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
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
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
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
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
                @endif

                <!-- Input Alamat Lengkap -->
                <div>
                    <label for="address" class="block text-xs font-bold text-[#123F35] mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full p-3 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold px-6 py-3 rounded-xl transition shadow-md cursor-pointer">
                        Simpan Perubahan Informasi Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SECTION 2 (KHUSUS TEACHER): Bukti Sertifikat Pengajar (CRUD Multi-Sertifikat) -->
    @if($user->isTeacher())
        <div class="bg-white rounded-2xl border border-[#28745B]/40 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 bg-[#28745B] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="font-bold text-white text-sm sm:text-base flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                    <span>Bukti Sertifikat Pengajar</span>
                </h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white">
                    {{ $user->teacherCertificates->count() }} Sertifikat Tersimpan
                </span>
            </div>

            <div class="p-5 sm:p-6 space-y-6">
                <!-- Daftar Sertifikat Tersimpan -->
                @if($user->teacherCertificates->isEmpty())
                    <div class="p-5 bg-[#F7F5EE] border border-dashed border-[#28745B]/40 rounded-xl text-center">
                        <p class="text-xs font-semibold text-[#123F35]">Belum ada bukti sertifikat pengajar yang diunggah.</p>
                        <p class="text-[11px] text-slate-500 mt-1">Gunakan formulir di bawah untuk menambahkan satu atau lebih sertifikat pengajar Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($user->teacherCertificates as $cert)
                            <div class="p-4 bg-[#F7F5EE]/70 border border-[#28745B]/25 rounded-2xl flex flex-col justify-between gap-3">
                                <div class="space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-bold text-[#123F35] text-sm leading-snug">{{ $cert->title }}</h4>
                                        @if($cert->issued_at)
                                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white text-[#28745B] border border-[#28745B]/20 whitespace-nowrap">
                                                {{ $cert->issued_at->format('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($cert->issuer)
                                        <p class="text-[11px] text-slate-600"><span class="font-semibold">Penerbit:</span> {{ $cert->issuer }}</p>
                                    @endif
                                    @if($cert->certificate_number)
                                        <p class="text-[11px] text-slate-600"><span class="font-semibold">No. Sertifikat:</span> {{ $cert->certificate_number }}</p>
                                    @endif
                                    @if($cert->media)
                                        <p class="text-[10px] text-slate-400 truncate" title="{{ $cert->media->file_name }}">
                                            Berkas: {{ $cert->media->file_name }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#28745B]/15">
                                    @if($cert->file_url)
                                        <a href="{{ $cert->file_url }}" target="_blank"
                                           class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-[#28745B]/10 hover:bg-[#28745B] text-[#123F35] hover:text-white text-[11px] font-bold transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            <span>Lihat</span>
                                        </a>
                                    @endif

                                    <button type="button"
                                            onclick="openEditCertModal({{ $cert->id }}, @js($cert->title), @js($cert->certificate_number), @js($cert->issuer), @js($cert->issued_at ? $cert->issued_at->format('Y-m-d') : ''))"
                                            class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold transition cursor-pointer">
                                        <span>Edit</span>
                                    </button>

                                    <form action="{{ route('profile.teacher-certificates.destroy', $cert->id) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat {{ addslashes($cert->title) }}?');"
                                          class="ml-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-[11px] font-bold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Form Tambah Sertifikat Pengajar Baru -->
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs sm:text-sm font-bold text-[#123F35] mb-3">Tambah Sertifikat Pengajar Baru</h4>
                    <form action="{{ route('profile.teacher-certificates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cert_title" class="block text-xs font-bold text-[#123F35] mb-1">Judul / Nama Sertifikat <span class="text-red-500">*</span></label>
                                <input type="text" id="cert_title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Sertifikat Penyelia Halal"
                                       class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                                @error('title')
                                    <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="cert_number" class="block text-xs font-bold text-[#123F35] mb-1">Nomor Sertifikat (Opsional)</label>
                                <input type="text" id="cert_number" name="certificate_number" value="{{ old('certificate_number') }}" placeholder="Contoh: CERT-2026-001"
                                       class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>

                            <div>
                                <label for="cert_issuer" class="block text-xs font-bold text-[#123F35] mb-1">Lembaga Penerbit (Opsional)</label>
                                <input type="text" id="cert_issuer" name="issuer" value="{{ old('issuer') }}" placeholder="Contoh: BPJPH / BNSP"
                                       class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>

                            <div>
                                <label for="cert_issued_at" class="block text-xs font-bold text-[#123F35] mb-1">Tanggal Terbit (Opsional)</label>
                                <input type="date" id="cert_issued_at" name="issued_at" value="{{ old('issued_at') }}"
                                       class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                            </div>
                        </div>

                        <div>
                            <label for="cert_file" class="block text-xs font-bold text-[#123F35] mb-1">Berkas Sertifikat <span class="text-red-500">*</span></label>
                            <input type="file" id="cert_file" name="file" required accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                            <p class="text-[11px] text-slate-400 mt-1">Format berkas: PDF, JPG, JPEG, atau PNG. Maksimal 5MB.</p>
                            @error('file')
                                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="w-full sm:w-auto bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold px-6 py-2.5 rounded-xl transition shadow-md cursor-pointer">
                                + Tambah Sertifikat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Sertifikat Pengajar -->
        <div id="editCertModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="bg-white w-full max-w-lg rounded-2xl border border-[#28745B]/40 shadow-xl overflow-hidden">
                <div class="p-4 bg-[#28745B] text-white flex items-center justify-between">
                    <h4 class="font-bold text-sm">Edit Sertifikat Pengajar</h4>
                    <button type="button" onclick="closeEditCertModal()" class="text-white/80 hover:text-white text-lg font-bold leading-none cursor-pointer">&times;</button>
                </div>
                <form id="editCertForm" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="edit_cert_title" class="block text-xs font-bold text-[#123F35] mb-1">Judul / Nama Sertifikat <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_cert_title" name="title" required
                               class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_cert_number" class="block text-xs font-bold text-[#123F35] mb-1">Nomor Sertifikat</label>
                            <input type="text" id="edit_cert_number" name="certificate_number"
                                   class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                        <div>
                            <label for="edit_cert_issued_at" class="block text-xs font-bold text-[#123F35] mb-1">Tanggal Terbit</label>
                            <input type="date" id="edit_cert_issued_at" name="issued_at"
                                   class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                        </div>
                    </div>

                    <div>
                        <label for="edit_cert_issuer" class="block text-xs font-bold text-[#123F35] mb-1">Lembaga Penerbit</label>
                        <input type="text" id="edit_cert_issuer" name="issuer"
                               class="w-full px-3.5 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">
                    </div>

                    <div>
                        <label for="edit_cert_file" class="block text-xs font-bold text-[#123F35] mb-1">Ganti Berkas Sertifikat (Opsional)</label>
                        <input type="file" id="edit_cert_file" name="file" accept=".pdf,.jpg,.jpeg,.png,image/jpeg,image/png,application/pdf"
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#28745B]/10 file:text-[#123F35] hover:file:bg-[#28745B]/20 border border-slate-300 rounded-xl bg-slate-50/60 focus:outline-none cursor-pointer transition">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" onclick="closeEditCertModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold transition cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- SECTION 3: Container Ubah Kata Sandi (Dengan Tombol Visibility Password) -->
    <div class="bg-white rounded-2xl border border-[#28745B]/40 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-[#28745B]">
            <h3 class="font-bold text-white text-sm sm:text-base flex items-center space-x-2">
                <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
                <span>Ubah Kata Sandi</span>
            </h3>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
            <p class="text-xs text-slate-500 leading-relaxed">
                Demi keamanan akun Anda, disarankan untuk memperbarui kata sandi secara berkala menggunakan minimal 8 karakter.
            </p>

            <!-- Form Ubah Password -->
            <form action="{{ route('profile.updatePassword') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Password Saat Ini -->
                <div>
                    <label for="current_password" class="block text-xs font-bold text-[#123F35] mb-1">Kata Sandi Saat Ini <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </span>
                        <input type="password" id="current_password" name="current_password" placeholder="Masukkan kata sandi saat ini" required
                               class="w-full pl-9 pr-10 py-2.5 bg-slate-50/60 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                        <button type="button" onclick="toggleProfilePassword('current_password', this)" aria-label="Tampilkan kata sandi saat ini"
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
                    @error('current_password')
                        <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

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
                            <button type="button" onclick="toggleProfilePassword('password', this)" aria-label="Tampilkan kata sandi baru"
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
                            <button type="button" onclick="toggleProfilePassword('password_confirmation', this)" aria-label="Tampilkan konfirmasi kata sandi baru"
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
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function toggleProfilePassword(inputId, btn) {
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

    function openEditCertModal(id, title, number, issuer, issuedAt) {
        const modal = document.getElementById('editCertModal');
        const form = document.getElementById('editCertForm');
        form.action = `{{ url('/profile/teacher-certificates') }}/${id}`;
        document.getElementById('edit_cert_title').value = title || '';
        document.getElementById('edit_cert_number').value = number || '';
        document.getElementById('edit_cert_issuer').value = issuer || '';
        document.getElementById('edit_cert_issued_at').value = issuedAt || '';
        document.getElementById('edit_cert_file').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditCertModal() {
        const modal = document.getElementById('editCertModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
