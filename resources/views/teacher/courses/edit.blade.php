@extends('layouts.app')

@section('title', 'Edit Kursus - LPP-JPH LMS')
@section('header_title', 'Edit Kursus')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    
    <!-- Tombol Navigasi Kembali ke Katalog -->
    <div class="flex items-center justify-start">
        <a href="{{ route('teacher.courses.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 hover:text-[#123F35] transition bg-white px-3.5 py-2 rounded-xl border border-slate-300 shadow-2xs">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Katalog Pelatihan</span>
        </a>
    </div>

    <!-- Container Utama -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-2xs overflow-hidden">
        
        <!-- Header Container Warna Hijau bg-[#28745B] -->
        <div class="bg-[#28745B] p-4 sm:p-5 px-6 text-white flex items-center space-x-2.5">
            <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            <h2 class="text-base font-bold text-white tracking-wide">Edit Informasi Pelatihan</h2>
        </div>

        <!-- Body Form -->
        <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Kode & Judul -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-xs font-bold text-[#123F35] mb-1">Kode Kursus <span class="text-red-500">*</span></label>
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

            <!-- Biaya / Harga Pelatihan -->
            <div x-data="{ isPaid: {{ old('is_paid', ($course->is_paid || ($course->price ?? 0) > 0) ? 1 : 0) ? 'true' : 'false' }} }" class="p-4 bg-[#F7F5EE] rounded-2xl border border-slate-300 space-y-3">
                <input type="hidden" name="is_paid" :value="isPaid ? 1 : 0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-bold text-[#123F35]">Skema Biaya Pelatihan</label>
                        <p class="text-[11px] text-slate-500">Pilih apakah kursus ini gratis atau berbayar (memerlukan verifikasi pembayaran).</p>
                    </div>
                    <div class="inline-flex rounded-xl bg-white p-1 border border-slate-300 self-start sm:self-auto">
                        <button type="button"
                                @click="isPaid = false; $refs.priceInput.value = 0"
                                :class="!isPaid ? 'bg-[#28745B] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            Gratis
                        </button>
                        <button type="button"
                                @click="isPaid = true"
                                :class="isPaid ? 'bg-[#28745B] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            Berbayar
                        </button>
                    </div>
                </div>

                <div x-show="isPaid" x-cloak class="pt-1">
                    <label for="price" class="block text-xs font-bold text-[#123F35] mb-1">Harga Pelatihan (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-2.5 text-sm font-bold text-slate-500">Rp</span>
                        <input type="number" id="price" name="price" x-ref="priceInput" min="0" step="1000"
                               value="{{ old('price', $course->price ?? 0) }}"
                               placeholder="Contoh: 250000"
                               class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] transition">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Masukkan 0 jika pelatihan gratis.</p>
                </div>
                @error('price')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload & Hapus Thumbnail Gambar -->
            <div x-data="{ removeThumbnail: false }">
                <label for="thumbnail" class="block text-xs font-bold text-[#123F35] mb-1">Gambar Thumbnail Kursus <span class="text-slate-400 font-normal">(Opsional)</span></label>
                
                <input type="hidden" name="remove_thumbnail" :value="removeThumbnail ? 1 : 0">

                @if($course->thumbnail)
                    <div class="mb-2.5 flex items-center gap-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="relative w-32 h-20 rounded-xl overflow-hidden border border-slate-300 shadow-2xs shrink-0"
                             :class="removeThumbnail ? 'opacity-40 grayscale' : ''">
                            <img src="{{ asset('storage/' . $course->thumbnail->file_path) }}" alt="Thumbnail saat ini" class="w-full h-full object-cover">
                        </div>
                        <div class="space-y-1.5">
                            <p class="text-xs font-semibold text-slate-700" x-show="!removeThumbnail">Thumbnail aktif saat ini</p>
                            <p class="text-xs font-semibold text-red-600" x-show="removeThumbnail" x-cloak>Thumbnail ditandai untuk dihapus saat disimpan</p>
                            
                            <button type="button"
                                    @click="removeThumbnail = !removeThumbnail"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                                    :class="removeThumbnail ? 'bg-slate-200 text-slate-700 hover:bg-slate-300' : 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span x-text="removeThumbnail ? 'Batalkan Hapus Thumbnail' : 'Hapus Thumbnail'"></span>
                            </button>
                        </div>
                    </div>
                @endif

                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp"
                       @change="if ($event.target.files.length > 0) removeThumbnail = false"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/15 file:text-[#123F35] hover:file:bg-[#28745B]/25 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl cursor-pointer">
                <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengubah thumbnail, atau klik "Hapus Thumbnail" untuk menghapus gambar yang ada.</p>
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
                    <label for="certificate_background" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Awal <span class="text-red-500">*</span>
                    </label>
                    
                    @if($course->certificateBackground)
                        <div class="mb-2 relative group w-48 h-32 rounded-xl overflow-hidden border border-slate-300 shadow-2xs">
                            <img src="{{ asset('storage/' . $course->certificateBackground->file_path) }}" alt="Background Sertifikat Halaman Awal" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-[#123F35]/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <a href="{{ asset('storage/' . $course->certificateBackground->file_path) }}" target="_blank" class="text-[10px] bg-white text-[#123F35] font-bold px-2.5 py-1 rounded-lg shadow-xs">Lihat Gambar</a>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-red-600 font-medium mb-1">Belum ada template background halaman awal. Wajib mengunggah gambar background sertifikat.</p>
                    @endif

                    <input type="file" id="certificate_background" name="certificate_background" accept="image/jpeg,image/png,image/jpg,image/webp"
                           {{ $course->certificateBackground ? '' : 'required' }}
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">
                        {{ $course->certificateBackground ? 'Biarkan kosong jika tidak ingin mengganti template gambar latar halaman awal saat ini.' : 'Unggah template gambar background halaman awal berorientasi landscape (A4).' }}
                    </p>
                    @error('certificate_background')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Background Halaman Kompetensi -->
                <div class="space-y-2 pt-3 border-t border-slate-300/70">
                    <label for="certificate_competency_background" class="block text-xs font-bold text-[#123F35]">
                        Background Halaman Kompetensi <span class="text-red-500">*</span>
                    </label>
                    
                    @if($course->certificateCompetencyBackground)
                        <div class="mb-2 relative group w-48 h-32 rounded-xl overflow-hidden border border-slate-300 shadow-2xs">
                            <img src="{{ asset('storage/' . $course->certificateCompetencyBackground->file_path) }}" alt="Background Sertifikat Halaman Kompetensi" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-[#123F35]/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <a href="{{ asset('storage/' . $course->certificateCompetencyBackground->file_path) }}" target="_blank" class="text-[10px] bg-white text-[#123F35] font-bold px-2.5 py-1 rounded-lg shadow-xs">Lihat Gambar</a>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-red-600 font-medium mb-1">Belum ada template background halaman kompetensi. Wajib mengunggah gambar background kompetensi.</p>
                    @endif

                    <input type="file" id="certificate_competency_background" name="certificate_competency_background" accept="image/jpeg,image/png,image/jpg,image/webp"
                           {{ $course->certificateCompetencyBackground ? '' : 'required' }}
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 py-1 px-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#28745B]/20 file:text-[#123F35] hover:file:bg-[#28745B]/30 bg-white border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[11px] text-slate-500">
                        {{ $course->certificateCompetencyBackground ? 'Biarkan kosong jika tidak ingin mengganti template gambar latar halaman kompetensi saat ini.' : 'Unggah template gambar background halaman kompetensi berorientasi landscape (A4).' }}
                    </p>
                    @error('certificate_competency_background')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>


            <!-- Enrollment Key -->
            <div>
                <label for="enrollment_key" class="block text-xs font-bold text-[#123F35] mb-1">
                    Enrollment Key (Kunci Pendaftaran Student) <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center space-x-2">
                    <input type="text" id="enrollment_key" name="enrollment_key" value="{{ old('enrollment_key', $course->enrollment_key) }}" required
                           class="flex-1 px-3.5 py-2.5 bg-[#F7F5EE] border border-slate-300 rounded-xl text-sm font-extrabold text-[#123F35] uppercase focus:outline-none focus:ring-2 focus:ring-[#28745B] tracking-wider transition">
                </div>
                @error('enrollment_key')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Assign Pengajar Tambahan -->
            <div>
                <label class="block text-xs font-bold text-[#123F35] mb-1">Pengajar Tambahan (Instruktur)</label>
                <div class="bg-[#F7F5EE]/60 border border-slate-300 rounded-xl p-3 max-h-40 overflow-y-auto space-y-2">
                    @forelse($teachers as $teacher)
                        <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer hover:bg-white p-1.5 rounded-lg transition">
                            <input type="checkbox" name="instructors[]" value="{{ $teacher->id }}"
                                   {{ (is_array(old('instructors')) && in_array($teacher->id, old('instructors'))) || (isset($assignedInstructorIds) && in_array($teacher->id, $assignedInstructorIds)) ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#28745B] border-slate-300 rounded focus:ring-[#28745B]">
                            <span class="font-semibold text-[#123F35]">{{ $teacher->name }} <span class="text-slate-400 font-normal">({{ $teacher->email }})</span></span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 italic">Tidak ada pengajar lain yang tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold text-[#123F35] mb-1">Deskripsi Pelatihan</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full p-3.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition">{{ old('description', $course->description) }}</textarea>
            </div>

            <!-- Status Pelatihan -->
            <div>
                <label for="status" class="block text-xs font-bold text-[#123F35] mb-1">Status Pelatihan <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                        class="w-full px-3.5 py-2.5 bg-[#F7F5EE]/60 border border-slate-300 rounded-xl text-sm font-semibold text-[#123F35] focus:outline-none focus:ring-2 focus:ring-[#28745B] focus:bg-white transition cursor-pointer">
                    <option value="draft" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>Draft (Belum Dipublikasikan)</option>
                    <option value="published" {{ old('status', $course->status) === 'published' ? 'selected' : '' }}>Published (Aktif & Bisa Dicari Student)</option>
                    <option value="archived" {{ old('status', $course->status) === 'archived' ? 'selected' : '' }}>Archived (Diarsipkan)</option>
                </select>
                @error('status')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-200">
                <a href="{{ route('teacher.courses.index') }}" class="px-4 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="bg-[#28745B] hover:bg-[#123F35] text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-xs cursor-pointer">
                    Perbarui Kursus
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
