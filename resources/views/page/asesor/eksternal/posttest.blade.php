@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }

    .ll-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ll-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

    .ll-btn-import {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 9px 18px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .ll-btn-import:hover { background: #3f36a0; color: #fff; }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
        margin-bottom: 16px;
    }

    /* ── Toolbar ── */
    .ll-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px;
        padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }
    .ll-filter-item { display: flex; align-items: center; gap: 8px; }
    .ll-filter-label {
        font-size: 12px; font-weight: 700; color: #9d99c4;
        text-transform: uppercase; letter-spacing: .06em; white-space: nowrap;
    }
    .ll-select {
        background: #fff; border: 1.5px solid #e2dff5; border-radius: 9px;
        padding: 8px 12px; font-size: 13px;
        font-family: 'Inter', sans-serif; color: #16143a; outline: none;
        transition: border-color .18s, box-shadow .18s; cursor: pointer;
        min-width: 160px;
    }
    .ll-select:focus { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }

    .ll-search {
        display: flex; align-items: center;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        overflow: hidden; background: #fff;
        transition: border-color .18s, box-shadow .18s;
    }
    .ll-search:focus-within { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ll-search input {
        border: none; outline: none; background: transparent;
        padding: 9px 14px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a; width: 200px;
    }
    .ll-search input::placeholder { color: #c0bce0; }
    .ll-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .ll-search button:hover { background: #f0edfb; color: #534ab7; }

    /* ── Class section ── */
    .ll-class-header {
        display: flex; align-items: center; gap: 10px;
        padding: 14px 22px; border-top: 1px solid #f0edfb;
    }
    .ll-class-header:first-of-type { border-top: none; }
    .ll-class-pill {
        display: inline-flex; align-items: center; gap: 5px;
        background: #ede9ff; border-radius: 100px;
        padding: 4px 13px; font-size: 13px; font-weight: 700; color: #534ab7;
    }

    /* ── Table ── */
    .ll-table { width: 100%; border-collapse: collapse; }
    .ll-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ll-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ll-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ll-table tbody tr:last-child { border-bottom: none; }
    .ll-table tbody tr:hover { background: #faf9ff; }
    .ll-table tbody td { padding: 7px 22px; font-size: 14px; color: #16143a; vertical-align: middle; }

    .ll-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }
    .ll-student-name { font-weight: 600; color: #16143a; }
    .ll-meta-text { font-size: 13px; color: #6b68a8; white-space: nowrap; }

    .ll-material-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 12px; font-weight: 600;
    }

    .ll-badge-score {
        display: inline-flex; align-items: center;
        background: #f4f3ff; color: #534ab7;
        border: 1px solid #e0dbfa; border-radius: 6px;
        padding: 4px 10px; font-size: 14px; font-weight: 700;
    }

    /* ── Pagination ── */
    .ll-pagination-wrap {
        display: flex; justify-content: center;
        padding: 18px 22px;
    }
    .ll-pagination { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; flex-wrap: wrap; }
    .ll-pagination .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 13px; font-weight: 500;
        padding: 5px 12px; background: #fff !important;
    }
    .ll-pagination .page-link:hover { border-color: #534ab7 !important; color: #534ab7 !important; background: #f0edfb !important; }
    .ll-pagination .page-item.active .page-link { background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important; }
    .ll-pagination .page-item.disabled .page-link { opacity: .4; }

    .ll-empty { padding: 52px 24px; text-align: center; }
    .ll-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ll-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .ll-empty-sub { font-size: 14px; color: #9d99c4; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('Daftar Hasil Post Tes') }}</div>
        <a href="{{ route('asesor.eksternal.importPosttest') }}" class="ll-btn-import">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            {{ __('Impor Nilai') }}
        </a>
    </div>

    {!! session('notif') !!}

    <div class="ll-card">
        <div class="ll-toolbar">
            <form action="" method="get" class="ll-filter-item">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <span class="ll-filter-label">{{ __('material') }}</span>
                <select name="material_id" class="ll-select" onchange="this.form.submit()">
                    <option value="">-- All Material --</option>
                    @foreach ($materials as $material)
                        <option value="{{ $material->id }}" {{ request('material_id') == $material->id ? 'selected' : '' }}>
                            {{ $material->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <form action="" method="get" style="display:flex">
                <input type="hidden" name="material_id" value="{{ request('material_id') }}">
                <div class="ll-search">
                    <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                    <button type="submit">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        @php
            $classes = $datas->pluck('level')->unique();
        @endphp

        @if ($classes->isNotEmpty())
            @foreach ($classes as $i => $class)
                <div class="ll-class-header">
                    <span class="ll-class-pill">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        </svg>
                        {{ __('kelas') }} {{ $class }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="ll-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="18%">{{ __('nama') }}</th>
                                <th width="10%">{{ __('nim') }}</th>
                                <th width="20%">{{ __('email') }}</th>
                                <th width="18%">{{ __('material') }}</th>
                                <th width="12%">{{ __('Nilai Post Tes') }}</th>
                                <th width="12%">{{ __('date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = $datas->firstItem(); @endphp
                            @foreach ($datas->where('level', $class) as $item)
                                <tr>
                                    <td><span class="ll-no">{{ $no }}</span></td>
                                    <td><span class="ll-student-name">{{ $item->nama }}</span></td>
                                    <td><span class="ll-meta-text">{{ $item->nomor_induk }}</span></td>
                                    <td><span class="ll-meta-text">{{ $item->email }}</span></td>
                                    <td>
                                        <span class="ll-material-tag">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                            </svg>
                                            {{ $item->material->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td><span class="ll-badge-score">{{ number_format($item->posttest) }}</span></td>
                                    <td><span class="ll-meta-text">{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') }}</span></td>
                                </tr>
                                @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        @else
            <div class="ll-empty">
                <div class="ll-empty-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <div class="ll-empty-title">{{ __('Tidak ada data hasil post tes.') }}</div>
                <div class="ll-empty-sub">Silakan ubah kata kunci atau filter pencarian Anda.</div>
            </div>
        @endif

        <div class="ll-pagination-wrap">
            {{ $datas->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection