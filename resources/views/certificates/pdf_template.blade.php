<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat Kelulusan - {{ $studentName }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }

        /* ================= HALAMAN 1: SERTIFIKAT UTAMA ================= */
        .page-front {
            position: relative;
            width: 297mm;
            height: 209.5mm; /* Kurang 0.5mm agar DomPDF tidak overflow ke halaman baru */
            overflow: hidden;
        }

        /* Background untuk Halaman 1 & Halaman 2 */
        .bg-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: -1;
        }
        .bg-container img {
            width: 100%;
            height: 100%;
            object-fit: fill;
        }

        /* Area Konten Utama di Tengah Bingkai */
        .content {
            position: absolute;
            top: 175px;
            left: 95px;
            right: 95px;
            text-align: center;
        }
        .main-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 3.5px;
            color: #475569;
            text-transform: uppercase;
            margin: 0 0 6px 0;
        }
        .certificate-number {
            font-family: 'Courier', monospace;
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
            margin: 0 0 36px 0;
        }
        .label-text {
            font-size: 13px;
            color: #475569;
            margin: 0 0 10px 0;
        }
        .student-name {
            font-family: 'Times New Roman', Times, serif;
            font-size: 36px;
            font-weight: bold;
            color: #0f172a;
            display: inline-block;
            border-bottom: 1.5px solid #cbd5e1;
            padding: 0 42px 8px 42px;
            margin: 0 0 22px 0;
        }
        .course-title {
            font-size: 20px;
            font-weight: bold;
            color: #123F35;
            margin: 6px 0 0 0;
            line-height: 1.35;
        }

        /* Area Footer Kiri & Kanan */
        .footer-left {
            position: absolute;
            bottom: 50px;
            left: 110px;
            text-align: left;
            font-size: 11px;
            line-height: 1.5;
        }
        .footer-right {
            position: absolute;
            bottom: 50px;
            right: 110px;
            text-align: right;
            font-size: 11px;
            line-height: 1.35;
        }
        .instansi {
            font-weight: bold;
            color: #123F35;
            font-size: 12px;
        }
        .issued-date {
            color: #64748b;
            margin-top: 2px;
        }
        .verification-label {
            color: #64748b;
            font-size: 10px;
        }
        .verification-box {
            display: inline-block;
            font-family: 'Courier', monospace;
            font-weight: bold;
            color: #123F35;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 11px;
            margin-top: 2px;
        }
        .verify-url {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 3px;
        }

        /* ================= HALAMAN 2: TRANSKRIP UNIT KOMPETENSI ================= */
        .page-back {
            page-break-before: always;
            position: relative;
            width: 297mm;
            height: 209.5mm; /* Menyamakan ukuran A4 landscape agar background pas */
            overflow: hidden;
        }
        .back-content {
            position: relative;
            padding: 50px 70px 80px 70px;
            z-index: 1;
        }
        .back-header {
            border-bottom: 2px solid #123F35;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .back-title {
            font-size: 18px;
            font-weight: bold;
            color: #123F35;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0;
        }
        .back-subtitle {
            font-size: 11px;
            color: #64748b;
            margin: 4px 0 0 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 18px;
            font-size: 11px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .meta-label {
            width: 140px;
            color: #64748b;
        }
        .meta-value {
            font-weight: bold;
            color: #0f172a;
        }
        .comp-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* Wajib di DomPDF agar kolom tidak melebar keluar halaman */
            font-size: 11px;
            margin-top: 8px;
            background-color: rgba(255, 255, 255, 0.92);
        }
        .comp-table th {
            background-color: #123F35;
            color: #ffffff;
            padding: 10px 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #123F35;
        }
        .comp-table td {
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            word-wrap: break-word;
        }
        .comp-table tr:nth-child(even) td {
            background-color: rgba(248, 250, 252, 0.92);
        }
        .text-center {
            text-align: center !important;
        }
        .text-right {
            text-align: right !important;
        }
        .summary-row td {
            background-color: rgba(241, 245, 249, 0.96) !important;
            font-weight: bold;
            color: #123F35;
            font-size: 12px;
        }
        .status-badge {
            font-weight: bold;
            color: #15803d;
        }
        .back-footer {
            position: absolute;
            bottom: 35px;
            left: 70px;
            right: 70px;
            font-size: 10px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <!-- HALAMAN 1: SERTIFIKAT UTAMA -->
    <div class="page-front">
        @if(!empty($bgPath))
            <div class="bg-container">
                <img src="file://{{ $bgPath }}" alt="Template Background">
            </div>
        @endif

        <div class="content">
            <div class="main-title">SERTIFIKAT KELULUSAN</div>
            <div class="certificate-number">No: {{ $certificateNumber }}</div>
            
            <p class="label-text">Diberikan kepada:</p>
            <div class="student-name">{{ $studentName }}</div>
            
            <p class="label-text">Atas keberhasilannya menyelesaikan seluruh modul pembelajaran pada kursus:</p>
            <div class="course-title">{{ $courseTitle }}</div>
        </div>

        <div class="footer-left">
            <div class="instansi">LPP-JPH Universitas Telkom</div>
            <div class="issued-date">Diterbitkan: {{ $issuedDate }}</div>
        </div>

        <div class="footer-right">
            <div class="verification-label">Kode Verifikasi:</div>
            <div class="verification-box">{{ $verificationCode }}</div>
            <div class="verify-url">Verifikasi: {{ url('/verify-certificate/' . $verificationCode) }}</div>
        </div>
    </div>

    <!-- HALAMAN 2: DAFTAR UNIT KOMPETENSI (DARI SNAPSHOT) -->
    @if(!empty($competencySnapshot) && count($competencySnapshot) > 0)
        <div class="page-back">
            @if(!empty($competencyBgPath))
                <div class="bg-container">
                    <img src="file://{{ $competencyBgPath }}" alt="Template Background Kompetensi">
                </div>
            @endif

            <div class="back-content">
                <div class="back-header">
                    <h2 class="back-title">Daftar Unit Kompetensi</h2>
                    <p class="back-subtitle">Lampiran Resmi Sertifikat Kelulusan &bull; LPP-JPH Universitas Telkom</p>
                </div>

                <table class="meta-table">
                    <tr>
                        <td class="meta-label">Nama Peserta</td>
                        <td class="meta-value">: {{ $studentName }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Nomor Sertifikat</td>
                        <td class="meta-value">: {{ $certificateNumber }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Program Pelatihan</td>
                        <td class="meta-value">: {{ $courseTitle }}</td>
                    </tr>
                </table>

                <table class="comp-table">
                    <thead>
                        <tr>
                            <th style="width: 7%;" class="text-center">No</th>
                            <th style="width: 58%;">Unit / Modul Kompetensi</th>
                            <th style="width: 17%;" class="text-center">Nilai Rata-rata</th>
                            <th style="width: 18%;" class="text-center">Status Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($competencySnapshot as $index => $unit)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    @if(!empty($unit['meeting_number']))
                                        <strong>Pertemuan {{ $unit['meeting_number'] }}:</strong>
                                    @endif
                                    {{ $unit['unit_title'] ?? '-' }}
                                </td>
                                <td class="text-center">{{ number_format((float) ($unit['average_score'] ?? 0), 2) }}</td>
                                <td class="text-center">
                                    <span class="status-badge">{{ $unit['status'] ?? 'Kompeten' }}</span>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="summary-row">
                            <td colspan="2" class="text-right">Nilai Akhir Kumulatif</td>
                            <td class="text-center">{{ number_format((float) ($finalScore ?? 0), 2) }}</td>
                            <td class="text-center">LULUS</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="back-footer">
                Dokumen lampiran ini dicetak dari arsip nilai permanen sistem LMS LPP-JPH Universitas Telkom. Kode Verifikasi: <strong>{{ $verificationCode }}</strong> &bull; Diterbitkan: {{ $issuedDate }}.
            </div>
        </div>
    @endif
</body>
</html>
