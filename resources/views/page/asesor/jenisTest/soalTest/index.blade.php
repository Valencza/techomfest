@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .lf-root {
            font-family: 'Inter', sans-serif;
        }

        .lf-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .lf-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .lf-btn-add {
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

        .lf-btn-add:hover {
            background: #3f36a0;
            color: #fff;
        }

        .lf-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .lf-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 22px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .lf-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ede9ff;
            border-radius: 100px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #534ab7;
        }

        .lf-count-badge strong {
            font-size: 14px;
            font-weight: 800;
        }

        .lf-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
        }

        .lf-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .lf-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 9px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 220px;
        }

        .lf-search input::placeholder {
            color: #c0bce0;
        }

        .lf-search button {
            border: none;
            background: transparent;
            padding: 9px 12px;
            cursor: pointer;
            color: #a8a4cc;
            display: flex;
            align-items: center;
            border-left: 1px solid #e2dff5;
            transition: all .15s;
        }

        .lf-search button:hover {
            background: #f0edfb;
            color: #534ab7;
        }

        .lf-notif {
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

        .lf-error {
            margin: 12px 22px 0;
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
        }

        .lf-table {
            width: 100%;
            border-collapse: collapse;
        }

        .lf-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .lf-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .lf-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .lf-table tbody tr:last-child {
            border-bottom: none;
        }

        .lf-table tbody tr:hover {
            background: #faf9ff;
        }

        .lf-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .lf-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .lf-type-tag {
            display: inline-flex;
            align-items: center;
            background: #ede9ff;
            color: #534ab7;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .lf-material-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f0f9ff;
            color: #0369a1;
            border: 1px solid #bae6fd;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .lf-duration {
            font-size: 13px;
            font-weight: 600;
            color: #534ab7;
        }

        .lf-soal-ready {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .lf-soal-warn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fcd34d;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .lf-status-ready {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f0fdf4;
            color: #15803d;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .lf-status-incomplete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #fffbeb;
            color: #b45309;
            border-radius: 7px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .lf-actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .lf-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
            cursor: pointer;
            border: 1.5px solid transparent;
            background: none;
            font-family: 'Inter', sans-serif;
        }

        .lf-btn-participant {
            border-color: #7dd3fc;
            color: #0369a1;
            background: #f0f9ff;
        }

        .lf-btn-participant:hover {
            background: #0369a1;
            color: #fff;
            border-color: #0369a1;
        }

        .lf-btn-edit {
            border-color: #22c55e;
            color: #16a34a;
            background: #f0fdf4;
        }

        .lf-btn-edit:hover {
            background: #16a34a;
            color: #fff;
            border-color: #16a34a;
        }

        .lf-btn-del {
            border-color: #fca5a5;
            color: #dc2626;
            background: #fef2f2;
        }

        .lf-btn-del:hover {
            background: #dc2626;
            color: #fff;
            border-color: #dc2626;
        }

        .lf-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 22px;
            border-top: 1px solid #f0edfb;
            background: #faf9ff;
            flex-wrap: wrap;
            gap: 8px;
        }

        .lf-footer-info {
            font-size: 13px;
            color: #9d99c4;
        }

        .lf-footer .pagination {
            margin: 0;
            gap: 4px;
            display: flex;
            flex-wrap: wrap;
        }

        .lf-footer .page-link {
            border-radius: 7px !important;
            border: 1.5px solid #e2dff5 !important;
            color: #9d99c4 !important;
            font-size: 13px;
            font-weight: 500;
            padding: 5px 12px;
            background: #fff !important;
        }

        .lf-footer .page-link:hover {
            border-color: #534ab7 !important;
            color: #534ab7 !important;
            background: #f0edfb !important;
        }

        .lf-footer .page-item.active .page-link {
            background: #534ab7 !important;
            border-color: #534ab7 !important;
            color: #fff !important;
        }

        .lf-footer .page-item.disabled .page-link {
            opacity: .4;
        }

        .lf-empty {
            padding: 52px 24px;
            text-align: center;
        }

        .lf-empty-icon {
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

        .lf-empty-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 5px;
        }

        .lf-empty-sub {
            font-size: 14px;
            color: #9d99c4;
        }
    </style>

    <div class="lf-root">

        <div class="lf-header">
            <div class="lf-title">{{ __('Daftar Formulir Tes') }}</div>
            <a href="{{ route('asesor.jenisTest.soalTest.addStep1') }}" class="lf-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                    stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                {{ __('Tambah Formulir Tes') }}
            </a>
        </div>

        <div class="lf-card">

            <div class="lf-toolbar">
                <div class="lf-count-badge">
                    <strong>{{ $datas->total() }}</strong>&nbsp;{{ __('Daftar Formulir Tes') }}
                </div>
                <form action="{{ route('asesor.jenisTest.soalTest.index') }}" method="GET" style="display:flex">
                    <div class="lf-search">
                        <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                        <button type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            @if (!empty(session('notif')))
                <div class="lf-notif">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {!! session('notif') !!}
                </div>
            @endif
            @if (!empty(session('error')))
                <div class="lf-error">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    {!! session('error') !!}
                </div>
            @endif

            <div class="table-responsive">
                <table class="lf-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">{{ __('Tipe Tes') }}</th>
                            <th width="20%">{{ __('material') }}</th>
                            <th width="10%">{{ __('Durasi') }}</th>
                            <th width="12%">{{ __('Jumlah Soal') }}</th>
                            <th width="13%">{{ __('status') }}</th>
                            <th width="25%" style="text-align:right">{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($datas as $i => $pivot)
                            <tr>
                                <td><span class="lf-no">{{ $datas->firstItem() + $i }}</span></td>
                                <td>
                                    <span class="lf-type-tag">{{ $pivot->jenisTest->nama ?? '-' }}</span>
                                </td>
                                <td>
                                    <span class="lf-material-tag">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                        </svg>
                                        {{ $pivot->material->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="lf-duration">{{ $pivot->durasi_menit }} {{ __('menit') }}</span>
                                </td>
                                <td>
                                    @if ($pivot->jumlah_soal >= 15)
                                        <span class="lf-soal-ready">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                            {{ $pivot->jumlah_soal }} / 15
                                        </span>
                                    @else
                                        <span class="lf-soal-warn">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                                <line x1="12" y1="8" x2="12" y2="12" />
                                                <line x1="12" y1="16" x2="12.01" y2="16" />
                                            </svg>
                                            {{ $pivot->jumlah_soal }} / 15
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($pivot->jumlah_soal >= 15)
                                        <span class="lf-status-ready">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="#15803d">
                                                <circle cx="4" cy="4" r="4" />
                                            </svg>
                                            {{ __('siap') }}
                                        </span>
                                    @else
                                        <span class="lf-status-incomplete">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="#b45309">
                                                <circle cx="4" cy="4" r="4" />
                                            </svg>
                                            {{ __('belum lengkap') }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="lf-actions" style="justify-content:flex-end">

                                        <a href="{{ route('asesor.jenisTest.soalTest.peserta', [$pivot->id_jenis_test, $pivot->id_material]) }}"
                                            class="lf-btn lf-btn-participant">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                            {{ __('partcipant') }}
                                        </a>

                                        @if ($pivot->jumlah_soal >= 15)
                                            <a href="{{ route('asesor.jenisTest.soalTest.editSoal', [$pivot->id_jenis_test, $pivot->id_material]) }}"
                                                class="lf-btn lf-btn-edit">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                                {{ __('edit') }}
                                            </a>
                                        @endif

                                        <form method="POST"
                                            action="{{ route('asesor.jenisTest.soalTest.destroySoal', [$pivot->id_jenis_test, $pivot->id_material]) }}"
                                            onsubmit="return confirm('Hapus semua soal dan lepas relasi material ini?')"
                                            class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="lf-btn lf-btn-del">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                    <path d="M10 11v6M14 11v6M9 6V4h6v2" />
                                                </svg>
                                                {{ __('delete') }}
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="lf-empty">
                                        <div class="lf-empty-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="12" y1="18" x2="12" y2="12" />
                                                <line x1="9" y1="15" x2="15" y2="15" />
                                            </svg>
                                        </div>
                                        <div class="lf-empty-title">Belum ada formulir tes</div>
                                        <div class="lf-empty-sub">Klik <strong>Tambah Formulir Tes</strong> untuk membuat
                                            soal baru.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="lf-footer">
                <div class="lf-footer-info">
                    Showing {{ $datas->firstItem() }}–{{ $datas->lastItem() }} of {{ $datas->total() }} formulir
                </div>
                {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
            </div>

        </div>
    </div>
@endsection
