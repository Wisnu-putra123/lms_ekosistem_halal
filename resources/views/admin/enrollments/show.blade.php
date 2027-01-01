@extends('layouts.app')

@section('title', 'Detail Kepesertaan - ' . ($enrollment->user->name ?? 'Peserta'))

@section('content')
@php
    $isSnapshot = $isSnapshot ?? false;
    $snapshotData = $snapshot ?? null;

    $progressPercent = $isSnapshot
        ? 100
        : round($enrollment->progress->progress_percentage ?? 0);

    $isExpired = $enrollment->access_expires_at && $enrollment->access_expires_at->isPast();
    $initialAccessMode = old('access_mode', $enrollment->access_expires_at ? 'limited' : 'unlimited');
    $defaultExpiresAt = old('access_expires_at', $enrollment->access_expires_at ? $enrollment->access_expires_at->format('Y-m-d\TH:i') : '');
    $paymentAmount = (float) ($enrollment->payment_amount ?? $enrollment->course->price ?? 0);
    $proofMedia = $enrollment->paymentProofMedia;
    $proofUrl = $proofMedia && $proofMedia->file_path ? asset('storage/' . $proofMedia->file_path) : null;
    $proofName = $proofMedia->file_name ?? $proofMedia->original_name ?? basename($proofMedia->file_path ?? 'Bukti Pembayaran');
    $proofMime = $proofMedia->mime_type ?? '';
    $showPaymentCard = $paymentAmount > 0 || $proofMedia || in_array($enrollment->status, ['pending', 'rejected']);

    // Kelompokkan item snapshot berdasarkan meeting_id jika mode Snapshot aktif
    $snapshotGroupedMeetings = collect();
    if ($isSnapshot && !empty($snapshotData['items'])) {
        $snapshotGroupedMeetings = collect($snapshotData['items'])
            ->groupBy('meeting_id')
            ->map(function ($items, $meetingId) {
                $first = $items->first();
                return [
                    'id'             => $meetingId ?? 0,
                    'meeting_number' => $first['meeting_number'] ?? '-',
                    'title'          => $first['meeting_title'] ?? 'Umum',
                    'items'          => $items->values(),
                ];
            })
            ->sortBy('meeting_number')
            ->values();
    }

    // Daftar ID pertemuan untuk fitur Expand / Collapse All
    $meetingIds = $isSnapshot
        ? $snapshotGroupedMeetings->pluck('id')->values()->all()
        : ($enrollment->course->meetings ?? collect())->pluck('id')->values()->all();
@endphp

