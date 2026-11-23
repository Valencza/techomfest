@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family: 'Inter', sans-serif; }

    .sl-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:24px;
        flex-wrap:wrap;
        gap:10px;
    }

    .sl-title {
        font-size:26px;
        font-weight:700;
        color:#16143a;
    }

    .sl-btn-add {
        display:inline-flex;
        align-items:center;
        gap:6px;
        background:#534ab7;
        color:#fff;
        border-radius:10px;
        padding:10px 18px;
        font-size:14px;
        font-weight:600;
        text-decoration:none;
    }

    .sl-btn-add:hover { background:#3f36a0; color:#fff; }

    .sl-card {
        background:#fff;
        border:1px solid #ebe8f8;
        border-radius:16px;
        box-shadow:0 2px 8px rgba(83,74,183,.07);
        overflow:hidden;
    }

    .sl-toolbar {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:14px 22px;
        background:#faf9ff;
        border-bottom:1px solid #f0edfb;
        flex-wrap:wrap;
        gap:10px;
    }

    .sl-search {
        display:flex;
        align-items:center;
        border:1.5px solid #e2dff5;
        border-radius:9px;
        overflow:hidden;
    }

    .sl-search input {
        border:none;
        outline:none;
        padding:8px 12px;
        width:200px;
    }

    .sl-search button {
        border:none;
        background:#fff;
        padding:8px 12px;
        border-left:1px solid #e2dff5;
    }

    .sl-table {
        width:100%;
        border-collapse:collapse;
    }

    .sl-table thead th {
        font-size:12px;
        text-transform:uppercase;
        color:#9d99c4;
        padding:10px 22px;
        background:#faf9ff;
        border-bottom:1px solid #f0edfb;
    }

    .sl-table tbody td {
        padding:10px 22px;
        font-size:14px;
        color:#16143a;
    }

    .sl-table tbody tr {
        border-bottom:1px solid #f7f5fd;
    }

    .sl-table tbody tr:hover {
        background:#faf9ff;
    }

    .sl-actions {
        display:flex;
        justify-content:flex-end;
        gap:6px;
    }

    .sl-btn-edit, .sl-btn-del {
        display:inline-flex;
        align-items:center;
        gap:5px;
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
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:12px 22px;
        background:#faf9ff;
        border-top:1px solid #f0edfb;
        flex-wrap:wrap;
        gap:10px;
    }

    .sl-notif-success {
        margin:12px 22px;
        padding:10px 14px;
        background:#f0fdf4;
        border:1px solid #bbf7d0;
        color:#15803d;
        border-radius:8px;
    }
</style>

<div class="sl-root">

    <div class="sl-header">
        <div class="sl-title">{{ __("list user application") }}</div>
        <a href="{{ route('admin.user.add') }}" class="sl-btn-add">
            + {{ __('add user') }}
        </a>
    </div>

    <div class="sl-card">

        <div class="sl-toolbar">
            <div>
                {{ $datas->withQueryString()->links() }}
            </div>

            <form action="" method="get">
                <div class="sl-search">
                    <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                    <button type="submit">🔍</button>
                </div>
            </form>
        </div>

        @if (!empty(session('notif')))
            <div class="sl-notif-success">{!! session('notif') !!}</div>
        @endif

        <div class="table-responsive">
            <table class="sl-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>{{ __("username") }}</th>
                        <th>{{ __("nama") }}</th>
                        <th>{{ __("level") }}</th>
                        <th style="text-align:right">{{ __("action") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                @if ($item->level == 1)
                                    Admin
                                @elseif ($item->level == 2)
                                    Asesor
                                @else
                                    Not Found
                                @endif
                            </td>
                            <td>
                                <div class="sl-actions">
                                    <a href="{{ URL::to('admin/user/edit/'.$item->id) }}" class="sl-btn-edit">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                        {{ __("edit") }}
                                    </a>
                                    <a href="{{ URL::to('admin/user/remove/'.$item->id) }}"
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
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sl-footer">
            <div>{{ $datas->count() }} data</div>
            <div>{{ $datas->withQueryString()->links() }}</div>
        </div>

    </div>
</div>
@endsection