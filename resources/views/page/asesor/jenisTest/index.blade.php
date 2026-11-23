@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .lt-root { font-family: 'Inter', sans-serif; }

    .lt-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .lt-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .lt-btn-add {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 20px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .lt-btn-add:hover { background: #3f36a0; color: #fff; }

    .lt-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .lt-toolbar {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }

    .lt-count-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; border-radius: 100px;
        padding: 6px 14px; font-size: 13px;
        font-weight: 600; color: #534ab7;
    }
    .lt-count-badge strong { font-size: 14px; font-weight: 800; }

    .lt-search {
        display: flex; align-items: center;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        overflow: hidden; background: #fff;
        transition: border-color .18s, box-shadow .18s;
    }
    .lt-search:focus-within {
        border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }
    .lt-search input {
        border: none; outline: none; background: transparent;
        padding: 9px 14px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a; width: 220px;
    }
    .lt-search input::placeholder { color: #c0bce0; }
    .lt-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .lt-search button:hover { background: #f0edfb; color: #534ab7; }

    .lt-notif {
        margin: 12px 22px 0; padding: 11px 14px;
        border-radius: 9px; font-size: 14px; font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
    }

    .lt-table { width: 100%; border-collapse: collapse; }
    .lt-table thead tr { border-bottom: 1px solid #f0edfb; }
    .lt-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .lt-table tbody tr {
        border-bottom: 1px solid #f7f5fd; transition: background .12s;
    }
    .lt-table tbody tr:last-child { border-bottom: none; }
    .lt-table tbody tr:hover { background: #faf9ff; }
    .lt-table tbody td {
        padding: 7px 22px; font-size: 15px;
        color: #16143a; vertical-align: middle;
    }

    .lt-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }
    .lt-name { font-weight: 600; font-size: 15px; color: #16143a; }

    .lt-actions { display: flex; gap: 7px; align-items: center; flex-wrap: wrap; }
    .lt-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 13px; border-radius: 7px; font-size: 13px;
        font-weight: 600; text-decoration: none; transition: all .15s;
        white-space: nowrap; cursor: pointer; border: 1.5px solid transparent;
        background: none; font-family: 'Inter', sans-serif;
    }
    .lt-btn-edit  { border-color: #22c55e; color: #16a34a; background: #f0fdf4; }
    .lt-btn-edit:hover  { background: #16a34a; color: #fff; border-color: #16a34a; }
    .lt-btn-toggle-off { border-color: #fcd34d; color: #b45309; background: #fffbeb; }
    .lt-btn-toggle-off:hover { background: #b45309; color: #fff; border-color: #b45309; }
    .lt-btn-toggle-on  { border-color: #6ee7b7; color: #065f46; background: #ecfdf5; }
    .lt-btn-toggle-on:hover  { background: #065f46; color: #fff; border-color: #065f46; }
    .lt-btn-del { border-color: #fca5a5; color: #dc2626; background: #fef2f2; }
    .lt-btn-del:hover { background: #dc2626; color: #fff; border-color: #dc2626; }

    .lt-footer {
        display: flex; align-items: center;
        justify-content: space-between; padding: 13px 22px;
        border-top: 1px solid #f0edfb; background: #faf9ff;
        flex-wrap: wrap; gap: 8px;
    }
    .lt-footer-info { font-size: 13px; color: #9d99c4; }
    .lt-footer .pagination { margin: 0; gap: 4px; display: flex; flex-wrap: wrap; }
    .lt-footer .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 13px; font-weight: 500;
        padding: 5px 12px; background: #fff !important;
    }
    .lt-footer .page-link:hover {
        border-color: #534ab7 !important; color: #534ab7 !important;
        background: #f0edfb !important;
    }
    .lt-footer .page-item.active .page-link {
        background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important;
    }
    .lt-footer .page-item.disabled .page-link { opacity: .4; }

    .lt-empty { padding: 52px 24px; text-align: center; }
    .lt-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .lt-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .lt-empty-sub { font-size: 14px; color: #9d99c4; }
</style>

<div class="lt-root">

    <div class="lt-header">
        <div class="lt-title">{{ __('List Test Type') }}</div>
        <a href="{{ route('asesor.jenisTest.add') }}" class="lt-btn-add">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            {{ __('Add Test Type') }}
        </a>
    </div>

    <div class="lt-card">

        <div class="lt-toolbar">
            <div class="lt-count-badge">
                <strong>{{ $datas->total() }}</strong>&nbsp;{{ __('List Test Type') }}
            </div>
            <form action="" method="get" style="display:flex">
                <div class="lt-search">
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

        @if (!empty(session('notif')))
            <div class="lt-notif">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {!! session('notif') !!}
            </div>
        @endif

        <div class="table-responsive">
            <table class="lt-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="55%">{{ __('Nama Tipe Tes') }}</th>
                        <th width="40%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = $datas->firstItem(); @endphp

                    @forelse ($datas as $item)
                        <tr>
                            <td><span class="lt-no">{{ $no }}</span></td>
                            <td><span class="lt-name">{{ $item->nama }}</span></td>
                            <td>
                                <div class="lt-actions" style="justify-content:flex-end">

                                    <a href="{{ URL::to('asesor/jenisTest/edit/' . $item->id) }}" class="lt-btn lt-btn-edit">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        {{ __('edit') }}
                                    </a>

                                    <form action="{{ route('asesor.jenisTest.toggleActive', $item->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="lt-btn {{ $item->deleted_at ? 'lt-btn-toggle-on' : 'lt-btn-toggle-off' }}"
                                            onclick="return confirm('{{ $item->deleted_at ? 'Aktifkan kembali jenis ini?' : 'Nonaktifkan (soft delete) jenis ini?' }}');">
                                            @if ($item->deleted_at)
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                                </svg>
                                                Active
                                            @else
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <line x1="8" y1="12" x2="16" y2="12"/>
                                                </svg>
                                                Nonactive
                                            @endif
                                        </button>
                                    </form>

                                    <form action="{{ route('asesor.jenisTest.forceDestroy', $item->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lt-btn lt-btn-del"
                                            onclick="return confirm('PERMANEN delete jenis ini? Data tidak bisa dikembalikan.');">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                                            </svg>
                                            Hard Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @php $no++; @endphp

                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="lt-empty">
                                    <div class="lt-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <rect x="2" y="3" width="20" height="14" rx="2"/>
                                            <line x1="8" y1="21" x2="16" y2="21"/>
                                            <line x1="12" y1="17" x2="12" y2="21"/>
                                        </svg>
                                    </div>
                                    <div class="lt-empty-title">No test types found</div>
                                    <div class="lt-empty-sub">Try a different keyword or add a new test type.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="lt-footer">
            <div class="lt-footer-info">
                Showing {{ $datas->firstItem() }}–{{ $datas->lastItem() }} of {{ $datas->total() }} test types
            </div>
            {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
        </div>

    </div>
</div>
@endsection