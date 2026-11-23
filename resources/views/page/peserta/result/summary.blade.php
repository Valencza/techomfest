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

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .ll-toolbar {
        display: flex; align-items: center; justify-content: flex-end;
        flex-wrap: wrap; gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }

    .ll-select {
        background: #faf9ff; border: 1.5px solid #e2dff5; border-radius: 9px;
        padding: 8px 12px; font-size: 13px;
        font-family: 'Inter', sans-serif; color: #16143a; outline: none;
        transition: border-color .18s, box-shadow .18s; min-width: 150px;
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
    .ll-name { font-weight: 600; color: #16143a; }
    .ll-meta { font-size: 13px; color: #6b68a8; white-space: nowrap; }

    .ll-exam-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 12px; font-weight: 600;
    }

    .ll-session-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: #f0f9ff; color: #0369a1;
        border: 1px solid #bae6fd; border-radius: 100px;
        padding: 3px 10px; font-size: 12px; font-weight: 600;
    }

    .ll-score-badge {
        display: inline-flex; align-items: center;
        background: #f4f3ff; color: #534ab7;
        border: 1px solid #e0dbfa; border-radius: 6px;
        padding: 4px 10px; font-size: 14px; font-weight: 700;
    }

    .ll-summary-text {
        font-size: 13px; color: #6b68a8;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;
    }

    .ll-btn-log {
        display: inline-flex; align-items: center; gap: 5px;
        border: 1.5px solid #93c5fd; color: #1d4ed8; background: #eff6ff;
        border-radius: 7px; padding: 5px 13px; font-size: 13px; font-weight: 600;
        text-decoration: none; transition: all .15s; white-space: nowrap;
    }
    .ll-btn-log:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }

    .ll-empty { padding: 52px 24px; text-align: center; }
    .ll-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ll-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .ll-empty-sub { font-size: 14px; color: #9d99c4; }

    .ll-footer {
        display: flex; justify-content: flex-end;
        padding: 13px 22px; border-top: 1px solid #f0edfb; background: #faf9ff;
    }
    .ll-footer .pagination { margin: 0; gap: 4px; display: flex; flex-wrap: wrap; }
    .ll-footer .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 13px; font-weight: 500;
        padding: 5px 12px; background: #fff !important;
    }
    .ll-footer .page-link:hover { border-color: #534ab7 !important; color: #534ab7 !important; background: #f0edfb !important; }
    .ll-footer .page-item.active .page-link { background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important; }
    .ll-footer .page-item.disabled .page-link { opacity: .4; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('List Result Test Summary') }}</div>
    </div>

    @if (session('notif'))
        <div style="padding:12px 14px; border-radius:10px; font-size:13.5px; font-weight:500; margin-bottom:16px; display:flex; align-items:center; gap:8px; background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {!! session('notif') !!}
        </div>
    @endif

    <div class="ll-card">

        <div class="ll-toolbar">
            <form action="" method="get" style="display:flex; align-items:center; gap:10px;">
                <select name="s" id="sessionSelect" class="ll-select">
                    <option value="">All Session</option>
                    @foreach ($sessions as $s)
                        <option value="{{ $s }}" {{ $selectedSession == $s ? 'selected' : '' }}>
                            Session {{ $s }}
                        </option>
                    @endforeach
                </select>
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

        <div class="table-responsive">
            <table class="ll-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="14%">{{ __('nama') }}</th>
                        <th width="18%">{{ __('exam title') }}</th>
                        <th width="10%">{{ __('session') }}</th>
                        <th>{{ __('summary') }}</th>
                        <th width="10%">{{ __('score') }}</th>
                        <th width="14%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datas as $index => $item)
                        <tr>
                            <td><span class="ll-no">{{ ($datas->currentPage() - 1) * $datas->perPage() + $loop->iteration }}</span></td>
                            <td><span class="ll-name">{{ $item->nama }}</span></td>
                            <td>
                                <span class="ll-exam-tag">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                    </svg>
                                    {{ $item->nama_ujian }}
                                </span>
                            </td>
                            <td>
                                <span class="ll-session-badge">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    {{ $item->session }}
                                </span>
                            </td>
                            <td>
                                <span class="ll-summary-text">{{ $item->id_soal_opsi_jawaban ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="ll-score-badge">{{ number_format($item->avg, 2) }}</span>
                            </td>
                            <td>
                                <div style="display:flex; justify-content:flex-end;">
                                    <a href="{{ route('peserta.result.logExpression', [$item->ujian_id, $item->id]) }}?session={{ $item->session }}"
                                        class="ll-btn-log">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        Log Expression
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="ll-empty">
                                    <div class="ll-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="ll-empty-title">Data tidak ditemukan</div>
                                    <div class="ll-empty-sub">Coba ubah kata kunci atau filter sesi.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="ll-footer">
            {{ $datas->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('sessionSelect');

            select.addEventListener('change', function() {
                console.log('Session dipilih:', this.value);
                this.form.submit();
            });
        });
    </script>
@endpush