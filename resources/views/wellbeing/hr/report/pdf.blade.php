<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kesejahteraan</title>

    <style>
        @page {
            margin: 35px 38px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #34443A;
            line-height: 1.6;
            background: #FFFFFF;
            margin: 0;
            padding: 0;
        }

        /* =========================
           COLOR SYSTEM
        ========================= */

        .primary {
            color: #354D40;
        }

        .muted {
            color: #849087;
        }

        .green {
            color: #587A60;
        }

        .bg-green {
            background-color: #354D40;
        }

        .bg-light {
            background-color: #F4F7F2;
        }

        /* =========================
           HEADER
        ========================= */

        .header-shell {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
            padding: 0;
        }

        .header-shell td {
            background-color: #354D40;
            padding: 24px 26px;
            vertical-align: middle;
            border: none;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-table td {
            vertical-align: middle;
            border: none;
            padding: 0;
            background-color: transparent;
        }

        .brand {
            font-size: 9px;
            font-weight: bold;
            color: #C7D9C5;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .header-title {
            font-size: 21px;
            font-weight: bold;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.4;
        }

        .header-subtitle {
            font-size: 10px;
            color: #D5E0D5;
            margin-top: 6px;
        }

        .header-label {
            font-size: 8px;
            color: #C7D9C5;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: right;
        }

        .header-period {
            font-size: 10px;
            color: #FFFFFF;
            font-weight: bold;
            text-align: right;
            margin-top: 5px;
        }

        .header-status {
            font-size: 8px;
            color: #D5E0D5;
            text-align: right;
            margin-top: 10px;
        }

        /* =========================
           SECTION
        ========================= */

        .section {
            margin-top: 28px;
        }

        .section-header {
            margin-bottom: 13px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #354D40;
            margin: 0;
        }

        .section-description {
            font-size: 9px;
            color: #849087;
            margin-top: 3px;
        }

        .section-line {
            height: 1px;
            background-color: #E4EAE2;
            margin-top: 12px;
        }

        /* =========================
           REPORT INFORMATION
        ========================= */

        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            width: 50%;
            padding: 12px 14px;
            border: 1px solid #E4EAE2;
            vertical-align: top;
        }

        .info-label {
            font-size: 9px;
            color: #849087;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 11px;
            font-weight: bold;
            color: #354D40;
        }

        /* =========================
           SUMMARY
        ========================= */

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .summary-table th {
            background-color: #F1F5EF;
            color: #587A60;
            font-size: 9px;
            font-weight: bold;
            text-align: left;
            padding: 11px 14px;
            border: 1px solid #E4EAE2;
        }

        .summary-table td {
            padding: 12px 14px;
            border: 1px solid #E4EAE2;
            vertical-align: middle;
        }

        .summary-label {
            font-size: 10px;
            color: #647267;
        }

        .summary-value {
            font-size: 11px;
            font-weight: bold;
            color: #354D40;
            text-align: right;
        }

        .score {
            color: #587A60;
            font-weight: bold;
        }

        .score-scale {
            font-size: 9px;
            color: #849087;
            font-weight: normal;
        }

        /* =========================
           REPORT NOTE
        ========================= */

        .note {
            margin-top: 18px;
            padding: 13px 15px;
            background-color: #F4F7F2;
            border-left: 3px solid #78947B;
        }

        .note-title {
            font-size: 9px;
            font-weight: bold;
            color: #354D40;
            margin-bottom: 4px;
        }

        .note-text {
            font-size: 9px;
            color: #738075;
            line-height: 1.6;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid #E4EAE2;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .footer-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .footer-title {
            font-size: 8px;
            font-weight: bold;
            color: #587A60;
            letter-spacing: 0.5px;
        }

        .footer-text {
            font-size: 8px;
            color: #849087;
            margin-top: 3px;
        }

        .footer-right {
            text-align: right;
            font-size: 8px;
            color: #849087;
        }

        /* =========================
           PRINT
        ========================= */

        .keep-together {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    {{-- =========================
         REPORT HEADER
    ========================= --}}

    <table class="header-shell">
        <tr>
            <td>
                <table class="header-table">
                    <tr>
                        <td width="65%">
                            <div class="brand">
                                Kesejahteraan Karyawan
                            </div>

                            <h1 class="header-title">
                                Organisasial<br>
                                Laporan Kesejahteraan
                            </h1>

                            <div class="header-subtitle">
                                Karyawan wellbeing overview and reporting insights
                            </div>
                        </td>

                        <td width="35%">
                            <div class="header-label">
                                Periodee Pelaporan
                            </div>

                            <div class="header-period">
                                {{ ucfirst($report->period) }}
                            </div>

                            <div class="header-status">
                                {{ ucfirst($report->status) }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>


    {{-- =========================
         REPORT INFORMATION
    ========================= --}}

    <div class="section keep-together">

        <div class="section-header">
            <h2 class="section-title">
                Informasi Laporan
            </h2>

            <div class="section-description">
                Detail laporan dan informasi pembuatannya
            </div>

            <div class="section-line"></div>
        </div>

        <table class="info-table">
            <tr>
                <td>
                    <div class="info-label">
                        Jenis Laporan
                    </div>

                    <div class="info-value">
                        {{ ucfirst($report->report_type) }}
                    </div>
                </td>

                <td>
                    <div class="info-label">
                        Periodee Pelaporan
                    </div>

                    <div class="info-value">
                        {{ ucfirst($report->period) }}
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="info-label">
                        Tanggal Mulai
                    </div>

                    <div class="info-value">
                        {{ $report->start_date ? $report->start_date->format('d M Y') : '-' }}
                    </div>
                </td>

                <td>
                    <div class="info-label">
                        Tanggal Selesai
                    </div>

                    <div class="info-value">
                        {{ $report->end_date ? $report->end_date->format('d M Y') : '-' }}
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="info-label">
                        Dibuat Pada
                    </div>

                    <div class="info-value">
                        {{ $report->generated_at ? $report->generated_at->format('d M Y, H:i') : '-' }}
                    </div>
                </td>

                <td>
                    <div class="info-label">
                        Status Laporan
                    </div>

                    <div class="info-value green">
                        {{ ucfirst($report->status) }}
                    </div>
                </td>
            </tr>
        </table>

    </div>


    {{-- =========================
         REPORT SUMMARY
    ========================= --}}

    <div class="section">

        <div class="section-header">
            <h2 class="section-title">
                Ringkasan Laporan
            </h2>

            <div class="section-description">
                Metrik utama berdasarkan data kesejahteraan karyawan secara gabungan
            </div>

            <div class="section-line"></div>
        </div>

        <table class="summary-table">
            <thead>
                <tr>
                    <th width="65%">
                        Metrik
                    </th>

                    <th width="35%" style="text-align: right;">
                        Hasil
                    </th>
                </tr>
            </thead>

            <tbody>

                {{-- CHECKINS --}}
                <tr>
                    <td>
                        <div class="summary-label">
                            Total Pemeriksaan Kondisi
                        </div>
                    </td>

                    <td>
                        <div class="summary-value">
                            {{ number_format($reportData['total_checkins'] ?? 0) }}
                        </div>
                    </td>
                </tr>

                {{-- ASSESSMENTS --}}
                <tr>
                    <td>
                        <div class="summary-label">
                            Total Penilaian
                        </div>
                    </td>

                    <td>
                        <div class="summary-value">
                            {{ number_format($reportData['total_assessments'] ?? 0) }}
                        </div>
                    </td>
                </tr>

                {{-- WELLBEING --}}
                @if ($report->report_type === 'wellbeing')

                    <tr>
                        <td>
                            <div class="summary-label">
                                Average Suasana Hati
                            </div>
                        </td>

                        <td>
                            <div class="summary-value">
                                <span class="score">
                                    {{ isset($reportData['average_mood']) && $reportData['average_mood'] !== null ? number_format($reportData['average_mood'], 2) : '-' }}
                                </span>

                                @if (isset($reportData['average_mood']) && $reportData['average_mood'] !== null)
                                    <span class="score-scale">/ 5</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="summary-label">
                                Rata-rata Stres
                            </div>
                        </td>

                        <td>
                            <div class="summary-value">
                                <span class="score">
                                    {{ isset($reportData['average_stress']) && $reportData['average_stress'] !== null ? number_format($reportData['average_stress'], 2) : '-' }}
                                </span>

                                @if (isset($reportData['average_stress']) && $reportData['average_stress'] !== null)
                                    <span class="score-scale">/ 5</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="summary-label">
                                Rata-rata Energi
                            </div>
                        </td>

                        <td>
                            <div class="summary-value">
                                <span class="score">
                                    {{ isset($reportData['average_energy']) && $reportData['average_energy'] !== null ? number_format($reportData['average_energy'], 2) : '-' }}
                                </span>

                                @if (isset($reportData['average_energy']) && $reportData['average_energy'] !== null)
                                    <span class="score-scale">/ 5</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="summary-label">
                                Rata-rata Kualitas Tidur
                            </div>
                        </td>

                        <td>
                            <div class="summary-value">
                                <span class="score">
                                    {{ isset($reportData['average_sleep']) && $reportData['average_sleep'] !== null ? number_format($reportData['average_sleep'], 2) : '-' }}
                                </span>

                                @if (isset($reportData['average_sleep']) && $reportData['average_sleep'] !== null)
                                    <span class="score-scale">/ 5</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                @endif

            </tbody>
        </table>

    </div>


    {{-- =========================
         REPORT NOTE
    ========================= --}}

    <div class="note keep-together">
        <div class="note-title">
            Ringkasan Laporan
        </div>

        <div class="note-text">
            This report summarizes aggregated employee wellbeing information
            collected during the selected reporting period. The results are
            intended to support organizational monitoring and wellbeing
            initiatives.
        </div>
    </div>


    {{-- =========================
         FOOTER
    ========================= --}}

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td width="65%">
                    <div class="footer-title">
                        LAPORAN RAHASIA
                    </div>

                    <div class="footer-text">
                        Aggregated employee wellbeing information only.
                        Individual assessments and personal notes are excluded.
                    </div>
                </td>

                <td width="35%">
                    <div class="footer-right">
                        Sistem Kesejahteraan Karyawan
                    </div>

                    <div class="footer-right" style="margin-top: 4px;">
                        Generated {{ $report->generated_at ? $report->generated_at->format('d M Y') : '-' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
