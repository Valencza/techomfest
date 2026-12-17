<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Wellbeing Report</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
        }

        .bg-emerald {
            background-color: #587A60;
        }

        .bg-light {
            background-color: #EDF4EE;
        }

        .text-emerald {
            color: #587A60;
        }

        .text-muted {
            color: #64748B;
        }

        .border-light {
            border-color: #E2E8F0;
        }

        .rounded {
            border-radius: 8px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 10px;
            border: 1px solid #E2E8F0;
            text-align: left;
        }

        .table th {
            background-color: #EDF4EE;
            color: #405C46;
        }

        .footer {
            border-top: 1px solid #CBD5E1;
            margin-top: 30px;
            padding-top: 12px;
            text-align: center;
            font-size: 9px;
            color: #64748B;
        }
    </style>
</head>

<body class="bg-white text-gray-800">

    <div class="bg-emerald text-white rounded p-6">
        <h1 class="text-2xl font-bold text-emerald">
            EMPLOYEE WELLBEING
        </h1>

        <p class="text-sm text-muted">
            Organizational Wellbeing Report
        </p>
    </div>

    <div class="mt-8">
        <h2 class="text-lg font-bold text-emerald mb-4">
            Report Information
        </h2>

        <table class="table">
            <tr>
                <th>Report Type</th>
                <td>{{ ucfirst($report->report_type) }}</td>
            </tr>

            <tr>
                <th>Reporting Period</th>
                <td>{{ ucfirst($report->period) }}</td>
            </tr>

            <tr>
                <th>Start Date</th>
                <td>{{ $report->start_date ? $report->start_date->format('d M Y') : '-' }}</td>
            </tr>

            <tr>
                <th>End Date</th>
                <td>{{ $report->end_date ? $report->end_date->format('d M Y') : '-' }}</td>
            </tr>

            <tr>
                <th>Generated At</th>
                <td>{{ $report->generated_at ? $report->generated_at->format('d M Y H:i') : '-' }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>{{ ucfirst($report->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="mt-8">
        <h2 class="text-lg font-bold text-emerald mb-4">
            Report Summary
        </h2>

        <table class="table">
            <tr>
                <th>Total Check-ins</th>
                <td>{{ $reportData['total_checkins'] ?? 0 }}</td>
            </tr>

            <tr>
                <th>Total Assessments</th>
                <td>{{ $reportData['total_assessments'] ?? 0 }}</td>
            </tr>

            @if ($report->report_type === 'wellbeing')
                <tr>
                    <th>Average Mood</th>
                    <td>{{ number_format($reportData['average_mood'] ?? 0, 2) }} / 5</td>
                </tr>

                <tr>
                    <th>Average Stress</th>
                    <td>{{ number_format($reportData['average_stress'] ?? 0, 2) }} / 5</td>
                </tr>

                <tr>
                    <th>Average Energy</th>
                    <td>{{ number_format($reportData['average_energy'] ?? 0, 2) }} / 5</td>
                </tr>

                <tr>
                    <th>Average Sleep Quality</th>
                    <td>{{ number_format($reportData['average_sleep'] ?? 0, 2) }} / 5</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="footer">
        Confidential Organizational Wellbeing Report<br>
        Aggregated employee wellbeing information only.
        Individual assessments and personal notes are excluded.
    </div>

</body>

</html>