<div class="min-h-screen bg-white py-8 px-4 sm:px-6 lg:px-8"
     x-data="{
        accessMode: '{{ $initialAccessMode }}',
        previewModal: false,
        previewUrl: '',
        previewTitle: '',
        previewType: 'other',
        rejectModal: false,
        allMeetingIds: @js($meetingIds),
        openMeetings: @js($meetingIds),
        toggleMeeting(id) {
            if (this.openMeetings.includes(id)) {
                this.openMeetings = this.openMeetings.filter(mId => mId !== id);
            } else {
                this.openMeetings.push(id);
            }
        },
        isMeetingOpen(id) {
            return this.openMeetings.includes(id);
        },
        expandAllMeetings() {
            this.openMeetings = [...this.allMeetingIds];
        },
        collapseAllMeetings() {
            this.openMeetings = [];
        },
        openPreview(url, title, mimeOrExt) {
            this.previewUrl = url;
            this.previewTitle = title;
            const lower = (mimeOrExt || '').toLowerCase();
            if (lower.includes('pdf') || url.toLowerCase().endsWith('.pdf')) {
                this.previewType = 'pdf';
            } else if (lower.includes('image') || /\.(jpg|jpeg|png|gif|webp)$/i.test(url)) {
                this.previewType = 'image';
            } else {
                this.previewType = 'other';
            }
            this.previewModal = true;
        }
     }">

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Tombol Kembali (Atas Sebelah Kiri) --}}
        <div>
            <a href="{{ route('admin.enrollments.index') }}" class="inline-flex items-center justify-center sm:justify-start space-x-2 text-xs font-semibold text-slate-700 hover:text-[#123F35] transition bg-white px-3.5 py-2 rounded-xl border border-slate-300 shadow-2xs">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Manajemen Enrollment</span>
            </a>
        </div>

        {{-- Header Banner --}}
        <div class="bg-gradient-to-r from-[#123F35] via-[#1B5749] to-[#28745B] rounded-2xl p-6 sm:p-8 text-white shadow-sm relative overflow-hidden">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <nav class="flex items-center gap-2 text-xs text-emerald-100/90 mb-3">
                        <a href="{{ route('admin.enrollments.index') }}" class="hover:text-white font-medium transition">
                            Manajemen Kepesertaan
                        </a>
                        <span>/</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-semibold">
                            Detail #{{ $enrollment->id }}
                        </span>
                        @if ($isSnapshot)
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E7C982] text-amber-950 font-bold">
                                Data Arsip
                            </span>
                        @endif
                    </nav>

                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        {{ $enrollment->user->name ?? 'Peserta' }}
                    </h1>

                    <p class="mt-1.5 text-sm text-emerald-100/90 flex flex-wrap items-center gap-2">
                        <span>Pelatihan: <strong class="text-white">{{ $enrollment->course->title ?? '-' }}</strong></span>
                        @if (!empty($enrollment->course->code))
                            <span class="px-2 py-0.5 rounded-md bg-white/15 border border-white/20 font-mono text-xs text-white">
                                {{ $enrollment->course->code }}
                            </span>
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    {{-- Tombol Hitung Ulang Progres hanya tampil jika belum completed/beku --}}
                    @if (!$isSnapshot)
                        <form method="POST" action="{{ route('admin.enrollments.recalculate', $enrollment) }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-transparent border border-white/40 text-white hover:bg-white/10 text-sm font-semibold transition cursor-pointer">
                                <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Hitung Ulang Progres
                            </button>
                        </form>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.enrollments.purgeFiles', $enrollment) }}"
                          onsubmit="return confirm('Hapus seluruh file fisik jawaban tugas dan lampiran feedback milik peserta ini? Nilai dan status kelulusan tidak akan terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 text-sm font-semibold hover:bg-amber-100 transition cursor-pointer">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Bersihkan File Tugas
                        </button>
                    </form>

                    @if (!$enrollment->certificate || $enrollment->certificate->status !== 'published')
                        <form method="POST"
                              action="{{ route('admin.enrollments.destroy', $enrollment) }}"
                              onsubmit="return confirm('Yakin ingin menghapus seluruh data enrollment peserta ini? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600/90 hover:bg-red-600 text-white border border-red-400/30 text-sm font-semibold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3 text-emerald-800 shadow-2xs">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 p-4 flex items-center gap-3 text-red-800 shadow-2xs">
                <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-sm font-medium">{{ session('error') }}</div>
            </div>
        @endif

        {{-- Grid Utama: Kiri (Profil, Pembayaran & Pengaturan Akses) | Kanan (Detail Akademik) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- KOLOM KIRI (4 Kolom) --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Kartu Profil Peserta --}}
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                    <div class="p-5 bg-[#28745B] text-white flex items-center gap-3.5">
                        @if ($enrollment->user?->profile_photo_url)
                            <img src="{{ $enrollment->user->profile_photo_url }}"
                                 alt="{{ $enrollment->user->name }}"
                                 class="h-12 w-12 rounded-full object-cover border-2 border-white/30 shrink-0">
                        @else
                            <div class="h-12 w-12 rounded-full bg-white/15 flex items-center justify-center font-bold text-base shrink-0">
                                {{ strtoupper(mb_substr($enrollment->user->name ?? 'U', 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <h2 class="text-base font-bold truncate">{{ $enrollment->user->name ?? '-' }}</h2>
                            <p class="text-xs text-emerald-100 truncate">{{ $enrollment->user->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-3 text-xs">
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <span class="text-gray-500">NIK</span>
                            <span class="font-mono font-semibold text-gray-800">{{ $enrollment->user->nik ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <span class="text-gray-500">Instansi</span>
                            <span class="font-medium text-gray-800 text-right">{{ $enrollment->user->institution ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <span class="text-gray-500">Tanggal Daftar</span>
                            <span class="font-medium text-gray-800">{{ optional($enrollment->enrolled_at)->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <span class="text-gray-500">Tanggal Selesai</span>
                            <span class="font-medium text-gray-800">{{ optional($enrollment->completed_at)->format('d M Y, H:i') ?? '-' }}</span>
                        </div>

                        {{-- Nilai Akhir (Tampil jika course sudah selesai / completed) --}}
                        @if ($enrollment->status === 'completed')
                            <div class="flex justify-between items-center py-1.5 border-b border-gray-100">
                                <span class="text-gray-500 font-semibold">Nilai Akhir</span>
                                @if (!is_null($finalScore))
                                    <span class="px-2.5 py-0.5 rounded-lg bg-[#123F35] text-white font-bold text-sm">
                                        {{ number_format((float) $finalScore, 2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Belum tersedia</span>
                                @endif
                            </div>
                        @endif

                        {{-- Status & Link Preview Sertifikat --}}
                        <div class="py-1.5 space-y-2">
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-gray-500 shrink-0">Status Sertifikat</span>
                                @if ($enrollment->certificate)
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold text-right {{ $enrollment->certificate->status === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ ucfirst($enrollment->certificate->status) }}
                                        @if ($enrollment->certificate->certificate_number)
                                            ({{ $enrollment->certificate->certificate_number }})
                                        @endif
                                    </span>
                                @else
                                    <span class="text-gray-400">Belum diterbitkan</span>
                                @endif
                            </div>

                            @if ($certificatePreviewUrl)
                                <a href="{{ $certificatePreviewUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#123F35] border border-emerald-200 font-semibold transition">
                                    <svg class="w-4 h-4 text-[#28745B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    <span>Lihat Sertifikat (Tab Baru)</span>
                                </a>
                            @endif
                        </div>

                        {{-- Progress Bar --}}
                        <div class="pt-3 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="font-semibold text-gray-700">Progres Pembelajaran</span>
                                <span class="text-sm font-bold text-[#123F35]">{{ $progressPercent }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all duration-300 {{ $progressPercent >= 100 ? 'bg-emerald-600' : 'bg-[#28745B]' }}"
                                     style="width: {{ min(100, max(0, $progressPercent)) }}%"></div>
                            </div>
                            @if ($isSnapshot && !empty($snapshotData['captured_at']))
                                <p class="mt-1.5 text-[11px] text-amber-700 font-medium">
                                    Dibekukan pada: {{ \Carbon\Carbon::parse($snapshotData['captured_at'])->format('d M Y H:i') }}
                                </p>
                            @elseif ($enrollment->progress?->last_activity_at)
                                <p class="mt-1.5 text-[11px] text-gray-400">
                                    Aktivitas terakhir: {{ $enrollment->progress->last_activity_at->format('d M Y H:i') }} ({{ $enrollment->progress->last_activity_at->diffForHumans() }})
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Kartu Verifikasi Pembayaran & Bukti Transfer --}}
                @if ($showPaymentCard)
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 bg-[#28745B] text-white flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold">Verifikasi Pembayaran</h3>
                            </div>
                            @if ($enrollment->status === 'pending')
                                <span class="px-2 py-0.5 rounded-full bg-amber-300 text-amber-950 text-[10px] font-extrabold uppercase">Pending</span>
                            @elseif ($enrollment->status === 'rejected')
                                <span class="px-2 py-0.5 rounded-full bg-rose-200 text-rose-900 text-[10px] font-extrabold uppercase">Ditolak</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-emerald-200 text-emerald-900 text-[10px] font-extrabold uppercase">Terverifikasi</span>
                            @endif
                        </div>

                        <div class="p-5 space-y-3.5 text-xs">
                            <div class="flex justify-between items-center py-1.5 border-b border-gray-100">
                                <span class="text-gray-500">Biaya Pelatihan</span>
                                @if ($paymentAmount > 0)
                                    <span class="font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                        Rp {{ number_format($paymentAmount, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        Gratis
                                    </span>
                                @endif
                            </div>

                            @if ($enrollment->payment_submitted_at)
                                <div class="flex justify-between py-1.5 border-b border-gray-100">
                                    <span class="text-gray-500">Dikirim Pada</span>
                                    <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($enrollment->payment_submitted_at)->format('d M Y, H:i') }}</span>
                                </div>
                            @endif

                            @if ($enrollment->verified_at)
                                <div class="flex justify-between py-1.5 border-b border-gray-100">
                                    <span class="text-gray-500">Diverifikasi Pada</span>
                                    <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($enrollment->verified_at)->format('d M Y, H:i') }}</span>
                                </div>
                            @endif

                            @if ($enrollment->status === 'rejected' && $enrollment->rejection_reason)
                                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 space-y-1">
                                    <span class="block text-[11px] font-bold text-rose-800">Alasan Penolakan:</span>
                                    <p class="text-rose-700 leading-relaxed">{{ $enrollment->rejection_reason }}</p>
                                </div>
                            @endif

                            {{-- Bukti Pembayaran --}}
                            <div class="pt-1">
                                <span class="block text-[11px] font-semibold text-gray-500 mb-2">Bukti Pembayaran:</span>
                                @if ($proofUrl)
                                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-[#F7F5EE] border border-[#28745B]/20">
                                        <span class="font-medium text-gray-800 truncate" title="{{ $proofName }}">
                                            {{ $proofName }}
                                        </span>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="button"
                                                    @click="openPreview('{{ $proofUrl }}', '{{ addslashes($proofName) }}', '{{ $proofMime }}')"
                                                    class="text-[#28745B] hover:text-[#123F35] font-bold hover:underline cursor-pointer">
                                                Preview
                                            </button>
                                            <a href="{{ $proofUrl }}" download="{{ $proofName }}"
                                               class="text-gray-600 hover:text-gray-900 font-semibold">
                                                Unduh
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-gray-400 italic">Belum ada bukti pembayaran yang diunggah.</p>
                                @endif
                            </div>

                            {{-- Tombol Aksi Verifikasi --}}
                            @if (in_array($enrollment->status, ['pending', 'rejected']))
                                <div class="pt-3 border-t border-gray-100 flex items-center gap-2">
                                    <form method="POST"
                                          action="{{ route('admin.enrollments.approve', $enrollment) }}"
                                          class="flex-1"
                                          onsubmit="return confirm('Setujui pendaftaran peserta {{ addslashes($enrollment->user->name ?? '') }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="w-full py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-2xs cursor-pointer">
                                            ✓ Setujui
                                        </button>
                                    </form>

                                    @if ($enrollment->status === 'pending')
                                        <button type="button"
                                                @click="rejectModal = true"
                                                class="flex-1 py-2 px-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-2xs cursor-pointer">
                                            ✕ Tolak
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Form Pengaturan Status & Waktu Akses --}}
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 bg-[#28745B] text-white flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </span>
                        <h3 class="text-sm font-bold">Pengaturan Status &amp; Masa Akses</h3>
                    </div>

                    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="p-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="status" class="block text-xs font-semibold text-gray-700 mb-1.5">Status Kepesertaan</label>
                            <select name="status" id="status"
                                    class="w-full py-2.5 px-3 text-sm rounded-xl border border-gray-300 focus:border-[#28745B] focus:ring-2 focus:ring-[#28745B]/20 transition">
                                <option value="active" @selected(old('status', $enrollment->status) === 'active')>Aktif</option>
                                <option value="completed" @selected(old('status', $enrollment->status) === 'completed')>Selesai (Completed)</option>
                                <option value="pending" @selected(old('status', $enrollment->status) === 'pending')>Pending (Menunggu Verifikasi)</option>
                                <option value="rejected" @selected(old('status', $enrollment->status) === 'rejected')>Ditolak (Rejected)</option>
                                <option value="dropped" @selected(old('status', $enrollment->status) === 'dropped')>Berhenti (Dropped)</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Batasan Waktu Akses</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer text-xs font-semibold transition"
                                       :class="accessMode === 'unlimited' ? 'border-[#28745B] bg-[#28745B]/5 text-[#123F35]' : 'border-gray-200 text-gray-700 hover:bg-gray-50'">
                                    <input type="radio" name="access_mode" value="unlimited" x-model="accessMode" class="text-[#28745B] focus:ring-[#28745B]">
                                    Tanpa Batas
                                </label>
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer text-xs font-semibold transition"
                                       :class="accessMode === 'limited' ? 'border-[#28745B] bg-[#28745B]/5 text-[#123F35]' : 'border-gray-200 text-gray-700 hover:bg-gray-50'">
                                    <input type="radio" name="access_mode" value="limited" x-model="accessMode" class="text-[#28745B] focus:ring-[#28745B]">
                                    Berbatas Waktu
                                </label>
                            </div>
                        </div>

                        <div x-show="accessMode === 'limited'" x-cloak>
                            <label for="access_expires_at" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Tanggal &amp; Waktu Berakhir
                            </label>
                            <input type="datetime-local"
                                   name="access_expires_at"
                                   id="access_expires_at"
                                   value="{{ $defaultExpiresAt }}"
                                   class="w-full py-2.5 px-3 text-sm rounded-xl border border-gray-300 focus:border-[#28745B] focus:ring-2 focus:ring-[#28745B]/20 transition">
                            @if ($isExpired)
                                <p class="mt-1.5 text-xs text-red-600 font-medium">
                                    Status saat ini: Masa akses telah kedaluwarsa.
                                </p>
                            @endif
                            @error('access_expires_at')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#28745B] text-white text-sm font-semibold hover:bg-[#123F35] transition shadow-2xs cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            {{-- KOLOM KANAN: Rincian Pertemuan, Materi, Tugas, Submission, & Kuis (8 Kolom) --}}
            <div class="lg:col-span-8 space-y-5">

                {{-- Banner Informasi Mode Snapshot Beku --}}
                @if ($isSnapshot)
                    <div class="rounded-2xl bg-amber-50 border border-amber-200 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-amber-200/80 text-amber-900 text-[10px] font-extrabold uppercase tracking-wider">
                                    Snapshot Transkrip Beku
                                </span>
                                @if (!empty($snapshotData['captured_at']))
                                    <span class="text-[11px] text-amber-700 font-medium">
                                        {{ \Carbon\Carbon::parse($snapshotData['captured_at'])->format('d M Y, H:i') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-amber-800 leading-relaxed">
                                Data nilai dan daftar evaluasi di bawah ini diambil dari arsip yang dibekukan saat peserta lulus, sehingga <strong>tidak terpengaruh</strong> oleh perubahan struktur pertemuan, tugas, atau kuis di kelas saat ini.
                            </p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0 text-xs">
                            <div class="bg-white border border-amber-200 rounded-xl px-3 py-2 text-center">
                                <span class="block text-[10px] text-amber-700 font-semibold uppercase">Lulus</span>
                                <span class="font-bold text-amber-950">{{ $snapshotData['passed_items'] ?? 0 }}/{{ $snapshotData['total_items'] ?? 0 }}</span>
                            </div>
                            <div class="bg-white border border-amber-200 rounded-xl px-3 py-2 text-center">
                                <span class="block text-[10px] text-amber-700 font-semibold uppercase">Rata-rata</span>
                                <span class="font-bold text-amber-950">{{ number_format((float) ($snapshotData['average_score'] ?? 0), 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Toolbar Expand / Collapse All Pertemuan --}}
                @if (!empty($meetingIds))
                    <div class="flex flex-wrap items-center justify-between gap-3 bg-[#F7F5EE] border border-[#28745B]/20 rounded-2xl px-4 py-3">
                        <div class="text-xs font-semibold text-[#123F35]">
                            Daftar Pertemuan ({{ count($meetingIds) }})
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="expandAllMeetings()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-[#123F35] hover:bg-emerald-50 hover:border-[#28745B]/40 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-[#28745B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                                Buka Semua
                            </button>
                            <button type="button"
                                    @click="collapseAllMeetings()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                </svg>
                                Tutup Semua
                            </button>
                        </div>
                    </div>
                @endif

                {{-- ========================================================== --}}
                {{-- MODE 1: DATA BEKU (COMPLETED & PUNYA TRANSCRIPT SNAPSHOT)  --}}
                {{-- ========================================================== --}}
                @if ($isSnapshot)
                    @forelse ($snapshotGroupedMeetings as $sMeeting)
                        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                            <button type="button"
                                    @click="toggleMeeting({{ $sMeeting['id'] }})"
                                    class="w-full text-left px-6 py-4 bg-[#28745B] hover:bg-[#22644e] text-white flex flex-wrap items-center justify-between gap-3 transition cursor-pointer">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">
                                        Pertemuan {{ $sMeeting['meeting_number'] }}
                                    </span>
                                    <h3 class="text-base font-bold text-white">
                                        {{ $sMeeting['title'] }}
                                    </h3>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="px-2.5 py-1 rounded-lg bg-white/15 border border-white/20 text-xs font-medium text-white whitespace-nowrap">
                                        {{ $sMeeting['items']->count() }} Tugas/Kuis (Arsip)
                                    </span>
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/15 text-white transition-transform duration-200"
                                          :class="isMeetingOpen({{ $sMeeting['id'] }}) ? 'rotate-180' : ''">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                </div>
                            </button>

                            <div x-show="isMeetingOpen({{ $sMeeting['id'] }})" x-transition.opacity.duration.150ms class="p-6 space-y-3">
                                @foreach ($sMeeting['items'] as $item)
                                    @php
                                        $isQuiz = ($item['type'] ?? '') === 'quiz';
                                        $isPassed = (bool) ($item['is_passed'] ?? false);
                                    @endphp
                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="space-y-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase {{ $isQuiz ? 'bg-purple-100 text-purple-800' : 'bg-[#123F35]/10 text-[#123F35]' }}">
                                                    {{ $isQuiz ? 'Kuis' : 'Tugas' }}
                                                </span>
                                                <h4 class="text-sm font-bold text-gray-900">
                                                    {{ $item['title'] ?? '-' }}
                                                </h4>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isPassed ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                                    {{ $isPassed ? 'Lulus' : 'Belum Lulus' }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-500">
                                                KKM: <span class="font-semibold text-gray-700">{{ number_format((float) ($item['passing_score'] ?? 0), 1) }}</span>
                                                &bull; Maks. Nilai: <span class="font-semibold text-gray-700">{{ number_format((float) ($item['max_score'] ?? 100), 1) }}</span>
                                                &bull; Jumlah Percobaan: <span class="font-semibold text-gray-700">{{ $item['attempt_count'] ?? 0 }}</span>
                                            </p>
                                        </div>

                                        <div class="bg-white rounded-xl border border-gray-200 px-4 py-2 text-right shrink-0">
                                            <span class="block text-[10px] font-semibold text-gray-400 uppercase">Nilai Terbaik</span>
                                            <span class="text-lg font-bold text-[#123F35]">
                                                {{ !is_null($item['best_score'] ?? null) ? number_format((float) $item['best_score'], 2) : '-' }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-10 text-center">
                            <p class="text-sm font-semibold text-gray-700">Tidak ada item evaluasi yang tercatat pada arsip transkrip ini.</p>
                        </div>
                    @endforelse

                {{-- ========================================================== --}}
                {{-- MODE 2: DATA LIVE (ACTIVE / BELUM ADA SNAPSHOT)            --}}
                {{-- ========================================================== --}}
                @else
                    @forelse ($enrollment->course->meetings ?? [] as $meeting)
                        @php
                            $viewedInMeetingCount = $meeting->materials->filter(function ($mat) use ($viewedMaterials) {
                                return $viewedMaterials->has($mat->id);
                            })->count();
                        @endphp
                        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                            {{-- Header Pertemuan (Klik untuk Collapse / Expand) --}}
                            <button type="button"
                                    @click="toggleMeeting({{ $meeting->id }})"
                                    class="w-full text-left px-6 py-4 bg-[#28745B] hover:bg-[#22644e] text-white flex flex-wrap items-center justify-between gap-3 transition cursor-pointer">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">
                                        Pertemuan {{ $meeting->meeting_number }}
                                    </span>
                                    <h3 class="text-base font-bold text-white">
                                        {{ $meeting->title }}
                                    </h3>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="px-2.5 py-1 rounded-lg bg-white/15 border border-white/20 text-xs font-medium text-white whitespace-nowrap">
                                        {{ $viewedInMeetingCount }}/{{ $meeting->materials->count() }} Materi &bull; {{ $meeting->assignments->count() }} Tugas/Kuis
                                    </span>
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/15 text-white transition-transform duration-200"
                                          :class="isMeetingOpen({{ $meeting->id }}) ? 'rotate-180' : ''">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                </div>
                            </button>

                            {{-- Isi Pertemuan --}}
                            <div x-show="isMeetingOpen({{ $meeting->id }})" x-transition.opacity.duration.150ms class="p-6 space-y-5">

                                {{-- Daftar Materi yang Sudah / Belum Dipelajari --}}
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#123F35]">
                                            Materi Pembelajaran
                                        </h4>
                                        <span class="text-[11px] font-semibold text-gray-500">
                                            {{ $viewedInMeetingCount }} dari {{ $meeting->materials->count() }} materi dipelajari
                                        </span>
                                    </div>

                                    @if ($meeting->materials->isEmpty())
                                        <p class="text-xs text-gray-500 italic">Tidak ada materi pada pertemuan ini.</p>
                                    @else
                                        <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 overflow-hidden bg-gray-50/50">
                                            @foreach ($meeting->materials as $material)
                                                @php
                                                    $materialView = $viewedMaterials->get($material->id);
                                                    $isViewed = !is_null($materialView);
                                                @endphp
                                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2 bg-white hover:bg-gray-50/80 transition">
                                                    <div class="flex items-center gap-3 min-w-0">
                                                        @if ($isViewed)
                                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700" title="Sudah dipelajari">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                                </svg>
                                                            </span>
                                                        @else
                                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-400" title="Belum dipelajari">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                    <circle cx="12" cy="12" r="8"/>
                                                                </svg>
                                                            </span>
                                                        @endif
                                                        <span class="text-xs sm:text-sm font-medium text-gray-800 truncate">
                                                            {{ $material->title }}
                                                        </span>
                                                    </div>

                                                    <div class="flex items-center gap-2 shrink-0 text-[11px]">
                                                        @if ($isViewed)
                                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold whitespace-nowrap">
                                                                Sudah dipelajari
                                                            </span>
                                                            @if ($materialView->viewed_at)
                                                                <span class="text-gray-400 whitespace-nowrap">
                                                                    {{ \Carbon\Carbon::parse($materialView->viewed_at)->format('d M Y, H:i') }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-500 font-medium whitespace-nowrap">
                                                                Belum dipelajari
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- Daftar Tugas & Kuis --}}
                                <div class="space-y-3 pt-2 border-t border-gray-100">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#123F35]">
                                        Tugas &amp; Kuis
                                    </h4>

                                    @if ($meeting->assignments->isEmpty())
                                        <p class="text-xs text-gray-500 italic">Tidak ada tugas atau kuis pada pertemuan ini.</p>
                                    @else
                                        @foreach ($meeting->assignments as $assignment)
                                            @php
                                                $assignmentSubmissions = $submissions->get($assignment->id, collect());
                                                $quiz = $assignment->quiz;
                                                $attempts = $quiz ? $quizAttempts->get($quiz->id, collect()) : collect();
                                            @endphp

                                            <div class="rounded-xl border border-gray-200 p-4 space-y-4 bg-gray-50/70">
                                                {{-- Judul Tugas / Kuis --}}
                                                <div class="flex flex-wrap items-start justify-between gap-2 border-b border-gray-200/80 pb-3">
                                                    <div>
                                                        <div class="flex items-center gap-2">
                                                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase {{ $quiz ? 'bg-purple-100 text-purple-800' : 'bg-[#123F35]/10 text-[#123F35]' }}">
                                                                {{ $quiz ? 'Kuis' : 'Tugas' }}
                                                            </span>
                                                            <h4 class="text-sm font-bold text-gray-900">{{ $assignment->title }}</h4>
                                                        </div>
                                                        @if ($assignment->due_date)
                                                            <p class="mt-1 text-xs text-gray-500">
                                                                Tenggat: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M Y, H:i') }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                    <div class="text-xs text-gray-500 bg-white px-2.5 py-1 rounded-lg border border-gray-200">
                                                        Maks. Nilai: <span class="font-bold text-gray-800">{{ $assignment->max_score ?? 100 }}</span>
                                                    </div>
                                                </div>

                                                {{-- JIKA KUIS: Tampilkan Riwayat Quiz Attempts --}}
                                                @if ($quiz)
                                                    @if ($attempts->isEmpty())
                                                        <p class="text-xs text-gray-500">Peserta belum mengerjakan kuis ini.</p>
                                                    @else
                                                        <div class="space-y-2.5">
                                                            @foreach ($attempts as $attempt)
                                                                <div class="bg-white rounded-xl border border-gray-200 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                                    <div class="space-y-1 text-xs">
                                                                        <div class="flex items-center gap-2">
                                                                            <span class="font-bold text-[#123F35]">Percobaan #{{ $attempt->attempt_number }}</span>
                                                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $attempt->status === 'submitted' || $attempt->status === 'graded' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                                                {{ ucfirst($attempt->status) }}
                                                                            </span>
                                                                        </div>
                                                                        <div class="text-gray-500">
                                                                            Mulai: {{ optional($attempt->started_at)->format('d M Y H:i') ?? '-' }}
                                                                            @if ($attempt->submitted_at)
                                                                                &bull; Selesai: {{ $attempt->submitted_at->format('d M Y H:i') }}
                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    <div class="flex items-center gap-3">
                                                                        <div class="text-right">
                                                                            <span class="text-[11px] text-gray-400 block">Skor</span>
                                                                            <span class="text-sm font-bold text-[#123F35]">
                                                                                {{ !is_null($attempt->score) ? number_format($attempt->score, 1) : '-' }}
                                                                            </span>
                                                                        </div>

                                                                        <form method="POST"
                                                                              action="{{ route('admin.enrollments.quizAttempts.reset', [$enrollment, $attempt]) }}"
                                                                              onsubmit="return confirm('Reset percobaan kuis #{{ $attempt->attempt_number }} ini? Data jawaban pada percobaan ini akan dihapus permanen.')">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit"
                                                                                    class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-600 hover:text-white transition cursor-pointer">
                                                                                Reset Attempt
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                {{-- JIKA TUGAS: Tampilkan Riwayat Submissions, File Jawaban, & Feedback --}}
                                                @else
                                                    @if ($assignmentSubmissions->isEmpty())
                                                        <p class="text-xs text-gray-500">Peserta belum mengumpulkan tugas ini.</p>
                                                    @else
                                                        <div class="space-y-3">
                                                            @foreach ($assignmentSubmissions as $sub)
                                                                <div class="bg-white rounded-xl border border-gray-200 p-4 space-y-3">
                                                                    {{-- Header Submission --}}
                                                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                                                        <div class="flex items-center gap-2 text-xs">
                                                                            <span class="font-bold text-[#123F35]">Submission #{{ $sub->attempt_number }}</span>
                                                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                                                                {{ $sub->status === 'graded' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($sub->status === 'returned' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                                                                {{ ucfirst($sub->status) }}
                                                                            </span>
                                                                            @if ($sub->submitted_at)
                                                                                <span class="text-gray-400">
                                                                                    Dikumpulkan: {{ $sub->submitted_at->format('d M Y H:i') }}
                                                                                </span>
                                                                            @endif
                                                                        </div>

                                                                        <div class="flex items-center gap-3">
                                                                            <div class="text-xs">
                                                                                Nilai:
                                                                                <span class="font-bold text-sm text-[#123F35]">
                                                                                    {{ !is_null($sub->score) ? number_format($sub->score, 1) : 'Belum dinilai' }}
                                                                                </span>
                                                                            </div>

                                                                            <form method="POST"
                                                                                  action="{{ route('admin.enrollments.submissions.reset', [$enrollment, $sub]) }}"
                                                                                  onsubmit="return confirm('Hapus & reset submission #{{ $sub->attempt_number }} ini beserta seluruh berkas lampirannya?')">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                        class="px-2.5 py-1 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-600 hover:text-white transition cursor-pointer">
                                                                                    Reset Submission
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </div>

                                                                    {{-- Teks Jawaban Peserta --}}
                                                                    @if (!empty($sub->submission_text))
                                                                        <div class="p-3 rounded-lg bg-gray-50 border border-gray-100 text-xs text-gray-700 whitespace-pre-line">
                                                                            <span class="block text-[11px] font-semibold text-gray-400 uppercase mb-1">Catatan / Jawaban Teks Peserta:</span>
                                                                            {{ $sub->submission_text }}
                                                                        </div>
                                                                    @endif

                                                                    {{-- Lampiran Berkas Jawaban Peserta (Nama File Asli) --}}
                                                                    @if ($sub->attachments->isNotEmpty())
                                                                        <div>
                                                                            <span class="block text-[11px] font-semibold text-gray-500 mb-1.5">Berkas Jawaban Peserta:</span>
                                                                            <div class="flex flex-wrap gap-2">
                                                                                @foreach ($sub->attachments as $att)
                                                                                    @php
                                                                                        $media = $att->media;
                                                                                        $fileUrl = $media && $media->file_path ? asset('storage/' . $media->file_path) : '#';
                                                                                        $fileName = $media->file_name ?? $media->original_name ?? basename($media->file_path ?? 'Berkas Jawaban');
                                                                                        $mimeType = $media->mime_type ?? '';
                                                                                    @endphp
                                                                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-50 text-xs">
                                                                                        <span class="font-medium text-gray-800 max-w-[220px] truncate" title="{{ $fileName }}">
                                                                                            {{ $fileName }}
                                                                                        </span>
                                                                                        @if ($fileUrl !== '#')
                                                                                            <button type="button"
                                                                                                    @click="openPreview('{{ $fileUrl }}', '{{ addslashes($fileName) }}', '{{ $mimeType }}')"
                                                                                                    class="text-[#28745B] hover:underline font-semibold cursor-pointer">
                                                                                                Preview
                                                                                            </button>
                                                                                            <a href="{{ $fileUrl }}" download="{{ $fileName }}"
                                                                                               class="text-gray-600 hover:text-gray-900 font-semibold">
                                                                                                Unduh
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    @endif

                                                                    {{-- Feedback Instruktur & Lampiran Feedback (Nama File Asli) --}}
                                                                    @if (!empty($sub->feedback) || $sub->feedbackAttachments->isNotEmpty())
                                                                        <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 space-y-2 text-xs">
                                                                            <div class="flex items-center justify-between">
                                                                                <span class="font-bold text-[#123F35]">
                                                                                    Feedback Instruktur {{ $sub->grader ? "({$sub->grader->name})" : '' }}
                                                                                </span>
                                                                                @if ($sub->graded_at)
                                                                                    <span class="text-[11px] text-gray-500">{{ $sub->graded_at->format('d M Y H:i') }}</span>
                                                                                @endif
                                                                            </div>

                                                                            @if (!empty($sub->feedback))
                                                                                <p class="text-gray-700 whitespace-pre-line">{{ $sub->feedback }}</p>
                                                                            @endif

                                                                            @if ($sub->feedbackAttachments->isNotEmpty())
                                                                                <div class="pt-1 flex flex-wrap gap-2">
                                                                                    @foreach ($sub->feedbackAttachments as $fbAtt)
                                                                                        @php
                                                                                            $fbMedia = $fbAtt->media;
                                                                                            $fbUrl = $fbMedia && $fbMedia->file_path ? asset('storage/' . $fbMedia->file_path) : '#';
                                                                                            $fbName = $fbMedia->file_name ?? $fbMedia->original_name ?? basename($fbMedia->file_path ?? 'Lampiran Feedback');
                                                                                            $fbMime = $fbMedia->mime_type ?? '';
                                                                                        @endphp
                                                                                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-white border border-emerald-200 text-xs">
                                                                                            <span class="font-medium text-gray-800 max-w-[200px] truncate" title="{{ $fbName }}">{{ $fbName }}</span>
                                                                                            @if ($fbUrl !== '#')
                                                                                                <button type="button"
                                                                                                        @click="openPreview('{{ $fbUrl }}', '{{ addslashes($fbName) }}', '{{ $fbMime }}')"
                                                                                                        class="text-[#28745B] hover:underline font-semibold cursor-pointer">
                                                                                                    Preview
                                                                                                </button>
                                                                                                <a href="{{ $fbUrl }}" download="{{ $fbName }}"
                                                                                                   class="text-gray-600 hover:text-gray-900 font-semibold">
                                                                                                    Unduh
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-10 text-center">
                            <p class="text-sm font-semibold text-gray-700">Belum ada struktur pertemuan pada pelatihan ini.</p>
                        </div>
                    @endforelse
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL TOLAK PENDAFTARAN --}}
    <div x-show="rejectModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div @click.away="rejectModal = false"
             class="bg-white rounded-2xl max-w-md w-full shadow-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-rose-700 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold">Tolak Bukti Pembayaran</h3>
                    <p class="text-xs text-rose-100 mt-0.5 truncate">{{ $enrollment->user->name ?? '-' }} &bull; {{ $enrollment->course->title ?? '-' }}</p>
                </div>
                <button type="button" @click="rejectModal = false" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.enrollments.reject', $enrollment) }}" class="p-6 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="rejection_reason" class="block text-xs font-semibold text-gray-700 mb-1.5">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="rejection_reason"
                              id="rejection_reason"
                              rows="3"
                              required
                              placeholder="Contoh: Nominal transfer tidak sesuai atau bukti kurang jelas..."
                              class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition"></textarea>
                    <p class="mt-1 text-[11px] text-gray-500">Alasan ini akan ditampilkan kepada peserta di katalog kelas agar dapat mengunggah ulang bukti yang benar.</p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" @click="rejectModal = false"
                            class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
                        Tolak Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PREVIEW BERKAS (PDF / GAMBAR / UNDUH) --}}
    <div x-show="previewModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/65 backdrop-blur-xs">
        <div @click.away="previewModal = false"
             class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 bg-[#28745B] text-white flex items-center justify-between gap-4">
                <h3 class="text-sm font-bold truncate" x-text="previewTitle"></h3>
                <div class="flex items-center gap-3 shrink-0">
                    <a :href="previewUrl"
                       :download="previewTitle"
                       class="px-3 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-semibold transition">
                        Unduh Berkas
                    </a>
                    <button type="button" @click="previewModal = false" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-4 bg-gray-100 flex-1 overflow-auto flex items-center justify-center min-h-[60vh]">
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-[72vh] rounded-lg border border-gray-300 bg-white"></iframe>
                </template>

                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" :alt="previewTitle" class="max-h-[72vh] max-w-full rounded-lg shadow object-contain">
                </template>

                <template x-if="previewType === 'other'">
                    <div class="text-center p-8 bg-white rounded-xl border border-gray-200 max-w-md">
                        <p class="text-sm font-semibold text-gray-800 mb-2">Pratinjau langsung tidak tersedia untuk format berkas ini.</p>
                        <p class="text-xs text-gray-500 mb-4">Silakan unduh berkas untuk membukanya di perangkat Anda.</p>
                        <a :href="previewUrl"
                           :download="previewTitle"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#28745B] text-white text-xs font-semibold hover:bg-[#123F35] transition">
                            Unduh Berkas Sekarang
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
