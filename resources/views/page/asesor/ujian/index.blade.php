@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .le-root { font-family: 'Inter', sans-serif; }

    .le-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .le-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .le-btn-add {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 20px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .le-btn-add:hover { background: #3f36a0; color: #fff; }

    .le-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .le-toolbar {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }

    .le-count-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; border-radius: 100px;
        padding: 6px 14px; font-size: 13px;
        font-weight: 600; color: #534ab7;
    }
    .le-count-badge strong { font-size: 14px; font-weight: 800; }

    .le-search {
        display: flex; align-items: center;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        overflow: hidden; background: #fff;
        transition: border-color .18s, box-shadow .18s;
    }
    .le-search:focus-within {
        border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }
    .le-search input {
        border: none; outline: none; background: transparent;
        padding: 9px 14px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a; width: 220px;
    }
    .le-search input::placeholder { color: #c0bce0; }
    .le-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .le-search button:hover { background: #f0edfb; color: #534ab7; }

    .le-notif {
        margin: 12px 22px 0; padding: 11px 14px;
        border-radius: 9px; font-size: 14px; font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
    }

    .le-table { width: 100%; border-collapse: collapse; }
    .le-table thead tr { border-bottom: 1px solid #f0edfb; }
    .le-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .le-table tbody tr {
        border-bottom: 1px solid #f7f5fd; transition: background .12s;
    }
    .le-table tbody tr:last-child { border-bottom: none; }
    .le-table tbody tr:hover { background: #faf9ff; }
    .le-table tbody td {
        padding: 7px 22px; font-size: 15px;
        color: #16143a; vertical-align: middle;
    }

    .le-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }

    .le-exam-name { font-weight: 600; font-size: 15px; color: #16143a; }

    .le-status-active {
        display: inline-flex; align-items: center; gap: 5px;
        background: #f0fdf4; color: #15803d;
        border: 1px solid #bbf7d0; border-radius: 7px;
        padding: 4px 10px; font-size: 12px; font-weight: 600;
    }
    .le-status-inactive {
        display: inline-flex; align-items: center; gap: 5px;
        background: #f9fafb; color: #6b7280;
        border: 1px solid #e5e7eb; border-radius: 7px;
        padding: 4px 10px; font-size: 12px; font-weight: 600;
    }

    .le-actions { display: flex; gap: 7px; align-items: center; flex-wrap: wrap; }
    .le-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 13px; border-radius: 7px; font-size: 13px;
        font-weight: 600; text-decoration: none; transition: all .15s;
        white-space: nowrap; cursor: pointer; border: 1.5px solid transparent;
    }
    .le-btn-edit { border-color: #22c55e; color: #16a34a; background: #f0fdf4; }
    .le-btn-edit:hover { background: #16a34a; color: #fff; border-color: #16a34a; }
    .le-btn-detail { border-color: #7dd3fc; color: #0369a1; background: #f0f9ff; }
    .le-btn-detail:hover { background: #0369a1; color: #fff; border-color: #0369a1; }
    .le-btn-battle { border-color: #6b7280; color: #374151; background: #f9fafb; }
    .le-btn-battle:hover { background: #374151; color: #fff; border-color: #374151; }

    .le-footer {
        display: flex; align-items: center;
        justify-content: space-between; padding: 13px 22px;
        border-top: 1px solid #f0edfb; background: #faf9ff;
        flex-wrap: wrap; gap: 8px;
    }
    .le-footer-info { font-size: 13px; color: #9d99c4; }
    .le-footer .pagination { margin: 0; gap: 4px; display: flex; flex-wrap: wrap; }
    .le-footer .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 13px; font-weight: 500;
        padding: 5px 12px; background: #fff !important;
    }
    .le-footer .page-link:hover {
        border-color: #534ab7 !important; color: #534ab7 !important;
        background: #f0edfb !important;
    }
    .le-footer .page-item.active .page-link {
        background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important;
    }
    .le-footer .page-item.disabled .page-link { opacity: .4; }

    .le-empty { padding: 52px 24px; text-align: center; }
    .le-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .le-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .le-empty-sub { font-size: 14px; color: #9d99c4; }
</style>

<div class="le-root">

    <div class="le-header">
        <div class="le-title">{{ __('list experiment') }}</div>
        <a href="{{ route('asesor.ujian.add') }}" class="le-btn-add">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            {{ __('add experiment') }}
        </a>
    </div>

    <div class="le-card">

        <div class="le-toolbar">
            <div class="le-count-badge">
                <strong>{{ $datas->total() }}</strong>&nbsp;{{ __('list experiment') }}
            </div>
            <form action="" method="get" style="display:flex">
                <div class="le-search">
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
            <div class="le-notif">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {!! session('notif') !!}
            </div>
        @endif

        <div class="table-responsive">
            <table class="le-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="50%">{{ __('nama experiment') }}</th>
                        <th width="10%">{{ __('status') }}</th>
                        <th width="35%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = $datas->firstItem(); @endphp

                    @forelse ($datas as $item)
                        <tr>
                            <td><span class="le-no">{{ $no }}</span></td>
                            <td><span class="le-exam-name">{{ $item->nama_ujian }}</span></td>
                            <td>
                                @if ($item->status == 1)
                                    <span class="le-status-active">
                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="#15803d"><circle cx="4" cy="4" r="4"/></svg>
                                        {{ __('activated') }}
                                    </span>
                                @else
                                    <span class="le-status-inactive">
                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="#9ca3af"><circle cx="4" cy="4" r="4"/></svg>
                                        {{ __('non activated') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="le-actions" style="justify-content:flex-end">
                                    <a href="{{ URL::to('asesor/ujian/edit/' . $item->id) }}" class="le-btn le-btn-edit">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        {{ __('edit') }}
                                    </a>
                                    @if ($item->status == 1)
                                        <a href="{{ URL::to('asesor/ujian/detil/' . $item->id) }}" class="le-btn le-btn-detail">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            {{ __('detail test') }}
                                        </a>
                                    @endif
                                    @if ($item->gamification)
                                        <a href="{{ route('asesor.ujian.battle-exam.add-participant', $item->id) }}" class="le-btn le-btn-battle">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                                            </svg>
                                            Start Battle Exam
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @php $no++; @endphp

                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="le-empty">
                                    <div class="le-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <path d="M9 11l3 3L22 4"/>
                                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                        </svg>
                                    </div>
                                    <div class="le-empty-title">No experiments found</div>
                                    <div class="le-empty-sub">Try a different keyword or add a new experiment.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="le-footer">
            <div class="le-footer-info">
                Showing {{ $datas->firstItem() }}–{{ $datas->lastItem() }} of {{ $datas->total() }} experiments
            </div>
            {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
        </div>

    </div>
</div>
@endsection