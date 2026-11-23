@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            margin-bottom: 24px;
        }

        .sl-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px 22px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .sl-filter-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
            justify-content: flex-end;
        }

        .sl-filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sl-filter-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #9d99c4;
            margin: 0;
        }

        .sl-select {
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            background-color: #fff;
            padding: 8px 32px 8px 12px;
            font-size: 14px;
            font-weight: 500;
            color: #16143a;
            font-family: 'Inter', sans-serif;
            outline: none;
            cursor: pointer;
            min-width: 160px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23a8a4cc' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            transition: border-color .18s;
            height: 39px;
        }

        .sl-select:focus {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .sl-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
            height: 39px;
        }

        .sl-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .sl-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 0 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 180px;
            height: 100%;
        }

        .sl-search input::placeholder {
            color: #c0bce0;
        }

        .sl-search button {
            border: none;
            background: transparent;
            height: 100%;
            padding: 0 14px;
            cursor: pointer;
            color: #a8a4cc;
            display: flex;
            align-items: center;
            border-left: 1px solid #e2dff5;
            transition: all .15s;
        }

        .sl-search button:hover {
            background: #f0edfb;
            color: #534ab7;
        }

        .sl-alert {
            margin: 16px 22px 0;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sl-notif-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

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

        .sl-table tbody tr:last-child {
            border-bottom: none;
        }

        .sl-table tbody tr:hover {
            background: #faf9ff;
        }

        .sl-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .sl-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .sl-student-name {
            font-weight: 600;
            color: #16143a;
        }

        .sl-badge-score {
            display: inline-flex;
            align-items: center;
            background: #f4f3ff;
            color: #534ab7;
            border: 1px solid #e0dbfa;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 14px;
            font-weight: 700;
        }

        /* Status Badge */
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

        .sl-status-submitted {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .sl-status-timeout {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
        }

        .sl-status-ongoing {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fef3c7;
        }

        .sl-status-secondary {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        .sl-meta-text {
            font-size: 13px;
            color: #6b68a8;
            white-space: nowrap;
        }

        /* Action Buttons */
        .sl-action-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .sl-btn-action {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 13px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: all .15s;
            border: 1px solid transparent;
            background: transparent;
        }

        .sl-btn-detail {
            color: #0284c7;
            background: #f0f9ff;
            border-color: #e0f2fe;
        }

        .sl-btn-detail:hover {
            background: #0284c7;
            color: #fff;
        }

        .sl-btn-reset {
            color: #dc2626;
            background: #fef2f2;
            border-color: #fee2e2;
        }

        .sl-btn-reset:hover {
            background: #dc2626;
            color: #fff;
        }

        .sl-empty {
            padding: 56px 24px;
            text-align: center;
        }

        .sl-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 22px;
            border-top: 1px solid #f0edfb;
            background: #fff;
        }

        .sl-footer-info {
            font-size: 14px;
            color: #6b68a8;
            font-weight: 500;
        }
    </style>

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">{{ __('list result test') }}</div>
        </div>

        <div class="sl-card">

            {{-- TOOLBAR FILTER --}}
            <div class="sl-toolbar">
                <form action="" method="get" id="filterSearchForm" style="width: 100%; margin: 0;">
                    <div class="sl-filter-group">

                        {{-- Filter: Tipe Tes --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">{{ __('Tipe Tes') }}</label>
                            <select name="id_jenis_test" class="sl-select"
                                onchange="document.getElementById('filterSearchForm').submit()">
                                <option value="">{{ __('Pilih Tipe Tes') }}</option>
                                @foreach ($jenisTests as $jenis)
                                    <option value="{{ $jenis->id }}" {{ $idJenisTest == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter: Nama Experiment --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">{{ __('material') }}</label>
                            <select name="id_ujian" class="sl-select"
                                onchange="document.getElementById('filterSearchForm').submit()">
                                <option value="">{{ __('Choose Material') }}</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}"
                                        {{ $idMaterial == $material->id ? 'selected' : '' }}>
                                        {{ $material->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Searchbar --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">{{ __('pencarian') }}</label>
                            <div class="sl-search">
                                <input type="search" name="q" placeholder="{{ __('Keyword...') }}"
                                    value="{{ request('q') }}">
                                <button type="submit">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            {{-- Custom Notification --}}
            @if (!empty(session('notif')))
                <div class="sl-alert sl-notif-success">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {!! session('notif') !!}
                </div>
            @endif

            {{-- Tabel Hasil --}}
            <div class="table-responsive">
                <table class="sl-table">
                    <thead>
                        <tr>
                            <th width="4%">No.</th>
                            <th>{{ __('nama') }}</th>
                            <th>{{ __('material') }}</th>
                            <th width="12%">{{ __('Tipe Tes') }}</th>
                            <th width="10%">{{ __('nilai') }}</th>
                            <th width="10%">Status</th>
                            <th width="12%">{{ __('time') }}</th>
                            <th width="13%">{{ __('date') }}</th>
                            <th width="16%" class="text-center">{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sesiTests as $index => $item)
                            @php
                                $durasi = null;
                                if ($item->waktu_mulai && $item->waktu_selesai) {
                                    $mulai = \Carbon\Carbon::parse($item->waktu_mulai);
                                    $selesai = \Carbon\Carbon::parse($item->waktu_selesai);
                                    $detik = $selesai->diffInSeconds($mulai);
                                    $durasi = gmdate('H:i:s', $detik);
                                }
                                $totalScore = $item->jawabanPesertas ? $item->jawabanPesertas->sum('nilai_didapat') : 0;
                            @endphp
                            <tr>
                                <td><span class="sl-no">{{ $sesiTests->firstItem() + $index }}</span></td>
                                <td><span class="sl-student-name">{{ $item->user->nama ?? '-' }}</span></td>
                                <td><span class="sl-meta-text"
                                        style="color: #16143a; font-weight: 500;">{{ $item->material->name ?? '-' }}</span>
                                </td>
                                <td><span class="sl-meta-text">{{ $item->jenisTest->nama ?? '-' }}</span></td>
                                <td><span class="sl-badge-score">{{ number_format($totalScore, 2) }}</span></td>
                                <td>
                                    @if ($item->status === 'submitted')
                                        <span class="sl-badge-status sl-status-submitted">Submitted</span>
                                    @elseif ($item->status === 'timeout')
                                        <span class="sl-badge-status sl-status-timeout">Timeout</span>
                                    @elseif ($item->status === 'ongoing')
                                        <span class="sl-badge-status sl-status-ongoing">Ongoing</span>
                                    @else
                                        <span
                                            class="sl-badge-status sl-status-secondary">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                                <td><span class="sl-meta-text">{{ $durasi ?? '-' }}</span></td>
                                <td>
                                    <span class="sl-meta-text">
                                        {{ $item->waktu_selesai ? \Carbon\Carbon::parse($item->waktu_selesai)->format('d-m-Y') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="sl-action-container">
                                        @if (in_array($item->status, ['submitted', 'timeout']))
                                            <a href="{{ route('asesor.result.resultTest.detail', $item->id) }}"
                                                class="sl-btn-action sl-btn-detail">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                                Detail
                                            </a>
                                        @endif

                                        <button type="button" class="sl-btn-action sl-btn-reset"
                                            onclick="konfirmasiReset(
                                                '{{ route('asesor.result.resultTest.reset', $item->id) }}',
                                                '{{ addslashes($item->user->nama ?? '-') }}',
                                                '{{ addslashes($item->material->name ?? '-') }}'
                                            )">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path>
                                            </svg>
                                            Reset
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="sl-empty">
                                        <div
                                            style="width: 44px; height: 44px; margin: 0 auto 12px; background: #ede9ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #534ab7;">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path
                                                    d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                                            </svg>
                                        </div>
                                        <div
                                            style="font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 4px;">
                                            {{ __('Tidak ada data hasil tes.') }}</div>
                                        <div style="font-size: 13px; color: #9d99c4;">Silakan ubah kata kunci atau filter
                                            pencarian Anda.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="sl-footer">
                <div class="sl-footer-info">
                    @if ($sesiTests->total() > 0)
                        Showing {{ $sesiTests->firstItem() }} to {{ $sesiTests->lastItem() }} of
                        {{ $sesiTests->total() }} results
                    @else
                        No data found
                    @endif
                </div>
                <div>
                    @if (method_exists($sesiTests, 'links'))
                        {{ $sesiTests->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function konfirmasiReset(url, namaPeserta, namaUjian) {
            Swal.fire({
                title: '{{ __('Reset Sesi?') }}',
                html: `{{ __('Sesi') }} <strong>${namaPeserta}</strong> {{ __('untuk experiment') }} <strong>${namaUjian}</strong> {{ __('akan dihapus permanen.') }}<br><br>{{ __('Peserta dapat mengerjakan test dari awal kembali.') }}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: '{{ __('Ya, Reset') }}',
                cancelButtonText: '{{ __('cancel') }}',
                reverseButtons: true,
                customClass: {
                    popup: 'sl-root'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';

                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
