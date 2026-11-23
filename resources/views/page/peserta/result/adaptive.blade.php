@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }
    .ll-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .ll-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
    .ll-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
    .ll-toolbar { display:flex; align-items:center; justify-content:flex-end; padding:14px 22px; border-bottom:1px solid #f0edfb; background:#faf9ff; }
    .ll-search { display:flex; align-items:center; border:1.5px solid #e2dff5; border-radius:9px; overflow:hidden; background:#fff; transition:border-color .18s,box-shadow .18s; }
    .ll-search:focus-within { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
    .ll-search input { border:none; outline:none; background:transparent; padding:9px 14px; font-size:14px; font-family:'Inter',sans-serif; color:#16143a; width:220px; }
    .ll-search input::placeholder { color:#c0bce0; }
    .ll-search button { border:none; background:transparent; padding:9px 12px; cursor:pointer; color:#a8a4cc; display:flex; align-items:center; border-left:1px solid #e2dff5; transition:all .15s; }
    .ll-search button:hover { background:#f0edfb; color:#534ab7; }
    .ll-table { width:100%; border-collapse:collapse; }
    .ll-table thead tr { border-bottom:1px solid #f0edfb; }
    .ll-table thead th { padding:9px 22px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; white-space:nowrap; }
    .ll-table tbody tr { border-bottom:1px solid #f7f5fd; transition:background .12s; }
    .ll-table tbody tr:last-child { border-bottom:none; }
    .ll-table tbody tr:hover { background:#faf9ff; }
    .ll-table tbody td { padding:7px 22px; font-size:14px; color:#16143a; vertical-align:middle; }
    .ll-no { font-size:13px; font-weight:600; color:#ccc8e8; }
    .ll-name { font-weight:600; font-size:14px; color:#16143a; }
    .ll-exam { font-size:13px; color:#534ab7; font-weight:500; }
    .ll-session-pill { display:inline-flex; align-items:center; background:#f0f9ff; border-radius:6px; padding:3px 10px; font-size:12px; font-weight:600; color:#0369a1; }
    .ll-score { font-weight:700; font-size:14px; color:#16143a; }
    .ll-btn-log {
        display:inline-flex; align-items:center; gap:5px;
        padding:5px 13px; border-radius:7px; font-size:12px; font-weight:600;
        border:1.5px solid #0ea5e9; color:#0369a1; background:#f0f9ff;
        text-decoration:none; transition:all .15s; white-space:nowrap;
    }
    .ll-btn-log:hover { background:#0ea5e9; color:#fff; border-color:#0ea5e9; }
    .ll-empty { padding:48px; text-align:center; color:#9d99c4; font-size:14px; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">
            {{ __('list result test') }} <span>Adaptive Learning</span>
        </div>
    </div>

    {!! session('notif') !!}

    <div class="ll-card">
        <div class="ll-toolbar">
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

        <div class="table-responsive">
            <table class="ll-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="22%">{{ __('nama') }}</th>
                        <th>{{ __('Ujian') }}</th>
                        <th width="12%">{{ __('session') }}</th>
                        <th width="14%">{{ __('sum poin') }}</th>
                        <th width="16%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datas as $index => $item)
                        <tr>
                            <td><span class="ll-no">{{ $loop->iteration }}</span></td>
                            <td><span class="ll-name">{{ $item->user_name }}</span></td>
                            <td><span class="ll-exam">{{ $item->nama_ujian }}</span></td>
                            <td><span class="ll-session-pill">{{ $item->session }}</span></td>
                            <td><span class="ll-score">{{ number_format($item->avg_nilai, 2) }}</span></td>
                            <td style="text-align:right">
                                <a href="{{ route('peserta.result.logExpression', [$item->ujian_id, $item->peserta_id]) }}?session={{ $item->session }}"
                                    class="ll-btn-log">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                                    </svg>
                                    Log Expression
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="ll-empty">No results found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection