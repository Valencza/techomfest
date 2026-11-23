@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }
    .ll-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .ll-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
    .ll-header-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .ll-btn-add { display:inline-flex; align-items:center; gap:7px; background:#534ab7; color:#fff; border:none; border-radius:10px; padding:10px 20px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:background .2s; white-space:nowrap; }
    .ll-btn-add:hover { background:#3f36a0; color:#fff; }
    .ll-btn-back { display:inline-flex; align-items:center; gap:6px; background:#f4f3fb; color:#534ab7; border:1.5px solid #e2dff5; border-radius:10px; padding:9px 16px; font-size:14px; font-weight:600; text-decoration:none; transition:all .2s; white-space:nowrap; }
    .ll-btn-back:hover { background:#ede9ff; border-color:#534ab7; color:#534ab7; }
    .ll-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
    .ll-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:14px 22px; border-bottom:1px solid #f0edfb; background:#faf9ff; }
    .ll-count-badge { display:inline-flex; align-items:center; gap:6px; background:#ede9ff; border-radius:100px; padding:6px 14px; font-size:13px; font-weight:600; color:#534ab7; }
    .ll-count-badge strong { font-size:14px; font-weight:800; }
    .ll-search { display:flex; align-items:center; border:1.5px solid #e2dff5; border-radius:9px; overflow:hidden; background:#fff; transition:border-color .18s,box-shadow .18s; }
    .ll-search:focus-within { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
    .ll-search input { border:none; outline:none; background:transparent; padding:9px 14px; font-size:14px; font-family:'Inter',sans-serif; color:#16143a; width:220px; }
    .ll-search input::placeholder { color:#c0bce0; }
    .ll-search button { border:none; background:transparent; padding:9px 12px; cursor:pointer; color:#a8a4cc; display:flex; align-items:center; border-left:1px solid #e2dff5; transition:all .15s; }
    .ll-search button:hover { background:#f0edfb; color:#534ab7; }
    .ll-notif { margin:12px 22px 0; padding:11px 14px; border-radius:9px; font-size:14px; font-weight:500; display:flex; align-items:center; gap:8px; background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
    .ll-table { width:100%; border-collapse:collapse; }
    .ll-table thead tr { border-bottom:1px solid #f0edfb; }
    .ll-table thead th { padding:10px 22px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; white-space:nowrap; }
    .ll-table tbody tr { border-bottom:1px solid #f7f5fd; transition:background .12s; }
    .ll-table tbody tr:last-child { border-bottom:none; }
    .ll-table tbody tr:hover { background:#faf9ff; }
    .ll-table tbody td { padding:11px 22px; font-size:14px; color:#16143a; vertical-align:middle; }
    .ll-no { font-size:13px; font-weight:600; color:#ccc8e8; }
    .ll-type-pill { display:inline-flex; align-items:center; background:#f3f0ff; border-radius:6px; padding:3px 10px; font-size:12px; font-weight:700; color:#534ab7; text-transform:capitalize; }
    .ll-rule-pill { display:inline-flex; align-items:center; background:#f0f9ff; border-radius:6px; padding:3px 10px; font-size:12px; font-weight:600; color:#0369a1; font-family:'Inter',monospace; }
    .ll-point-pill { display:inline-flex; align-items:center; gap:4px; background:#fef9c3; border-radius:6px; padding:3px 10px; font-size:12px; font-weight:700; color:#a16207; }
    .ll-actions { display:flex; gap:7px; align-items:center; }
    .ll-btn-edit, .ll-btn-del { display:inline-flex; align-items:center; gap:5px; padding:6px 14px; border-radius:7px; font-size:13px; font-weight:600; text-decoration:none; transition:all .15s; white-space:nowrap; cursor:pointer; border:1.5px solid transparent; }
    .ll-btn-edit { border-color:#22c55e; color:#16a34a; background:#f0fdf4; }
    .ll-btn-edit:hover { background:#16a34a; color:#fff; border-color:#16a34a; }
    .ll-btn-del { border-color:#fca5a5; color:#dc2626; background:#fef2f2; }
    .ll-btn-del:hover { background:#dc2626; color:#fff; border-color:#dc2626; }
    .ll-footer { display:flex; align-items:center; justify-content:space-between; padding:13px 22px; border-top:1px solid #f0edfb; background:#faf9ff; flex-wrap:wrap; gap:8px; }
    .ll-footer-info { font-size:13px; color:#9d99c4; }
    .ll-footer .pagination { margin:0; gap:4px; display:flex; flex-wrap:wrap; }
    .ll-footer .page-link { border-radius:7px !important; border:1.5px solid #e2dff5 !important; color:#9d99c4 !important; font-size:13px; font-weight:500; padding:5px 12px; background:#fff !important; }
    .ll-footer .page-link:hover { border-color:#534ab7 !important; color:#534ab7 !important; background:#f0edfb !important; }
    .ll-footer .page-item.active .page-link { background:#534ab7 !important; border-color:#534ab7 !important; color:#fff !important; }
    .ll-footer .page-item.disabled .page-link { opacity:.4; }
</style>

<div class="ll-root">

    <div class="ll-header">
        <div class="ll-title">{{ __("gamification.setup point list") }}</div>
        <div class="ll-header-actions">
            <a href="{{ route('asesor.gamification.index') }}" class="ll-btn-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                {{ __('Back') }}
            </a>
            <a href="{{ route('asesor.gamification.setup-point.add') }}" class="ll-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                {{ __("gamification.add setup point") }}
            </a>
        </div>
    </div>

    <div class="ll-card">

        <div class="ll-toolbar">
            <div class="ll-count-badge">
                <strong>{{ $datas->total() }}</strong>&nbsp;{{ __("gamification.setup point list") }}
            </div>
            <form action="" method="get" style="display:flex">
                <div class="ll-search">
                    <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                    <button type="submit">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        @if (!empty(session('notif')))
            <div class="ll-notif">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {!! session('notif') !!}
            </div>
        @endif

        @php $groupedData = $datas->groupBy('type'); @endphp

        <div class="table-responsive">
            <table class="ll-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="22%">{{ __("gamification.point type") }}</th>
                        <th>{{ __("gamification.rules") }}</th>
                        <th width="16%">{{ __("gamification.point") }}</th>
                        <th width="20%" style="text-align:right">{{ __("action") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($groupedData as $idx => $group)
                        @foreach ($group as $index => $item)
                            <tr>
                                @if ($loop->first)
                                    <td rowspan="{{ $group->count() }}">
                                        <span class="ll-no">{{ $no }}</span>
                                    </td>
                                    <td rowspan="{{ $group->count() }}">
                                        <span class="ll-type-pill">{{ $item->type }}</span>
                                    </td>
                                @endif
                                <td><span class="ll-rule-pill">{{ $item->operator }} {{ $item->requirements_value }}</span></td>
                                <td><span class="ll-point-pill">⚡ {{ $item->point }}</span></td>
                                <td>
                                    <div class="ll-actions" style="justify-content:flex-end">
                                        <a href="{{ URL::to('asesor/gamification/setup-point/edit/'.$item->id) }}" class="ll-btn-edit">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            {{ __("edit") }}
                                        </a>
                                        <a href="{{ URL::to('asesor/gamification/setup-point/remove/'.$item->id) }}" class="ll-btn-del"
                                            onclick="return confirm('{{ __('yakin') }}..?');">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            {{ __("delete") }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @php $no++; @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ll-footer">
            <div class="ll-footer-info">
                Showing {{ $datas->firstItem() }}–{{ $datas->lastItem() }} of {{ $datas->total() }} entries
            </div>
            {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
        </div>

    </div>
</div>
@endsection