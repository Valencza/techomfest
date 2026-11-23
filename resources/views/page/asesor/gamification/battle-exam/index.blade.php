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

    .ll-header-actions { display: flex; gap: 10px; flex-wrap: wrap; }

    .ll-btn-add {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 20px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .ll-btn-add:hover { background: #3f36a0; color: #fff; }

    .ll-btn-back {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-back:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .ll-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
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
        font-family: 'Inter', sans-serif; color: #16143a; width: 220px;
    }
    .ll-search input::placeholder { color: #c0bce0; }
    .ll-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .ll-search button:hover { background: #f0edfb; color: #534ab7; }

    .ll-alert-success {
        margin: 14px 22px 0; padding: 12px 14px; border-radius: 10px;
        font-size: 13.5px; font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
    }

    .ll-table { width: 100%; border-collapse: collapse; }
    .ll-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ll-table thead th {
        padding: 11px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ll-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ll-table tbody tr:last-child { border-bottom: none; }
    .ll-table tbody tr:hover { background: #faf9ff; }
    .ll-table tbody td { padding: 14px 22px; font-size: 14px; color: #16143a; vertical-align: middle; }

    .ll-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }
    .ll-exam-name { font-weight: 600; font-size: 14px; color: #16143a; }

    .ll-status {
        display: inline-flex; align-items: center; gap: 5px;
        border-radius: 100px; padding: 4px 12px;
        font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .03em;
    }
    .ll-status-active { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .ll-status-inactive { background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; }

    .ll-actions { display: flex; gap: 7px; align-items: center; }
    .ll-btn-edit, .ll-btn-detail {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 14px; border-radius: 7px; font-size: 13px;
        font-weight: 600; text-decoration: none; transition: all .15s;
        white-space: nowrap; cursor: pointer; border: 1.5px solid transparent;
    }
    .ll-btn-edit { border-color: #22c55e; color: #16a34a; background: #f0fdf4; }
    .ll-btn-edit:hover { background: #16a34a; color: #fff; border-color: #16a34a; }
    .ll-btn-detail { border-color: #93c5fd; color: #1d4ed8; background: #eff6ff; }
    .ll-btn-detail:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }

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
        <div class="ll-title">Battle Exam</div>
        <div class="ll-header-actions">
            <a href="{{ route('asesor.gamification.index') }}" class="ll-btn-back">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                {{ __('Back') }}
            </a>
            <a href="{{ route('asesor.gamification.battle-exam.add') }}" class="ll-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                {{ __('Add Battle Exam') }}
            </a>
        </div>
    </div>

    <div class="ll-card">

        <div class="ll-toolbar">
            <div class="ll-pagination">
                {{ $datas->withQueryString()->links() }}
            </div>
            <form action="" method="get" style="display:flex">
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

        @if (!empty(session('notif')))
            <div class="ll-alert-success">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {!! session('notif') !!}
            </div>
        @endif

        <div class="table-responsive">
            <table class="ll-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="50%">{{ __('nama experiment') }}</th>
                        <th width="15%">{{ __('status') }}</th>
                        <th width="30%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datas as $item)
                        <tr>
                            <td><span class="ll-no">{{ $datas->firstItem() + $loop->index }}</span></td>
                            <td><span class="ll-exam-name">{{ $item->nama_ujian }}</span></td>
                            <td>
                                @if ($item->status == 1)
                                    <span class="ll-status ll-status-active">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ __('activated') }}
                                    </span>
                                @else
                                    <span class="ll-status ll-status-inactive">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/></svg>
                                        {{ __('non activated') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="ll-actions" style="justify-content:flex-end">
                                    <a href="{{ URL::to('asesor/gamification/battle-exam/edit/'.$item->id) }}" class="ll-btn-edit">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        {{ __('edit') }}
                                    </a>
                                    <a href="{{ URL::to('asesor/gamification/battle-exam/detil/'.$item->id) }}" class="ll-btn-detail">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        {{ __('detail test') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="ll-empty">
                                    <div class="ll-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                                        </svg>
                                    </div>
                                    <div class="ll-empty-title">No battle exams found</div>
                                    <div class="ll-empty-sub">Try a different keyword or add a new battle exam.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection