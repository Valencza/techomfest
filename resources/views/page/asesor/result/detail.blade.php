@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .sl-root {
            font-family: 'Inter', sans-serif;
        }

        .sl-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .sl-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .sl-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            margin-bottom: 24px;
            padding: 24px;
        }

        /* Profile & Session Grid */
        .sl-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            background: #faf9ff;
            border: 1px solid #f0edfb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .sl-meta-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sl-meta-item {
            display: flex;
            align-items: flex-start;
            font-size: 14px;
        }

        .sl-meta-label {
            width: 150px;
            font-weight: 600;
            color: #6b68a8;
            flex-shrink: 0;
        }

        .sl-meta-value {
            color: #16143a;
            font-weight: 500;
        }

        /* Summary Dashboard Cards */
        .sl-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .sl-stat-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: transform .15s, box-shadow .15s;
        }

        .sl-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(83, 74, 183, .05);
        }

        .sl-stat-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #9d99c4;
            margin-bottom: 6px;
        }

        .sl-stat-value {
            font-size: 24px;
            font-weight: 800;
        }

        /* Border highlights for specific metrics */
        .sl-stat-total { border-top: 4px solid #534ab7; .sl-stat-value { color: #534ab7; } }
        .sl-stat-success { border-top: 4px solid #16a34a; .sl-stat-value { color: #16a34a; } }
        .sl-stat-danger { border-top: 4px solid #dc2626; .sl-stat-value { color: #dc2626; } }
        .sl-stat-info { border-top: 4px solid #0284c7; .sl-stat-value { color: #0284c7; } }

        /* Status Pills */
        .sl-badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 100px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .sl-status-submitted { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .sl-status-ongoing { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
        .sl-status-blank { background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; }

        /* Elegant Row States */
        .sl-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sl-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .sl-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .sl-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .sl-table tbody tr.row-correct { background-color: #fff; }
        .sl-table tbody tr.row-incorrect { background-color: #fff8f8; }
        .sl-table tbody tr.row-empty { background-color: #fcfbfe; }

        .sl-table tbody tr:hover {
            background: #f5f3ff !important;
        }

        .sl-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .sl-table tfoot tr {
            background: #faf9ff;
            border-top: 2px solid #e2dff5;
        }

        .sl-table tfoot td {
            padding: 14px 18px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        /* Back Button Navigation */
        .sl-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #534ab7;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            cursor: pointer;
        }

        .sl-btn-back:hover {
            background: #f4f3ff;
            border-color: #534ab7;
        }

        .sl-empty {
            padding: 40px 24px;
            text-align: center;
            color: #9d99c4;
        }
    </style>

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">{{ __('Detail Jawaban Peserta') }}</div>
            <div>
                @if (Auth::user()->level === '1')
                    <a href="{{ route('admin.result.resultTest') }}" class="sl-btn-back">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        {{ __('back') }}
                    </a>
                @else
                    <a href="{{ route('asesor.result.resultTest') }}" class="sl-btn-back">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        {{ __('back') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="sl-card">

            {{-- INFO METADATA GRID --}}
            <div class="sl-meta-grid">
                <div class="sl-meta-list">
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('nama') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->user->nama ?? '-' }}</div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Email') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->user->email ?? '-' }}</div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Tipe Tes') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->jenisTest->nama ?? '-' }}</div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('material') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->material->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="sl-meta-list">
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Status') }}</div>
                        <div class="sl-meta-value">: 
                            <span class="sl-badge-status {{ $sesi->status === 'submitted' ? 'sl-status-submitted' : 'sl-status-ongoing' }}">
                                {{ ucfirst($sesi->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Waktu Mulai') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->waktu_mulai ? \Carbon\Carbon::parse($sesi->waktu_mulai)->format('d-m-Y H:i:s') : '-' }}</div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Waktu Selesai') }}</div>
                        <div class="sl-meta-value">: {{ $sesi->waktu_selesai ? \Carbon\Carbon::parse($sesi->waktu_selesai)->format('d-m-Y H:i:s') : '-' }}</div>
                    </div>
                    <div class="sl-meta-item">
                        <div class="sl-meta-label">{{ __('Durasi') }}</div>
                        <div class="sl-meta-value">: 
                            @if ($sesi->waktu_mulai && $sesi->waktu_selesai)
                                @php
                                    $detik = \Carbon\Carbon::parse($sesi->waktu_mulai)->diffInSeconds(\Carbon\Carbon::parse($sesi->waktu_selesai));
                                @endphp
                                {{ gmdate('H:i:s', $detik) }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- SUMMARY DASHBOARD CARDS --}}
            <div class="sl-summary-grid">
                <div class="sl-stat-card sl-stat-total">
                    <div class="sl-stat-label">{{ __('Total Soal') }}</div>
                    <div class="sl-stat-value">{{ $jawabans->count() }}</div>
                </div>
                <div class="sl-stat-card sl-stat-success">
                    <div class="sl-stat-label">{{ __('Jawaban Benar') }}</div>
                    <div class="sl-stat-value">
                        {{ $jawabans->filter(fn($j) => $j['nilai_didapat'] !== null && $j['nilai_didapat'] > 0)->count() }}
                    </div>
                </div>
                <div class="sl-stat-card sl-stat-danger">
                    <div class="sl-stat-label">{{ __('Jawaban Salah') }}</div>
                    <div class="sl-stat-value">
                        {{ $jawabans->filter(fn($j) => $j['nilai_didapat'] !== null && $j['nilai_didapat'] <= 0)->count() }}
                    </div>
                </div>
                <div class="sl-stat-card sl-stat-info">
                    <div class="sl-stat-label">{{ __('Total Score') }}</div>
                    <div class="sl-stat-value">{{ number_format($jawabans->sum('nilai_didapat'), 2) }}</div>
                </div>
            </div>

            {{-- TABEL DETAILED JAWABAN PESERTA --}}
            <div class="table-responsive">
                <table class="sl-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No.</th>
                            <th width="30%">{{ __('Soal') }}</th>
                            <th width="25%">{{ __('Jawaban Peserta') }}</th>
                            <th width="20%">{{ __('Kunci Jawaban') }}</th>
                            <th width="6%" class="text-center">{{ __('Poin') }}</th>
                            <th width="6%" class="text-center">{{ __('Score') }}</th>
                            <th width="8%" class="text-center">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jawabans as $jawaban)
                            @php
                                $isBenar = $jawaban['nilai_didapat'] !== null && $jawaban['nilai_didapat'] > 0;
                                $isTidakDijawab = $jawaban['nilai_didapat'] === null;
                                
                                $rowClass = $isBenar ? 'row-correct' : ($isTidakDijawab ? 'row-empty' : 'row-incorrect');
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="text-center" style="font-weight: 600; color: #ccc8e8;">{{ $jawaban['urutan'] }}</td>
                                <td style="font-weight: 500; color: #16143a;">{{ $jawaban['pertanyaan'] }}</td>
                                <td>
                                    @if ($isTidakDijawab)
                                        <span style="color: #9d99c4; font-style: italic;">{{ __('Tidak dijawab') }}</span>
                                    @else
                                        <span style="font-weight: 600; color: #16143a;">{{ $jawaban['jawaban_peserta'] }}</span>
                                    @endif
                                </td>
                                <td><span style="color: #6b68a8; font-weight: 500;">{{ $jawaban['kunci_jawaban'] ?? '-' }}</span></td>
                                <td class="text-center" style="color: #6b68a8; font-weight: 600;">{{ $jawaban['bobot'] }}</td>
                                <td class="text-center" style="font-weight: 700; color: #16143a;">{{ number_format($jawaban['nilai_didapat'] ?? 0, 2) }}</td>
                                <td class="text-center">
                                    @if ($isTidakDijawab)
                                        <span class="sl-badge-status sl-status-blank" style="padding: 2px 10px; font-size: 11px;">{{ __('Kosong') }}</span>
                                    @elseif ($isBenar)
                                        <span class="sl-badge-status sl-status-submitted" style="padding: 2px 10px; font-size: 11px;">{{ __('benar') }}</span>
                                    @else
                                        <span class="sl-badge-status sl-status-timeout" style="padding: 2px 10px; font-size: 11px;">{{ __('salah') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="sl-empty">
                                        {{ __('Tidak ada data jawaban.') }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end" style="font-weight: 700; color: #6b68a8;">{{ __('Total Score') }}</td>
                            <td class="text-center" style="font-size: 16px; font-weight: 800; color: #534ab7;">
                                {{ number_format($jawabans->sum('nilai_didapat'), 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
@endsection