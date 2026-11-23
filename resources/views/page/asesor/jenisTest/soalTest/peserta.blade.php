@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .dp-root { font-family: 'Inter', sans-serif; }

        .dp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .dp-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .dp-subtitle {
            font-size: 13px;
            font-weight: 500;
            color: #9d99c4;
            margin-top: 3px;
        }

        .dp-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
            white-space: nowrap;
        }

        .dp-btn-add:hover { background: #3f36a0; color: #fff; }

        .dp-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .dp-card-header {
            padding: 15px 24px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .dp-card-header-icon {
            width: 32px;
            height: 32px;
            background: #ede9ff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #534ab7;
            flex-shrink: 0;
        }

        .dp-card-header-title {
            font-size: 14px;
            font-weight: 700;
            color: #16143a;
        }

        .dp-notif {
            margin: 12px 22px 0;
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .dp-class-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px 8px;
            border-top: 1px solid #f0edfb;
        }

        .dp-class-header:first-of-type { border-top: none; }

        .dp-class-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ede9ff;
            border-radius: 100px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #534ab7;
        }

        .dp-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dp-table thead tr { border-bottom: 1px solid #f0edfb; }

        .dp-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .dp-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .dp-table tbody tr:last-child { border-bottom: none; }
        .dp-table tbody tr:hover { background: #faf9ff; }

        .dp-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .dp-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .dp-name {
            font-weight: 600;
            font-size: 14px;
            color: #16143a;
        }

        .dp-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        .dp-badge-submitted { background: #dcfce7; color: #15803d; }
        .dp-badge-timeout   { background: #fef2f2; color: #dc2626; }
        .dp-badge-ongoing   { background: #fef9c3; color: #a16207; }
        .dp-badge-belum     { background: #f3f4f6; color: #6b7280; }

        .dp-empty {
            padding: 52px 24px;
            text-align: center;
        }

        .dp-empty-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            background: #ede9ff;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #534ab7;
        }

        .dp-empty-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 5px;
        }

        .dp-empty-sub { font-size: 14px; color: #9d99c4; }
    </style>

    <div class="dp-root">

        <div class="dp-header">
            <div>
                <div class="dp-title">{{ __('Daftar Partisipan') }}</div>
                <div class="dp-subtitle">{{ $jenisTest->nama }} / {{ $material->name }}</div>
            </div>
            <a href="{{ route('asesor.jenisTest.soalTest.peserta.add', [$idJenisTest, $idMaterial]) }}" class="dp-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                {{ __('Tambah Peserta') }}
            </a>
        </div>

        <div class="dp-card">

            @if (session('notif'))
                <div class="dp-notif">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {{ session('notif') }}
                </div>
            @endif

            @if ($dataPesertas->isNotEmpty())

                @foreach ($dataPesertas as $level => $pesertasPerLevel)

                    <div class="dp-class-header">
                        <span class="dp-class-pill">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            </svg>
                            {{ __('kelas') }} {{ $level }}
                        </span>
                        <span style="font-size:12px; color:#c4bef0; font-weight:500;">
                            {{ count($pesertasPerLevel) }} {{ __('siswa') }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="dp-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>{{ __('nama') }}</th>
                                    <th width="20%">{{ __('status') }}</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($pesertasPerLevel as $item)
                                    <tr>
                                        <td><span class="dp-no">{{ $no }}</span></td>
                                        <td><span class="dp-name">{{ $item->nama }}</span></td>
                                        <td>
                                            @if ($item->status_sesi === 'submitted')
                                                <span class="dp-badge dp-badge-submitted">
                                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    {{ __('Submitted') }}
                                                </span>
                                            @elseif ($item->status_sesi === 'timeout')
                                                <span class="dp-badge dp-badge-timeout">
                                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                    {{ __('Timeout') }}
                                                </span>
                                            @elseif ($item->status_sesi === 'ongoing')
                                                <span class="dp-badge dp-badge-ongoing">
                                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                    {{ __('Ongoing') }}
                                                </span>
                                            @else
                                                <span class="dp-badge dp-badge-belum">
                                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/></svg>
                                                    {{ __('belum dikerjakan') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{-- Tombol aksi tambahan bisa ditambahkan di sini --}}
                                        </td>
                                    </tr>
                                    @php $no++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endforeach

            @else
                <div class="dp-empty">
                    <div class="dp-empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="dp-empty-title">{{ __('Belum ada peserta terdaftar.') }}</div>
                    <div class="dp-empty-sub">{{ __('Tambahkan peserta untuk mulai.') }}</div>
                </div>
            @endif

        </div>
    </div>
@endsection