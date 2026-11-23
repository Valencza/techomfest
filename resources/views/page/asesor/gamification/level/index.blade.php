@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family: 'Inter', sans-serif; }
    .sl-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .sl-title { font-size:26px; font-weight:700; color:#16143a; }

    .sl-header-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .sl-btn-add, .sl-btn-back {
        display:inline-flex; align-items:center; gap:7px;
        border-radius:10px; padding:10px 18px;
        font-size:14px; font-weight:600; text-decoration:none;
        transition:.2s;
    }

    .sl-btn-add { background:#534ab7; color:#fff; }
    .sl-btn-add:hover { background:#3f36a0; color:#fff; }

    .sl-btn-back {
        background:#fff; color:#534ab7;
        border:1.5px solid #c4bef0;
    }
    .sl-btn-back:hover {
        background:#ede9ff; border-color:#534ab7;
    }

    .sl-card {
        background:#fff; border:1px solid #ebe8f8;
        border-radius:16px; overflow:hidden;
        box-shadow:0 2px 8px rgba(83,74,183,.07);
    }

    .sl-toolbar {
        display:flex; justify-content:space-between;
        align-items:center; flex-wrap:wrap;
        gap:10px; padding:14px 22px;
        border-bottom:1px solid #f0edfb;
        background:#faf9ff;
    }

    .sl-search {
        display:flex; align-items:center;
        border:1.5px solid #e2dff5;
        border-radius:9px; overflow:hidden;
        background:#fff;
    }

    .sl-search input {
        border:none; outline:none;
        padding:9px 14px;
        font-size:14px;
        width:200px;
    }

    .sl-search button {
        border:none; background:transparent;
        padding:9px 12px; cursor:pointer;
        border-left:1px solid #e2dff5;
    }

    .sl-table { width:100%; border-collapse:collapse; }
    .sl-table thead th {
        padding:10px 20px;
        font-size:12px;
        text-transform:uppercase;
        color:#9d99c4;
        background:#faf9ff;
    }

    .sl-table tbody td {
        padding:10px 20px;
        font-size:14px;
    }

    .sl-table tbody tr:hover {
        background:#faf9ff;
    }

    .sl-actions { display:flex; gap:6px; justify-content:flex-end; }

    .sl-btn-edit, .sl-btn-del {
        display:inline-flex; align-items:center; gap:5px;
        padding:5px 12px;
        border-radius:7px;
        font-size:13px;
        font-weight:600;
        text-decoration:none;
        border:1.5px solid transparent;
    }

    .sl-btn-edit {
        border-color:#22c55e;
        color:#16a34a;
        background:#f0fdf4;
    }
    .sl-btn-edit:hover {
        background:#16a34a;
        color:#fff;
    }

    .sl-btn-del {
        border-color:#fca5a5;
        color:#dc2626;
        background:#fef2f2;
    }
    .sl-btn-del:hover {
        background:#dc2626;
        color:#fff;
    }

    .sl-footer {
        padding:12px 22px;
        border-top:1px solid #f0edfb;
        background:#faf9ff;
        display:flex;
        justify-content:space-between;
        flex-wrap:wrap;
    }
</style>

<div class="sl-root">

    <div class="sl-header">
        <div class="sl-title">{{ __('gamification.level list') }}</div>

        <div class="sl-header-actions">
            <a href="{{ route('asesor.gamification.index') }}" class="sl-btn-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                {{ __('Back') }}
            </a>

            <a href="{{ route('asesor.gamification.level.add') }}" class="sl-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                {{ __('gamification.add level') }}
            </a>
        </div>
    </div>

    <div class="sl-card">

        <div class="sl-toolbar">
            <div>
                {{ $datas->withQueryString()->links() }}
            </div>

            <form action="" method="get">
                <div class="sl-search">
                    <input type="search" name="q"
                        placeholder="{{ __('keyword') }}"
                        value="{{ request('q') }}">
                    <button type="submit">🔍</button>
                </div>
            </form>
        </div>

        @if (!empty(session('notif')))
            <div style="padding:12px 22px;">
                <div class="alert alert-success">{!! session('notif') !!}</div>
            </div>
        @endif

        <div class="table-responsive">
            <table class="sl-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>{{ __("gamification.title") }}</th>
                        <th>{{ __("gamification.level name") }}</th>
                        <th>{{ __("gamification.required XP") }}</th>
                        <th style="text-align:right">{{ __("action") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = $datas->firstItem(); @endphp
                    @foreach ($datas as $item)
                        <tr>
                            <td>{{ $no }}</td>
                            <td>{{ $item->title ? $item->title->title_name : '' }}</td>
                            <td>{{ $item->level_name }}</td>
                            <td>{{ $item->require_xp }}</td>
                            <td>
                                <div class="sl-actions">
                                    <a href="{{ URL::to('asesor/gamification/level/edit/' . $item->id) }}"
                                       class="sl-btn-edit">
                                       <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                        {{ __("edit") }}
                                    </a>

                                    <a href="{{ URL::to('asesor/gamification/level/remove/' . $item->id) }}"
                                       class="sl-btn-del"
                                       onclick="return confirm('{{ __('yakin') }}..?');">
                                       <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                                                </svg>
                                        {{ __("delete") }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @php $no++; @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sl-footer">
            <div>{{ $datas->count() }} data</div>
        </div>

    </div>
</div>
@endsection