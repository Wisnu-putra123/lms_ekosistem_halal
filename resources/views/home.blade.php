<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Platform pembelajaran Lembaga Pelaksana Pelatihan Jaminan Produk Halal.">
    <title>LPP-JPH | Pelatihan Jaminan Produk Halal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-slate-800 antialiased">
    @php
        $institutionName = 'LPP-JPH';
        $institutionFullName = 'Lembaga Pelaksana Pelatihan Jaminan Produk Halal';

        $aboutParagraphs = [
            'LPP-JPH merupakan lembaga pelatihan yang berfokus pada pengembangan pengetahuan dan kompetensi di bidang Jaminan Produk Halal.',
            'Melalui platform pembelajaran digital ini, peserta dapat mengakses materi, mengikuti evaluasi, mengumpulkan tugas, dan memantau perkembangan pembelajaran dalam satu tempat.',
        ];

        $learningFeatures = [
            ['icon' => 'book-open', 'title' => 'Materi Terstruktur', 'description' => 'Materi disusun berdasarkan course dan pertemuan agar peserta dapat belajar secara bertahap.'],
            ['icon' => 'clipboard-check', 'title' => 'Kuis dan Evaluasi', 'description' => 'Latih pemahaman melalui kuis, batas waktu jika diterapkan, dan hasil percobaan.'],
            ['icon' => 'file-text', 'title' => 'Tugas dan Umpan Balik', 'description' => 'Kumpulkan tugas sesuai metode yang ditentukan dan lihat feedback dari pengajar.'],
            ['icon' => 'chart-no-axes-column', 'title' => 'Pantau Progres', 'description' => 'Lihat perkembangan pembelajaran dan nilai dari aktivitas yang telah diselesaikan.'],
            ['icon' => 'award', 'title' => 'Informasi Sertifikat', 'description' => 'Pantau pemenuhan persyaratan dan status sertifikat sesuai kebijakan program.'],
            ['icon' => 'monitor-smartphone', 'title' => 'Belajar Secara Online', 'description' => 'Akses pembelajaran melalui browser pada perangkat yang terhubung ke internet.'],
        ];

        $trainingSteps = [
            ['number' => '01', 'title' => 'Buat Akun', 'description' => 'Daftarkan akun peserta dan lengkapi informasi yang diperlukan.'],
            ['number' => '02', 'title' => 'Pilih Program', 'description' => 'Pelajari informasi course yang tersedia dan ikuti program sesuai ketentuannya.'],
            ['number' => '03', 'title' => 'Ikuti Pembelajaran', 'description' => 'Pelajari materi, kerjakan kuis, dan kumpulkan tugas yang diwajibkan.'],
            ['number' => '04', 'title' => 'Selesaikan Persyaratan', 'description' => 'Penuhi ketentuan pembelajaran dan penilaian untuk proses penyelesaian serta sertifikat.'],
        ];

        $faqs = [
            ['question' => 'Bagaimana cara mengikuti pelatihan?', 'answer' => 'Buat akun melalui halaman Daftar, masuk ke platform, lalu ikuti petunjuk enrollment atau pendaftaran pada program yang tersedia. Detail prosedur dapat disesuaikan dengan kebijakan lembaga.'],
            ['question' => 'Apakah materi dapat diakses secara online?', 'answer' => 'Ya, platform dirancang untuk diakses melalui browser dengan koneksi internet. Ketersediaan setiap materi mengikuti pengaturan course.'],
            ['question' => 'Bagaimana cara mengetahui progres dan nilai?', 'answer' => 'Peserta dapat melihat progres serta hasil aktivitas pembelajaran melalui dashboard atau halaman nilai yang tersedia pada akun masing-masing.'],
            ['question' => 'Kapan sertifikat diberikan?', 'answer' => 'Sertifikat diproses setelah peserta memenuhi persyaratan program dan melalui proses pemeriksaan atau persetujuan sesuai kebijakan lembaga.'],
            ['question' => 'Ke mana saya harus menghubungi jika mengalami kendala?', 'answer' => 'Hubungi tim pengelola melalui informasi kontak yang tercantum di bagian Kontak.'],
        ];
    @endphp

    <!-- Navbar -->
    <header class="sticky top-0 z-50 border-b border-emerald-950/10 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="#beranda" class="flex items-center gap-3" aria-label="LPP-JPH, Beranda">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl text-white">
                    <img src="{{ asset('images/logo_telkom_transparan2.png') }}">
                </span>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl text-white">
                    <img src="{{ asset('images/logo_lms_lppjph_transparan2.png') }}">
                </span>
                <span class="leading-tight">
                    <span class="block text-lg font-extrabold tracking-tight text-emerald-950">{{ $institutionName }}</span>
                    <span class="hidden text-xs text-slate-500 sm:block">Pelatihan Jaminan Produk Halal</span>
                </span>
            </a>

            <div class="hidden items-center gap-6 lg:flex">
                <a href="#beranda" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Beranda</a>
                <a href="#profil" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Profil</a>
                <a href="#organisasi" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Organisasi</a>
                <a href="#layanan" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Layanan</a>
                <a href="#fitur" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Fitur LMS</a>
                <a href="#alur" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Alur Pelatihan</a>
                <a href="#faq" class="text-sm font-medium text-slate-600 hover:text-emerald-800">FAQ</a>
                <a href="#kontak" class="text-sm font-medium text-slate-600 hover:text-emerald-800">Kontak</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @php
                        $dashboardRoute = match (auth()->user()->role) {
                            'admin'   => route('admin.dashboard'),
                            'teacher' => route('teacher.dashboard'),
                            'student' => route('student.dashboard'),
                            default   => route('home'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="rounded-lg bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-lg bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">Daftar</a>
                    @endif
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="beranda" class="relative isolate overflow-hidden bg-[#123F35] text-white border-b border-[#E7C982]/20">
            <!-- Pola Geometris & Radial Glow Halus -->
            <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-[#28745B]/60 via-[#123F35] to-[#123F35]"></div>
            <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.04]" style="background-image: radial-gradient(#E7C982 1px, transparent 1px); background-size: 36px 36px;"></div>
            <div class="pointer-events-none absolute -right-24 top-10 -z-10 h-96 w-96 rounded-full bg-[#E7C982]/10 blur-3xl"></div>

            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8 lg:py-28">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                    
                    <!-- Kolom Kiri: Asymmetric Editorial Copy & CTA -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2.5 border-l-2 border-[#E7C982] pl-3">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#E7C982]">
                                Universitas Telkom &bull; CoE Smart MSME &amp; Halal
                            </span>
                        </div>

                        <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-6xl">
                            LPP-JPH <br class="hidden sm:inline" />
                            <span class="text-[#E7C982]">Lembaga Pelaksana Pelatihan Jaminan Produk Halal</span>
                        </h1>

                        <p class="max-w-2xl text-sm sm:text-base lg:text-lg leading-relaxed text-emerald-100/85">
                            Menjadi pusat unggulan berbasis teknologi digital untuk memberdayakan UMKM dan membangun ekosistem halal nasional menuju pusat industri halal dunia. Kami berfokus meningkatkan daya saing yang efisien, produktif, ramah lingkungan, dan berkelanjutan bagi kesejahteraan masyarakat.
                        </p>

                        <!-- CTA Action Buttons -->
                        <div class="flex flex-col gap-3.5 pt-2 sm:flex-row sm:items-center">
                            <a href="#layanan" class="group inline-flex items-center justify-center gap-2 rounded-xl bg-[#E7C982] px-7 py-3.5 text-sm font-extrabold text-[#123F35] shadow-lg shadow-[#E7C982]/10 transition duration-300 hover:-translate-y-0.5 hover:bg-[#e0be71]">
                                Jelajahi Program
                                <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                            </a>
                            @auth
                                @php
                                    $dashboardRoute = match (auth()->user()->role) {
                                        'admin'   => route('admin.dashboard'),
                                        'teacher' => route('teacher.dashboard'),
                                        'student' => route('student.dashboard'),
                                        default   => route('home'),
                                    };
                                @endphp
                                <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/5 px-7 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition duration-300 hover:bg-white/15 hover:border-[#E7C982]/50">
                                    Masuk ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/5 px-7 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition duration-300 hover:bg-white/15 hover:border-[#E7C982]/50">
                                    Masuk LMS
                                </a>
                            @endauth
                        </div>

                        <p class="text-xs text-emerald-100/70">
                            Belajar terarah, evaluasi terukur, progres terdokumentasi.
                        </p>
                    </div>

                    <!-- Kolom Kanan: Layered Image Composition -->
                    <div class="lg:col-span-5">
                        <div class="relative mx-auto max-w-md lg:max-w-none group">
                            <!-- Lapisan Bingkai Belakang -->
                            <div class="absolute -bottom-4 -right-4 h-full w-full rounded-3xl border-2 border-[#E7C982]/30 bg-[#28745B]/20 transition-transform duration-500 group-hover:translate-x-1 group-hover:translate-y-1"></div>
                            <div class="absolute -left-3 -top-3 z-20 rounded-2xl border border-[#E7C982]/40 bg-[#123F35] px-4 py-2.5 shadow-xl">
                                <span class="block text-[10px] font-bold uppercase tracking-widest text-[#E7C982]">Platform Resmi</span>
                                <span class="text-xs font-extrabold text-white">LMS Ekosistem Halal</span>
                            </div>

                            <!-- Foto Utama -->
                            <div class="relative z-10 overflow-hidden rounded-3xl border border-white/15 bg-[#0d2e27] shadow-2xl aspect-[4/3]">
                                <img src="{{ asset('images/logo_lms_lppjph_background putih.jpg') }}"
                                     onerror="this.src='https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80'"
                                     alt="Pelatihan dan Pengembangan Kompetensi Jaminan Produk Halal LPP-JPH Universitas Telkom"
                                     class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#123F35]/90 via-[#123F35]/20 to-transparent"></div>
                                <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-3">
                                    <div>
                                        <span class="block text-[10px] font-bold uppercase tracking-widest text-[#E7C982]">Berstandar Nasional</span>
                                        <span class="text-sm font-extrabold text-white">Edukasi &amp; Pelatihan Halal Digital</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Highlight Keunggulan Platform (Baris Bawah) -->
                <div class="mt-14 grid grid-cols-1 gap-4 border-t border-white/15 pt-8 sm:grid-cols-3">
                    <div class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition hover:border-[#E7C982]/40">
                        <span class="text-2xl font-black tracking-tighter text-[#E7C982]/80">01</span>
                        <div>
                            <div class="text-base font-extrabold text-white">Terstruktur</div>
                            <div class="mt-0.5 text-xs text-emerald-100/75">Materi &amp; Pertemuan Sesuai Kurikulum</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition hover:border-[#E7C982]/40">
                        <span class="text-2xl font-black tracking-tighter text-[#E7C982]/80">02</span>
                        <div>
                            <div class="text-base font-extrabold text-white">Evaluatif</div>
                            <div class="mt-0.5 text-xs text-emerald-100/75">Penilaian Berbasis Assignment</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm transition hover:border-[#E7C982]/40">
                        <span class="text-2xl font-black tracking-tighter text-[#E7C982]/80">03</span>
                        <div>
                            <div class="text-base font-extrabold text-white">Sertifikasi</div>
                            <div class="mt-0.5 text-xs text-emerald-100/75">Penerbitan Sertifikat Digital Resmi</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Profil Singkat, Visi & Misi LPP-JPH -->
        <section id="profil" class="scroll-mt-24 relative overflow-hidden bg-[#F7F5EE] py-20 sm:py-28 border-b border-[#123F35]/10">
            <!-- Pola Geometris & Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(#123F35 1px, transparent 1px), radial-gradient(#28745B 1px, #F7F5EE 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px;"></div>
            <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-[#E7C982]/25 blur-3xl"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-16 lg:space-y-20">

                <!-- 1. PROFIL LEMBAGA (Balanced Two-Column Editorial Layout) -->
                <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                    
                    <!-- Kolom Kiri: Teks Profil -->
                    <div class="lg:col-span-6 space-y-6 profil-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out">
                        <div class="inline-flex items-center gap-2.5 border-l-2 border-[#28745B] pl-3">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                01 &bull; Profil &amp; Visi Misi
                            </span>
                        </div>

                        <h2 class="text-3xl font-extrabold tracking-tight text-[#123F35] sm:text-4xl lg:text-5xl leading-[1.15]">
                            LPP-JPH <br class="hidden sm:inline" />
                            <span class="text-[#28745B]">Universitas Telkom</span>
                        </h2>

                        <div class="space-y-4 text-sm sm:text-base leading-relaxed text-[#123F35]/85">
                            <p>
                                Bernaung di bawah <strong class="font-bold text-[#123F35]">Center of Excellence (CoE) Smart MSME &amp; Halal Ecosystem</strong>, kami hadir sebagai pusat unggulan dalam pemberdayaan UMKM dan pembangunan ekosistem halal nasional berbasis teknologi digital guna mendukung Indonesia sebagai pusat industri halal dunia.
                            </p>
                            <p class="text-xs sm:text-sm text-[#123F35]/75 border-l-2 border-[#E7C982] pl-4 italic">
                                Mengintegrasikan standar regulasi halal nasional, keahlian akademisi Universitas Telkom, dan ekosistem pembelajaran digital yang modern serta terukur.
                            </p>
                        </div>

                        <!-- Highlight Kelembagaan Ringkas -->
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div class="group rounded-xl bg-white p-4 border border-[#123F35]/10 shadow-xs transition duration-300 hover:-translate-y-1 hover:border-[#28745B]/40 hover:shadow-md">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-[#28745B]">Afiliasi</span>
                                <span class="mt-1 block text-xs sm:text-sm font-bold text-[#123F35]">Universitas Telkom</span>
                            </div>
                            <div class="group rounded-xl bg-white p-4 border border-[#123F35]/10 shadow-xs transition duration-300 hover:-translate-y-1 hover:border-[#28745B]/40 hover:shadow-md">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-[#28745B]">Naungan</span>
                                <span class="mt-1 block text-xs sm:text-sm font-bold text-[#123F35]">CoE Smart MSME &amp; Halal</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Layered Visual Composition -->
                    <div class="lg:col-span-6 profil-reveal opacity-0 translate-y-6 transition-all duration-700 delay-150 ease-out">
                        <div class="relative mx-auto max-w-lg lg:max-w-none group">
                            <!-- Lapisan Belakang (Bingkai Hijau & Emas) -->
                            <div class="absolute -bottom-4 -right-4 h-full w-full rounded-2xl border-2 border-[#28745B]/30 bg-[#123F35]/5 transition-transform duration-500 group-hover:translate-x-1 group-hover:translate-y-1"></div>
                            <!-- Aksen Sudut Kiri Atas -->
                            <div class="absolute -left-3 -top-3 z-20 h-16 w-16 rounded-xl bg-[#123F35] p-3 text-white shadow-lg border border-[#E7C982]/40 flex flex-col items-center justify-center transition-transform duration-500 group-hover:-rotate-3 group-hover:scale-105">
                                <img src="{{ asset('images/logo_lms_lppjph_transparan_putih.png') }}" alt="Logo LPP-JPH" class="h-9 w-9 object-contain">
                            </div>

                            <!-- Container Foto Utama -->
                            <div class="relative z-10 overflow-hidden rounded-2xl bg-white shadow-xl border border-[#123F35]/15 aspect-[4/3]">
                                <img src="{{ asset('images/Gambar profil LPP-JPH.jpeg') }}"
                                     onerror="this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1000&q=80'"
                                     alt="Kegiatan Pelatihan dan Edukasi Jaminan Produk Halal LPP-JPH Universitas Telkom"
                                     class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                <!-- Overlay Gradasi Bawah Hijau Tua -->
                                <div class="absolute inset-0 bg-gradient-to-t from-[#123F35]/90 via-[#123F35]/20 to-transparent"></div>
                                <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-4 text-white">
                                    <div>
                                        <span class="block text-[10px] font-bold uppercase tracking-widest text-[#E7C982]">Lembaga Pelaksana Pelatihan</span>
                                        <span class="text-sm sm:text-base font-extrabold leading-snug">Ekosistem Halal Berbasis Digital</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. PERNYATAAN VISI (Visually Prominent Editorial Statement) -->
                <div class="profil-reveal opacity-0 translate-y-6 transition-all duration-700 delay-200 ease-out relative overflow-hidden rounded-3xl bg-[#123F35] px-6 py-10 sm:px-12 sm:py-14 text-white shadow-2xl border border-[#E7C982]/30 group">
                    <!-- Aksen Geometris Sudut & Radial Glow -->
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#28745B]/50 via-transparent to-transparent"></div>
                    <div class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full border border-[#E7C982]/20 transition-transform duration-700 group-hover:scale-110"></div>
                    <div class="pointer-events-none absolute -left-16 -bottom-16 h-64 w-64 rounded-full border border-white/10 transition-transform duration-700 group-hover:scale-110"></div>
                    <div class="pointer-events-none absolute left-0 top-0 h-full w-2 bg-[#E7C982]"></div>

                    <div class="relative z-10 mx-auto max-w-4xl text-center space-y-5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#E7C982]/40 bg-[#E7C982]/10 px-4 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E7C982] backdrop-blur-xs">
                            Visi LPP-JPH Universitas Telkom
                        </span>

                        <blockquote class="text-lg sm:text-2xl lg:text-[26px] font-bold leading-relaxed tracking-tight text-white">
                            &ldquo;Menjadi lembaga pelatihan terdepan dan terpercaya dalam pengembangan kompetensi sumber daya manusia di bidang Jaminan Produk Halal yang profesional, berintegritas, dan berstandar nasional.&rdquo;
                        </blockquote>

                        <div class="mx-auto h-0.5 w-24 bg-[#E7C982]/60 transition-all duration-500 group-hover:w-36"></div>
                    </div>
                </div>

                <!-- 3. LIMA PILAR MISI (Numbered Editorial Blocks) -->
                @php
                    $missions = [
                        'Menyelenggarakan pelatihan berkualitas yang berbasis pada regulasi halal nasional.',
                        'Meningkatkan kompetensi SDM pelaku usaha melalui pendekatan pembelajaran yang inovatif dan aplikatif.',
                        'Mendukung implementasi Sistem Jaminan Produk Halal (SJPH) secara efektif di berbagai sektor industri.',
                        'Menjalin kerja sama strategis dengan instansi pemerintah, lembaga sertifikasi halal, industri, dan akademisi dalam pengembangan ekosistem halal.',
                        'Mengembangkan kurikulum dan metode pelatihan yang adaptif terhadap perkembangan ilmu pengetahuan, teknologi, dan kebutuhan industri halal global.',
                    ];
                @endphp

                <div class="space-y-8">
                    <div class="profil-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#123F35]/15 pb-5">
                        <div class="space-y-1.5">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                Arah Strategis
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#123F35]">
                                Misi LPP-JPH Universitas Telkom
                            </h3>
                        </div>
                        <!-- <span class="inline-flex items-center self-start sm:self-auto rounded-lg bg-[#123F35] px-3.5 py-1.5 text-xs font-extrabold text-white border border-[#E7C982]/30 shadow-xs">
                            5 Pilar Utama
                        </span> -->
                    </div>

                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-6">
                        @foreach ($missions as $index => $mission)
                            @php
                                $colSpan = $index < 3 ? 'lg:col-span-2' : 'lg:col-span-3';
                                $isAccent = $index === 0 || $index === 4;
                                $delayClass = match ($index) {
                                    0 => 'delay-75',
                                    1 => 'delay-150',
                                    2 => 'delay-200',
                                    3 => 'delay-300',
                                    default => 'delay-300',
                                };
                            @endphp
                            <article class="profil-reveal opacity-0 translate-y-6 transition-all duration-500 {{ $delayClass }} ease-out group relative flex flex-col justify-between rounded-2xl p-6 sm:p-7 hover:-translate-y-1.5 {{ $colSpan }} {{ $isAccent ? 'bg-[#123F35] text-white border border-[#E7C982]/30 shadow-md hover:shadow-xl hover:border-[#E7C982]' : 'bg-white text-[#123F35] border border-[#123F35]/15 shadow-xs hover:border-[#28745B] hover:shadow-lg' }}">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-3xl sm:text-4xl font-black tracking-tighter transition duration-300 {{ $isAccent ? 'text-[#E7C982]/80 group-hover:text-[#E7C982] group-hover:scale-105' : 'text-[#28745B]/30 group-hover:text-[#28745B] group-hover:scale-105' }}">
                                            0{{ $index + 1 }}
                                        </span>
                                        <span class="h-1.5 w-8 rounded-full transition-all duration-300 group-hover:w-14 {{ $isAccent ? 'bg-[#E7C982]/50 group-hover:bg-[#E7C982]' : 'bg-[#28745B]/25 group-hover:bg-[#28745B]' }}"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm font-medium leading-relaxed {{ $isAccent ? 'text-emerald-50/95' : 'text-[#123F35]/85' }}">
                                        {{ $mission }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Profil -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const revealElements = document.querySelectorAll('.profil-reveal');
                if (!revealElements.length) return;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealElements.forEach((el) => observer.observe(el));
            });
        </script>

        <!-- Struktur Organisasi LPP-JPH -->
        <section id="organisasi" class="scroll-mt-24 bg-white py-20 sm:py-28 relative overflow-hidden border-b border-[#123F35]/10">
            <!-- Pola Geometris & Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#123F35 1px, transparent 1px); background-size: 36px 36px;"></div>
            <div class="pointer-events-none absolute -right-24 top-10 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 bottom-10 h-96 w-96 rounded-full bg-[#E7C982]/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
                
                <!-- Header Section -->
                <div class="org-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out mx-auto max-w-3xl text-center space-y-4 mb-16">
                    <div class="inline-flex items-center gap-2.5 border-l-2 border-[#28745B] pl-3">
                        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                            02 &bull; Tata Kelola Lembaga
                        </span>
                    </div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-[#123F35] sm:text-4xl lg:text-5xl">
                        Struktur Organisasi <span class="text-[#28745B]">LPP-JPH</span>
                    </h2>
                    <p class="text-sm sm:text-base text-[#123F35]/80 leading-relaxed">
                        Susunan kepengurusan serta uraian tugas pengawakan Lembaga Pelaksana Pelatihan Jaminan Produk Halal Universitas Telkom.
                    </p>
                </div>

                <!-- Bagan Hierarki Struktur Organisasi -->
                <div class="flex flex-col items-center">
                    
                    <!-- Level 1: Unsur Pembina -->
                    <div class="org-reveal opacity-0 translate-y-6 transition-all duration-700 delay-75 ease-out w-full max-w-2xl group relative overflow-hidden rounded-3xl bg-[#123F35] p-6 sm:p-8 text-white shadow-xl border border-[#E7C982]/30 hover:shadow-2xl hover:border-[#E7C982]/60">
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#28745B]/50 via-transparent to-transparent"></div>
                        <div class="pointer-events-none absolute top-0 left-0 h-1.5 w-full bg-[#E7C982] transition-all duration-500"></div>
                        <div class="pointer-events-none absolute -right-10 -bottom-10 h-36 w-36 rounded-full border border-[#E7C982]/15 transition-transform duration-700 group-hover:scale-125"></div>

                        <div class="relative z-10">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-4 border-b border-white/15">
                                <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#E7C982]">
                                    Dewan Pembina
                                </span>
                                <span class="text-[11px] font-semibold text-emerald-100/80 uppercase tracking-wider">Universitas Telkom</span>
                            </div>
                            <ol class="space-y-2.5 text-xs sm:text-sm font-semibold text-white list-decimal list-inside">
                                <li class="transition duration-200 hover:text-[#E7C982]">Rektor Universitas Telkom</li>
                                <li class="transition duration-200 hover:text-[#E7C982]">Wakil Rektor Bidang Riset, Inovasi dan Kerjasama Universitas Telkom</li>
                                <li class="transition duration-200 hover:text-[#E7C982]">Ketua CoE Smart MSME &amp; Halal Ecosystem Universitas Telkom</li>
                            </ol>
                            <p class="mt-5 pt-4 border-t border-white/15 text-xs text-emerald-100/90 leading-relaxed">
                                <strong class="text-[#E7C982]">Tugas Pokok:</strong> Melakukan pembinaan dalam pelaksanaan tugas dan fungsi LPP-JPH Universitas Telkom.
                            </p>
                        </div>
                    </div>

                    <!-- Garis Penghubung Vertikal (Level 1 -> Level 2) -->
                    <div class="org-reveal opacity-0 transition-opacity duration-700 delay-150 flex flex-col items-center">
                        <div class="h-8 w-0.5 bg-gradient-to-b from-[#E7C982] to-[#28745B]"></div>
                        <div class="h-2 w-2 rounded-full bg-[#28745B] -mt-1"></div>
                    </div>

                    <!-- Level 2: Kepala LPP-JPH -->
                    <div class="org-reveal opacity-0 translate-y-6 transition-all duration-700 delay-200 ease-out w-full max-w-xl group relative overflow-hidden rounded-3xl bg-[#123F35] p-6 sm:p-8 text-white shadow-xl border border-[#E7C982]/40 text-center hover:-translate-y-1 hover:shadow-2xl hover:border-[#E7C982]">
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,_var(--tw-gradient-stops))] from-[#28745B]/45 via-transparent to-transparent"></div>
                        <div class="pointer-events-none absolute -left-8 -top-8 h-28 w-28 rounded-full border border-white/10 transition-transform duration-700 group-hover:scale-125"></div>
                        
                        <div class="relative z-10">
                            <span class="inline-block rounded-full bg-[#E7C982] px-4 py-1 text-[11px] font-extrabold uppercase tracking-[0.15em] text-[#123F35] mb-3 shadow-sm transition-transform duration-300 group-hover:scale-105">
                                Kepala LPP-JPH
                            </span>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                                Ir. Sri Widaningrum, M.T.
                            </h3>
                            <div class="mx-auto my-3 h-0.5 w-16 bg-[#E7C982]/60 transition-all duration-500 group-hover:w-28"></div>
                            <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                                Memimpin pelaksanaan tugas dan fungsi LPP-JPH Universitas Telkom.
                            </p>
                        </div>
                    </div>

                    <!-- Garis Penghubung Cabang (Level 2 -> Level 3) -->
                    <div class="org-reveal opacity-0 transition-opacity duration-700 delay-300 flex flex-col items-center w-full">
                        <div class="h-8 w-0.5 bg-[#28745B]/60"></div>
                        <div class="hidden lg:block w-3/4 h-0.5 bg-gradient-to-r from-[#28745B]/20 via-[#28745B]/70 to-[#28745B]/20"></div>
                    </div>

                    @php
                        $managers = [
                            [
                                'role' => 'Manajer SDM',
                                'name' => 'Dr. Farda Hasun',
                                'duty' => 'Mengkoordinir pembinaan, pengembangan dan ketersediaan trainer di LPP-JPH.',
                                'sub_unit' => 'Tim Pelatih',
                            ],
                            [
                                'role' => 'Manajer Training',
                                'name' => 'Haryasena Panduwiyasa, S.Kom., M.T., CPHRM',
                                'duty' => 'Mengkoordinir pelaksanaan pelatihan, sertifikasi dan evaluasi di LPP-JPH Universitas Telkom.',
                                'sub_unit' => null,
                            ],
                            [
                                'role' => 'Manajer Pemasaran',
                                'name' => 'Mifta Ardianti, S.T., M.Kom',
                                'duty' => 'Mengkoordinir pelaksanaan kegiatan pemasaran dan pengelolaan media sosial LPP-JPH.',
                                'sub_unit' => null,
                            ],
                            [
                                'role' => 'Manajer Administrasi & Keuangan',
                                'name' => 'Dr. Galuh Tresna Murti, S.E., M.Si.Ak',
                                'duty' => 'Memimpin penyediaan dukungan administrasi dan keuangan dalam pelaksanaan tugas dan fungsi LPP-JPH.',
                                'sub_unit' => null,
                            ],
                        ];
                    @endphp

                    <!-- Level 3: Jajaran 4 Manajer -->
                    <div class="grid w-full gap-6 sm:grid-cols-2 lg:grid-cols-4 mt-4 lg:mt-0">
                        @foreach ($managers as $index => $manager)
                            @php
                                $delayClass = match ($index) {
                                    0 => 'delay-100',
                                    1 => 'delay-200',
                                    2 => 'delay-300',
                                    default => 'delay-500',
                                };
                            @endphp
                            <div class="org-reveal opacity-0 translate-y-6 transition-all duration-500 {{ $delayClass }} ease-out flex flex-col items-center">
                                <!-- Garis Vertikal Cabang Desktop -->
                                <div class="hidden lg:flex flex-col items-center">
                                    <div class="h-6 w-0.5 bg-[#28745B]/50"></div>
                                    <div class="h-1.5 w-1.5 rounded-full bg-[#28745B] -mt-0.5 mb-2"></div>
                                </div>

                                <!-- Kartu Manajer -->
                                <div class="group w-full flex-1 flex flex-col justify-between rounded-2xl bg-[#F7F5EE] border border-[#123F35]/15 p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:bg-white hover:shadow-xl hover:border-[#28745B]">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="inline-block rounded-lg bg-[#28745B]/10 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#28745B] transition duration-300">
                                                {{ $manager['role'] }}
                                            </span>
                                            <span class="text-xs font-black text-[#123F35]/15 transition duration-300 group-hover:text-[#28745B]/40">
                                                0{{ $index + 1 }}
                                            </span>
                                        </div>
                                        <h4 class="text-base font-extrabold text-[#123F35] leading-snug">
                                            {{ $manager['name'] }}
                                        </h4>
                                        <div class="my-3 h-0.5 w-8 bg-[#28745B]/25 rounded-full transition-all duration-300 group-hover:w-14 group-hover:bg-[#E7C982]"></div>
                                        <p class="text-xs text-[#123F35]/75 leading-relaxed">
                                            {{ $manager['duty'] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Sub-unit di bawah Manajer SDM (Tim Pelatih) -->
                                @if ($manager['sub_unit'])
                                    <div class="flex flex-col items-center">
                                        <div class="h-6 w-0.5 bg-[#28745B]/50"></div>
                                        <div class="h-1.5 w-1.5 rounded-full bg-[#28745B] -mt-0.5"></div>
                                    </div>
                                    <div class="group w-full rounded-xl bg-[#123F35] px-4 py-3.5 text-center text-white shadow-md border border-[#E7C982]/30 transition duration-300 hover:-translate-y-0.5 hover:border-[#E7C982] hover:shadow-lg mt-1">
                                        <span class="text-xs font-extrabold tracking-[0.15em] text-white uppercase">
                                            {{ $manager['sub_unit'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Struktur Organisasi -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const orgElements = document.querySelectorAll('.org-reveal');
                if (!orgElements.length) return;

                const orgObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            orgObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                orgElements.forEach((el) => orgObserver.observe(el));
            });
        </script>

        <!-- Layanan Pelatihan & Katalog Kelas Aktif LPP-JPH -->
        <section id="layanan" class="scroll-mt-24 bg-[#F7F5EE] py-20 sm:py-28 relative overflow-hidden border-b border-[#123F35]/10">
            <!-- Pola Geometris & Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(#123F35 1px, transparent 1px), radial-gradient(#28745B 1px, #F7F5EE 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px;"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 -bottom-24 h-96 w-96 rounded-full bg-[#E7C982]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute right-0 top-0 h-full w-1 bg-gradient-to-b from-[#E7C982] via-[#28745B]/40 to-transparent"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full space-y-16 lg:space-y-20">
                
                <!-- Header Utama Section -->
                <div class="layanan-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out flex flex-col justify-between gap-6 sm:flex-row sm:items-end border-b border-[#123F35]/15 pb-7">
                    <div class="max-w-2xl space-y-3">
                        <div class="inline-flex items-center gap-2.5 border-l-2 border-[#28745B] pl-3">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                03 &bull; Layanan &amp; Program Pelatihan
                            </span>
                        </div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-[#123F35] sm:text-4xl lg:text-5xl leading-[1.15]">
                            Ruang Lingkup Layanan <span class="text-[#28745B]">LPP-JPH</span>
                        </h2>
                        <p class="text-sm sm:text-base leading-relaxed text-[#123F35]/80 pt-1">
                            Program pengembangan kompetensi SDM Jaminan Produk Halal serta kelas pelatihan aktif yang dapat Anda ikuti melalui platform LMS kami.
                        </p>
                    </div>
                    
                    @auth
                        <a href="{{ route('home') }}" class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#123F35] px-6 py-3.5 text-sm font-bold text-white shadow-md border border-[#E7C982]/30 transition duration-300 hover:-translate-y-0.5 hover:bg-[#28745B] hover:text-white hover:shadow-xl">
                            Ke Dashboard Saya <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#123F35] px-6 py-3.5 text-sm font-bold text-white shadow-md border border-[#E7C982]/30 transition duration-300 hover:-translate-y-0.5 hover:bg-[#28745B] hover:text-white hover:shadow-xl">
                            Masuk untuk Belajar <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                    @endauth
                </div>

                <!-- BAGIAN A: 10 Ruang Lingkup Layanan LPP-JPH (3 Klaster) -->
                @php
                    $serviceClusters = [
                        [
                            'badge' => 'Klaster 01',
                            'title' => 'Pelatihan Penyelia Halal',
                            'subtitle' => 'Pembekalan kompetensi penyelia halal sesuai skala dan skema sertifikasi usaha.',
                            'items' => [
                                'Pelatihan Penyelia Halal Mikro dan Kecil',
                                'Pelatihan Penyelia Halal Self-Declare',
                                'Pelatihan Penyelia Halal Reguler',
                            ],
                        ],
                        [
                            'badge' => 'Klaster 02',
                            'title' => 'Bimbingan Teknis (Bimtek)',
                            'subtitle' => 'Pendampingan praktis penerapan dan audit sistem jaminan halal di dunia usaha.',
                            'items' => [
                                'Bimbingan Teknis (Bimtek) Implementasi SJPH di Industri',
                                'Bimbingan Teknis (Bimtek) Pengembangan Dokumen Halal',
                                'Bimbingan Teknis (Bimtek) Audit Internal',
                                'Bimbingan Teknis (Bimtek) Sertifikasi Halal',
                            ],
                        ],
                        [
                            'badge' => 'Klaster 03',
                            'title' => 'Pelatihan Spesifik & Digital',
                            'subtitle' => 'Program keahlian teknis khusus profesi halal dan pembelajaran jarak jauh.',
                            'items' => [
                                'Pelatihan Juru Sembelih Halal (Juleha)',
                                'Pelatihan Auditor Halal',
                                'Pelatihan On-line / E-Learning Halal',
                            ],
                        ],
                    ];
                @endphp

                <div class="grid gap-6 lg:grid-cols-3">
                    @foreach ($serviceClusters as $cIndex => $cluster)
                        @php
                            $cDelay = match ($cIndex) {
                                0 => 'delay-75',
                                1 => 'delay-150',
                                default => 'delay-300',
                            };
                        @endphp
                        <div class="layanan-reveal opacity-0 translate-y-6 transition-all duration-700 {{ $cDelay }} ease-out group relative overflow-hidden rounded-3xl bg-[#123F35] p-7 sm:p-8 text-white shadow-xl border border-[#E7C982]/30 flex flex-col justify-between hover:-translate-y-1.5 hover:shadow-2xl hover:border-[#E7C982]/70">
                            <!-- Radial Glow & Gold Accent -->
                            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#28745B]/50 via-transparent to-transparent"></div>
                            <div class="pointer-events-none absolute top-0 left-0 h-1.5 w-full bg-[#E7C982]"></div>
                            <div class="pointer-events-none absolute -right-10 -bottom-10 h-32 w-32 rounded-full border border-[#E7C982]/15 transition-transform duration-700 group-hover:scale-125"></div>
                            
                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#E7C982]">
                                        <!-- <span class="h-1.5 w-1.5 rounded-full bg-[#E7C982]"></span> -->
                                        {{ $cluster['badge'] }}
                                    </span>
                                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-0.5 text-[11px] font-semibold text-emerald-100 backdrop-blur-xs">
                                        {{ count($cluster['items']) }} Layanan
                                    </span>
                                </div>

                                <h3 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                                    {{ $cluster['title'] }}
                                </h3>
                                <div class="my-3 h-0.5 w-10 bg-[#E7C982]/50 rounded-full transition-all duration-500 group-hover:w-20 group-hover:bg-[#E7C982]"></div>
                                <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed">
                                    {{ $cluster['subtitle'] }}
                                </p>

                                <ul class="mt-6 pt-5 border-t border-white/15 space-y-3">
                                    @foreach ($cluster['items'] as $item)
                                        <li class="flex items-start gap-2.5 text-xs sm:text-sm text-emerald-50/95 transition duration-200 hover:text-[#E7C982]">
                                            <svg class="h-4 w-4 shrink-0 text-[#E7C982] mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- BAGIAN B: Katalog Kelas Aktif di LMS -->
                <div class="pt-4 space-y-8">
                    <div class="layanan-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#123F35]/15 pb-5">
                        <div class="space-y-1">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                Kelas Tersedia
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#123F35]">
                                Katalog Kelas Aktif di LMS
                            </h3>
                            <p class="text-xs sm:text-sm text-[#123F35]/75 mt-0.5">
                                Daftar kelas pelatihan yang saat ini dibuka dan dipublikasikan pada sistem pembelajaran.
                            </p>
                        </div>
                        <!-- @isset($courses)
                            <span class="inline-flex items-center self-start sm:self-auto rounded-lg bg-[#123F35] px-3.5 py-1.5 text-xs font-extrabold text-[#E7C982] border border-[#E7C982]/30 shadow-xs">
                                {{ count($courses) }} Program Aktif
                            </span>
                        @endisset -->
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 items-stretch">
                        @isset($courses)
                            @forelse ($courses as $course)
                                @php
                                    // Deteksi label kategori dari kolom category (jika ada) atau otomatis dari judul course
                                    $courseCategory = $course->category_label ?? $course->category ?? null;
                                    if (empty($courseCategory)) {
                                        $titleLower = strtolower($course->title ?? '');
                                        if (str_contains($titleLower, 'bimtek') || str_contains($titleLower, 'bimbingan teknis')) {
                                            $courseCategory = 'Bimbingan Teknis';
                                        } elseif (str_contains($titleLower, 'juleha') || str_contains($titleLower, 'auditor') || str_contains($titleLower, 'e-learning') || str_contains($titleLower, 'online')) {
                                            $courseCategory = 'Pelatihan Spesifik & Digital';
                                        } else {
                                            $courseCategory = 'Pelatihan Penyelia Halal';
                                        }
                                    }
                                    $coursePrice = (float) ($course->price ?? 0);
                                    $cardDelay = match ($loop->index % 3) {
                                        0 => 'delay-75',
                                        1 => 'delay-150',
                                        default => 'delay-200',
                                    };
                                @endphp

                                <article class="layanan-reveal opacity-0 translate-y-6 transition-all duration-500 {{ $cardDelay }} ease-out group flex h-full flex-col overflow-hidden rounded-3xl border border-[#123F35]/15 bg-white shadow-sm hover:-translate-y-1.5 hover:shadow-2xl hover:border-[#28745B]">
                                    <!-- Card Header Green Palette -->
                                    <div class="relative flex min-h-44 flex-col justify-between gap-4 bg-[#28745B] p-6 text-white transition duration-500 group-hover:bg-[#123F35] overflow-hidden">
                                        <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full border border-white/10 transition-transform duration-700 group-hover:scale-125"></div>
                                        <div class="relative z-10 flex items-start justify-between gap-3">
                                            <!-- Label Kategori -->
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E7C982] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#123F35] shadow-xs">
                                                <!-- <span class="h-1.5 w-1.5 rounded-full bg-[#123F35]"></span> -->
                                                {{ $courseCategory }}
                                            </span>

                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 backdrop-blur-xs text-[#E7C982] border border-white/15 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            </span>
                                        </div>

                                        <h4 class="relative z-10 text-lg font-extrabold leading-snug text-white line-clamp-2">
                                            {{ $course->title }}
                                        </h4>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="flex flex-1 flex-col justify-between p-6">
                                        <p class="flex-1 text-xs sm:text-sm leading-relaxed text-[#123F35]/75 line-clamp-4">
                                            {{ \Illuminate\Support\Str::limit($course->description ?: 'Informasi program pelatihan akan tersedia melalui halaman course.', 140) }}
                                        </p>
                                        
                                        <div class="mt-6 pt-4 border-t border-[#123F35]/10 flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                @if (!empty($course->code))
                                                    <span class="inline-flex items-center rounded-md bg-[#F7F5EE] px-2.5 py-1 text-[11px] font-bold text-[#123F35] border border-[#28745B]/20">
                                                        {{ $course->code }}
                                                    </span>
                                                @else
                                                    <span class="text-[11px] font-medium text-slate-400">Kelas Aktif</span>
                                                @endif

                                                {{-- Badge Gratis / Berbayar --}}
                                                @if ($coursePrice > 0)
                                                    <span class="inline-flex items-center rounded-md bg-[#E7C982]/25 px-2.5 py-1 text-[11px] font-extrabold text-[#123F35] border border-[#E7C982]/60">
                                                        Rp {{ number_format($coursePrice, 0, ',', '.') }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-[#28745B]/10 px-2.5 py-1 text-[11px] font-extrabold text-[#28745B] border border-[#28745B]/25">
                                                        Gratis
                                                    </span>
                                                @endif
                                            </div>

                                            @auth
                                                <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-extrabold text-[#28745B] hover:text-[#123F35] transition">
                                                    Masuk Kelas <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                                                </a>
                                            @else
                                                <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-extrabold text-[#28745B] hover:text-[#123F35] transition">
                                                    Daftar / Masuk <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="layanan-reveal opacity-0 translate-y-6 transition-all duration-700 col-span-full rounded-3xl border border-dashed border-[#28745B]/35 bg-white/85 p-12 text-center backdrop-blur-xs shadow-xs">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#123F35] text-[#E7C982] shadow-md">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5v-16Z"/>
                                        </svg>
                                    </div>
                                    <h4 class="mt-4 text-base font-extrabold text-[#123F35]">Kelas Aktif Belum Tersedia</h4>
                                    <p class="mt-1 text-xs sm:text-sm text-[#123F35]/70">Belum ada course yang dipublikasikan. Silakan periksa kembali secara berkala.</p>
                                </div>
                            @endforelse
                        @else
                            <div class="col-span-full rounded-2xl border border-[#E7C982] bg-[#E7C982]/20 p-6 backdrop-blur-xs">
                                <p class="font-bold text-[#123F35]">Daftar course belum terhubung ke controller.</p>
                                <p class="mt-1 text-xs sm:text-sm text-[#123F35]/80">
                                    Kirim variabel <code>$courses</code> ke view ini dan filter course dengan status <code>published</code>. Setelah terhubung, kartu program akan dibuat otomatis dari tabel <code>courses</code>.
                                </p>
                            </div>
                        @endisset
                    </div>
                </div>

                <!-- Section Footer Note -->
                <p class="layanan-reveal opacity-0 transition-opacity duration-700 text-center text-[11px] leading-relaxed text-[#123F35]/60">
                    Catatan: Durasi, jadwal, persyaratan peserta, dan kuota dapat disesuaikan pada konfigurasi modul kelas masing-masing.
                </p>

            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Layanan -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const layananElements = document.querySelectorAll('.layanan-reveal');
                if (!layananElements.length) return;

                const layananObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            layananObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                layananElements.forEach((el) => layananObserver.observe(el));
            });
        </script>

        <!-- Learning Features / Fitur LMS -->
        <section id="fitur" class="scroll-mt-24 relative isolate overflow-hidden bg-[#123F35] py-20 sm:py-28 text-white border-b border-[#E7C982]/20">
            <!-- Pola Geometris & Radial Glow Halus -->
            <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#28745B]/55 via-[#123F35] to-[#123F35]"></div>
            <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.04]" style="background-image: radial-gradient(#E7C982 1px, transparent 1px); background-size: 36px 36px;"></div>
            <div class="pointer-events-none absolute -left-24 top-10 -z-10 h-96 w-96 rounded-full bg-[#28745B]/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 bottom-10 -z-10 h-96 w-96 rounded-full bg-[#E7C982]/15 blur-3xl"></div>


            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full space-y-14 lg:space-y-16">
                
                <!-- Header Section (Editorial Asymmetric Split) -->
                <div class="fitur-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out grid gap-6 lg:grid-cols-12 lg:items-end border-b border-white/15 pb-7">
                    <div class="lg:col-span-7 space-y-3">
                        <div class="inline-flex items-center gap-2.5 border-l-2 border-[#E7C982] pl-3">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#E7C982]">
                                04 &bull; Pembelajaran Digital
                            </span>
                        </div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl leading-[1.15]">
                            Fitur untuk Mendukung <span class="text-[#E7C982]">Proses Belajar</span>
                        </h2>
                    </div>
                    <div class="lg:col-span-5">
                        <p class="text-sm sm:text-base leading-relaxed text-emerald-100/85">
                            Seluruh aktivitas pembelajaran dirancang agar lebih terstruktur, terintegrasi, dan mudah dipantau secara real-time.
                        </p>
                    </div>
                </div>

                <!-- Varied Bento Grid Layout (Menghindari 6 Kartu Identik) -->
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-12">
                    @foreach ($learningFeatures as $index => $feature)
                        @php
                            // Konfigurasi variasi ukuran dan gaya visual per indeks
                            $layoutClass = match ($index) {
                                0 => 'lg:col-span-7 bg-white text-[#123F35] border-[#E7C982]/40 shadow-xl', // Featured Light Editorial Card
                                1 => 'lg:col-span-5 bg-[#28745B]/35 text-white border-white/15 backdrop-blur-md', // Deep Emerald Glass
                                2 => 'lg:col-span-4 bg-white/5 text-white border-white/15 backdrop-blur-md', // Subtle Dark Card
                                3 => 'lg:col-span-4 bg-[#F7F5EE] text-[#123F35] border-[#E7C982]/30 shadow-lg', // Warm Cream Contrast Card
                                4 => 'lg:col-span-4 bg-white/5 text-white border-[#E7C982]/30 backdrop-blur-md', // Gold-accented Dark Card
                                default => 'lg:col-span-12 bg-[#0d2e27] text-white border-[#E7C982]/35 shadow-xl', // Full-width Horizontal Showcase Card
                            };

                            $isLight = in_array($index, [0, 3]);
                            $isWide  = $index === 5;
                            $delayClass = match ($index % 3) {
                                0 => 'delay-75',
                                1 => 'delay-150',
                                default => 'delay-200',
                            };
                        @endphp

                        <article class="fitur-reveal opacity-0 translate-y-6 transition-all duration-700 {{ $delayClass }} ease-out group relative overflow-hidden rounded-3xl border p-7 sm:p-8 hover:-translate-y-1.5 hover:shadow-2xl {{ $layoutClass }} {{ $isWide ? 'flex flex-col md:flex-row md:items-center md:justify-between gap-6' : 'flex flex-col justify-between' }}">
                            <!-- Aksen Geometris Halus Sudut -->
                            <div class="pointer-events-none absolute -right-10 -bottom-10 h-32 w-32 rounded-full border transition-transform duration-700 group-hover:scale-125 {{ $isLight ? 'border-[#28745B]/15' : 'border-[#E7C982]/15' }}"></div>
                            @if ($index === 0)
                                <div class="pointer-events-none absolute top-0 left-0 h-1.5 w-full bg-[#E7C982]"></div>
                            @endif

                            <div class="relative z-10 {{ $isWide ? 'flex flex-col sm:flex-row sm:items-center gap-6 flex-1' : 'space-y-5' }}">
                                <!-- Top Bar: Icon Container + Nomor Indeks -->
                                <div class="{{ $isWide ? 'flex items-center gap-4 shrink-0' : 'flex items-center justify-between gap-4' }}">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl transition duration-300 group-hover:scale-110 group-hover:rotate-3 {{ $isLight ? 'bg-[#123F35] text-[#E7C982] shadow-md' : 'bg-white/10 text-[#E7C982] border border-white/15 group-hover:bg-[#E7C982] group-hover:text-[#123F35]' }}">
                                        @if ($feature['icon'] === 'book-open')
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 6.5C9.5 4.5 6.5 4 3 5v14c3.5-1 6.5-.5 9 1.5m0-14C14.5 4.5 17.5 4 21 5v14c-3.5-1-6.5-.5-9 1.5m0-14v14"/></svg>
                                        @elseif ($feature['icon'] === 'clipboard-check')
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5h6V7H9zM8 13l2.5 2.5L16 10"/></svg>
                                        @elseif ($feature['icon'] === 'file-text')
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h5M9 12h6M9 16h6"/></svg>
                                        @elseif ($feature['icon'] === 'chart-no-axes-column')
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 20V10h4v10M10 20V4h4v16M16 20v-7h4v7M2 20h20"/></svg>
                                        @elseif ($feature['icon'] === 'award')
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="m8.5 12-1 9 4.5-2.5 4.5 2.5-1-9"/></svg>
                                        @else
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                                        @endif
                                    </div>

                                    @if (!$isWide)
                                        <span class="text-3xl font-black tracking-tighter transition duration-300 {{ $isLight ? 'text-[#28745B]/20 group-hover:text-[#28745B]/45' : 'text-white/15 group-hover:text-[#E7C982]/40' }}">
                                            0{{ $index + 1 }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Text Content -->
                                <div class="space-y-2 {{ $isWide ? 'max-w-2xl' : '' }}">
                                    <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight transition duration-200 {{ $isLight ? 'text-[#123F35] group-hover:text-[#28745B]' : 'text-white group-hover:text-[#E7C982]' }}">
                                        {{ $feature['title'] }}
                                    </h3>
                                    <p class="text-xs sm:text-sm leading-relaxed {{ $isLight ? 'text-[#123F35]/80' : 'text-emerald-100/80' }}">
                                        {{ $feature['description'] }}
                                    </p>
                                </div>
                            </div>

                            <!-- Bottom / Right Accent Indicator -->
                            @if ($isWide)
                                <div class="relative z-10 shrink-0 self-start md:self-center">
                                    <span class="text-3xl font-black tracking-tighter transition duration-300 text-white/15 group-hover:text-[#E7C982]/40">
                                        0{{ $index + 1 }}
                                    </span>
                                </div>
                            @else
                                <div class="relative z-10 mt-6 h-1 w-10 rounded-full transition-all duration-500 group-hover:w-full {{ $isLight ? 'bg-[#28745B]/25 group-hover:bg-[#28745B]' : 'bg-[#E7C982]/40 group-hover:bg-[#E7C982]' }}"></div>
                            @endif
                        </article>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Fitur LMS -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const fiturElements = document.querySelectorAll('.fitur-reveal');
                if (!fiturElements.length) return;

                const fiturObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            fiturObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                fiturElements.forEach((el) => fiturObserver.observe(el));
            });
        </script>

        <!-- Training Flow / Alur Pelatihan -->
        <section id="alur" class="scroll-mt-24 bg-[#F7F5EE] py-20 sm:py-28 relative overflow-hidden border-b border-[#123F35]/10">
            <!-- Pola Geometris & Radial Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(#123F35 1px, transparent 1px), radial-gradient(#28745B 1px, #F7F5EE 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px;"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 -bottom-24 h-96 w-96 rounded-full bg-[#E7C982]/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full space-y-16">
                
                <!-- Header Section (Editorial Asymmetric Split) -->
                <div class="alur-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out grid gap-6 lg:grid-cols-12 lg:items-end border-b border-[#123F35]/15 pb-7">
                    <div class="lg:col-span-7 space-y-3">
                        <div class="inline-flex items-center gap-2.5 border-l-2 border-[#28745B] pl-3">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                05 &bull; Alur Pelatihan
                            </span>
                        </div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-[#123F35] sm:text-4xl lg:text-5xl leading-[1.15]">
                            Empat Langkah Mengikuti <span class="text-[#28745B]">Pembelajaran</span>
                        </h2>
                    </div>
                </div>

                <!-- Connected Process Timeline -->
                <div class="relative">
                    <!-- Garis Konektor Horizontal (Desktop) -->
                    <div class="hidden lg:flex items-center absolute top-14 left-[12.5%] right-[12.5%] -z-0">
                        <div class="h-0.5 w-full bg-gradient-to-r from-[#28745B]/30 via-[#28745B] to-[#E7C982]"></div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 relative z-10">
                        @foreach ($trainingSteps as $index => $step)
                            @php
                                $isLast = $index === count($trainingSteps) - 1;
                                $delayClass = match ($index) {
                                    0 => 'delay-75',
                                    1 => 'delay-150',
                                    2 => 'delay-200',
                                    default => 'delay-300',
                                };
                            @endphp

                            <article class="alur-reveal opacity-0 translate-y-6 transition-all duration-700 {{ $delayClass }} ease-out group relative flex flex-col justify-between overflow-hidden rounded-3xl bg-white p-7 text-[#123F35] border border-[#123F35]/15 shadow-sm hover:-translate-y-1.5 hover:border-[#28745B] hover:shadow-2xl">
                                <!-- Aksen Lingkaran Sudut Halus -->
                                <div class="pointer-events-none absolute -right-10 -bottom-10 h-28 w-28 rounded-full border border-[#28745B]/15 transition-transform duration-700 group-hover:scale-125"></div>

                                <div class="relative z-10 space-y-5">
                                    <!-- Top Row: Angka Tanpa Container & Indikator Tahap -->
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-4xl font-black tracking-tighter text-[#123F35] transition duration-300 group-hover:text-[#28745B]">
                                            {{ $step['number'] }}
                                        </span>
                                        <span class="text-xs font-extrabold uppercase tracking-[0.15em] text-[#28745B]/60">
                                            Tahap 0{{ $index + 1 }}
                                        </span>
                                    </div>

                                    <!-- Judul & Deskripsi -->
                                    <div class="space-y-2">
                                        <h3 class="text-xl font-extrabold tracking-tight text-[#28745B] transition duration-200">
                                            {{ $step['title'] }}
                                        </h3>
                                        <p class="text-xs sm:text-sm leading-relaxed text-[#123F35]/75">
                                            {{ $step['description'] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Bottom Accent Line & Panah / Centang -->
                                <div class="relative z-10 mt-6 pt-4 border-t border-[#123F35]/10 flex items-center justify-between">
                                    <div class="h-1 w-10 rounded-full bg-[#28745B]/25 transition-all duration-500 group-hover:w-20 group-hover:bg-[#28745B]"></div>
                                    @if (!$isLast)
                                        <span class="text-xs font-extrabold text-[#28745B]/60 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                                    @else
                                        <svg class="h-4 w-4 text-[#28745B]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Callout Note -->
                <div class="alur-reveal opacity-0 translate-y-6 transition-all duration-700 delay-300 flex justify-center">
                    <div class="inline-flex items-center gap-3 rounded-2xl bg-white border border-[#123F35]/15 px-5 py-3 text-xs sm:text-sm text-[#123F35] shadow-sm">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#123F35] text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span class="font-medium">Selesaikan setiap tahapan secara berurutan untuk mendapatkan evaluasi dan sertifikat resmi.</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Alur Pelatihan -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const alurElements = document.querySelectorAll('.alur-reveal');
                if (!alurElements.length) return;

                const alurObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            alurObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                alurElements.forEach((el) => alurObserver.observe(el));
            });
        </script>

        <!-- FAQ Section -->
        <section id="faq" class="scroll-mt-24 bg-white py-20 sm:py-28 relative overflow-hidden border-b border-[#123F35]/10">
            <!-- Pola Geometris & Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#123F35 1px, transparent 1px); background-size: 36px 36px;"></div>
            <div class="pointer-events-none absolute -right-24 top-10 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 bottom-10 h-96 w-96 rounded-full bg-[#E7C982]/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                    
                    <!-- Kolom Kiri: Editorial Header & Callout -->
                    <div class="faq-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                        <div class="space-y-3">
                            <div class="inline-flex items-center gap-2.5 border-l-2 border-[#28745B] pl-3">
                                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#28745B]">
                                    06 &bull; Tanya Jawab
                                </span>
                            </div>

                            <h2 class="text-3xl font-extrabold tracking-tight text-[#123F35] sm:text-4xl lg:text-5xl leading-[1.15]">
                                Pertanyaan yang <span class="text-[#28745B]">Sering Diajukan</span>
                            </h2>

                            <p class="text-sm sm:text-base leading-relaxed text-[#123F35]/80 pt-1">
                                Informasi singkat untuk membantu calon peserta memahami proses pendaftaran, pembelajaran, evaluasi, hingga sertifikasi.
                            </p>
                        </div>

                        <!-- Box Bantuan Kontak (Aksen Cream) -->
                        <div class="group rounded-3xl border border-[#123F35]/15 bg-[#F7F5EE] p-6 shadow-sm transition duration-300 hover:border-[#28745B]/40 hover:shadow-md space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-[#123F35] text-sm sm:text-base">Mengalami Kendala Lain?</span>
                            </div>
                            <p class="text-xs sm:text-sm text-[#123F35]/75 leading-relaxed">
                                Jika kendala Anda belum terjawab, silakan kirimkan pertanyaan atau hubungi tim pengelola melalui kontak resmi lembaga.
                            </p>
                            <div class="pt-1">
                                <a href="#kontak" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#28745B] hover:text-[#123F35] transition">
                                    Hubungi Pengelola <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Clean Accordion List -->
                    <div class="lg:col-span-7 space-y-4">
                        @foreach ($faqs as $index => $faq)
                            @php
                                $delayClass = match ($index % 3) {
                                    0 => 'delay-75',
                                    1 => 'delay-150',
                                    default => 'delay-200',
                                };
                            @endphp
                            <details class="faq-reveal opacity-0 translate-y-6 transition-all duration-500 {{ $delayClass }} ease-out group rounded-3xl border border-[#123F35]/15 bg-[#F7F5EE]/60 p-6 shadow-xs hover:border-[#28745B]/50 hover:bg-white open:bg-white open:border-[#28745B] open:shadow-lg">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-[#123F35] transition duration-200 group-hover:text-[#28745B]">
                                    <div class="flex items-center gap-4">
                                        <span class="text-sm font-black tracking-tight text-[#28745B]/45 transition duration-200 group-open:text-[#28745B]">
                                            0{{ $index + 1 }}
                                        </span>
                                        <span class="text-sm sm:text-base leading-snug">{{ $faq['question'] }}</span>
                                    </div>
                                    <!-- Icon Indicator (+) -> (x) saat dibuka -->
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#123F35] font-bold text-lg border border-[#123F35]/15 transition duration-300 group-open:rotate-45 group-open:bg-[#123F35] group-open:text-[#E7C982] group-open:border-[#123F35]" aria-hidden="true">
                                        +
                                    </span>
                                </summary>
                                <div class="mt-4 pt-4 border-t border-[#123F35]/10 pl-8 sm:pl-9 text-xs sm:text-sm leading-relaxed text-[#123F35]/80">
                                    {{ $faq['answer'] }}
                                </div>
                            </details>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section FAQ -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const faqElements = document.querySelectorAll('.faq-reveal');
                if (!faqElements.length) return;

                const faqObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            faqObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                faqElements.forEach((el) => faqObserver.observe(el));
            });
        </script>


        <!-- Contact Section -->
        <section id="kontak" class="scroll-mt-24 bg-[#F7F5EE] py-20 sm:py-28 relative overflow-hidden">
            <!-- Pola Geometris & Glow Halus -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(#123F35 1px, transparent 1px), radial-gradient(#28745B 1px, #F7F5EE 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px;"></div>
            <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#28745B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-[#E7C982]/15 blur-3xl"></div>
            <div class="pointer-events-none absolute right-0 top-0 h-full w-1 bg-gradient-to-b from-[#E7C982] via-[#28745B]/40 to-transparent"></div>

            @php
                $displayEmail   = 'lppjphtelkomuniversity@gmail.com';
                $displayPhone   = '+62 813-8097-275';
                $waNumber       = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $displayPhone));
                $displayAddress = 'Gedung Bangkit / COE Smart MSME & Halal Ecosystem, Telkom University, Jl. Telekomunikasi No. 1, Terusan Buahbatu, Bandung 40257';
            @endphp

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
                <!-- Main Card Banner -->
                <div class="kontak-reveal opacity-0 translate-y-6 transition-all duration-700 ease-out relative overflow-hidden rounded-3xl bg-[#123F35] p-8 sm:p-12 lg:p-14 text-white shadow-2xl border border-[#E7C982]/30">
                    <!-- Decorative Inner Glow & Gold Accent -->
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#28745B]/55 via-[#123F35] to-[#123F35]"></div>
                    <div class="pointer-events-none absolute left-0 top-0 h-full w-2 bg-[#E7C982]"></div>
                    <div class="pointer-events-none absolute -right-16 -bottom-16 h-80 w-80 rounded-full border border-[#E7C982]/15"></div>

                    <div class="relative z-10 grid gap-10 lg:grid-cols-12 lg:items-center">
                        
                        <!-- Left Side: Editorial Heading & CTA -->
                        <div class="lg:col-span-6 space-y-5">
                            <div class="inline-flex items-center gap-2.5 border-l-2 border-[#E7C982] pl-3">
                                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#E7C982]">
                                    07 &bull; Hubungi Kami
                                </span>
                            </div>
                            
                            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl leading-[1.15]">
                                Butuh Informasi <span class="text-[#E7C982]">Lebih Lanjut?</span>
                            </h2>
                            
                            <p class="max-w-xl text-sm sm:text-base leading-relaxed text-emerald-100/85">
                                Hubungi pengelola <span class="font-bold text-[#E7C982]">{{ $institutionName }}</span> untuk pertanyaan mengenai program pelatihan, prosedur pendaftaran, maupun kendala penggunaan platform pembelajaran.
                            </p>

                            <!-- <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center justify-center gap-2 rounded-xl bg-[#E7C982] px-6 py-3.5 text-sm font-extrabold text-[#123F35] shadow-lg transition duration-300 hover:-translate-y-0.5 hover:bg-[#e0be71]">
                                    Chat via WhatsApp
                                    <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                                </a>
                                <a href="mailto:{{ $displayEmail }}" class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition duration-300 hover:bg-white/15 hover:border-[#E7C982]/50">
                                    Kirim Email
                                </a>
                            </div> -->
                        </div>

                        <!-- Right Side: Contact Details Box -->
                        <div class="lg:col-span-6 space-y-5 rounded-3xl border border-white/15 bg-white/5 p-6 sm:p-8 backdrop-blur-md shadow-lg">
                            <!-- Email -->
                            <div class="flex items-start gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#E7C982] text-[#123F35] shadow-md">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#E7C982]">Email Resmi</p>
                                    <a href="mailto:{{ $displayEmail }}" class="mt-0.5 block font-bold text-sm sm:text-base text-white hover:text-[#E7C982] transition break-all">
                                        {{ $displayEmail }}
                                    </a>
                                </div>
                            </div>

                            <!-- Telepon / WhatsApp -->
                            <div class="flex items-start gap-4 pt-4 border-t border-white/10">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#E7C982] text-[#123F35] shadow-md">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#E7C982]">Telepon / WhatsApp</p>
                                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 inline-block font-bold text-sm sm:text-base text-white hover:text-[#E7C982] transition">
                                        {{ $displayPhone }}
                                    </a>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="flex items-start gap-4 pt-4 border-t border-white/10">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#E7C982] text-[#123F35] shadow-md">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#E7C982]">Kantor / Alamat</p>
                                    <p class="mt-0.5 font-medium text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                                        {{ $displayAddress }}
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Script Animasi Scroll Reveal Khusus Section Kontak -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const kontakElements = document.querySelectorAll('.kontak-reveal');
                if (!kontakElements.length) return;

                const kontakObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0', 'translate-y-6');
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            kontakObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                kontakElements.forEach((el) => kontakObserver.observe(el));
            });
        </script>

    </main>

    <!-- Footer -->
    <footer class="border-t border-stone-200 bg-stone-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div>
                <p class="font-extrabold text-emerald-950">{{ $institutionName }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $institutionFullName }}</p>
            </div>
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-500">
                <a href="#tentang" class="hover:text-emerald-800">Tentang</a>
                <a href="#program" class="hover:text-emerald-800">Program</a>
                <a href="#faq" class="hover:text-emerald-800">FAQ</a>
                <a href="#kontak" class="hover:text-emerald-800">Kontak</a>
            </div>
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} {{ $institutionName }}. Hak cipta dilindungi.</p>
        </div>
    </footer>
</body>
</html>
