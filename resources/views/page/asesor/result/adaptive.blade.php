@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .sl-root {
            font-family: 'Inter', sans-serif;
        }

        .sl-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .sl-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .sl-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            margin-bottom: 24px;
        }

        .sl-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px 22px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .sl-count-badge {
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

        .sl-count-badge strong {
            font-size: 14px;
            font-weight: 800;
        }

        .sl-filter-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .sl-filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sl-filter-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #9d99c4;
            margin: 0;
        }

        .sl-select {
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            background-color: #fff;
            padding: 8px 32px 8px 12px;
            font-size: 14px;
            font-weight: 500;
            color: #16143a;
            font-family: 'Inter', sans-serif;
            outline: none;
            cursor: pointer;
            min-width: 140px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23a8a4cc' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            transition: border-color .18s;
        }

        .sl-select:focus {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .sl-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
            align-self: flex-end;
            height: 39px;
        }

        .sl-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .sl-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 0 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 200px;
            height: 100%;
        }

        .sl-search input::placeholder {
            color: #c0bce0;
        }

        .sl-search button {
            border: none;
            background: transparent;
            height: 100%;
            padding: 0 14px;
            cursor: pointer;
            color: #a8a4cc;
            display: flex;
            align-items: center;
            border-left: 1px solid #e2dff5;
            transition: all .15s;
        }

        .sl-search button:hover {
            background: #f0edfb;
            color: #534ab7;
        }

        .sl-notif {
            margin: 16px 22px 0;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sl-notif-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .sl-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sl-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .sl-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .sl-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .sl-table tbody tr:last-child {
            border-bottom: none;
        }

        .sl-table tbody tr:hover {
            background: #faf9ff;
        }

        .sl-table tbody td {
            padding: 7px 22px;
            font-size: 15px;
            color: #16143a;
            vertical-align: middle;
        }

        .sl-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .sl-student-name {
            font-weight: 600;
            font-size: 15px;
            color: #16143a;
        }

        .sl-exam-title {
            font-size: 15px;
            color: #16143a;
            font-weight: 500;
        }

        .sl-session-text {
            font-size: 14px;
            color: #6b68a8;
            font-weight: 600;
        }

        .sl-badge-score {
            display: inline-flex;
            align-items: center;
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 14px;
            font-weight: 700;
        }

        .sl-empty {
            padding: 56px 24px;
            text-align: center;
        }

        .sl-empty-icon {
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

        .sl-empty-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 5px;
        }

        .sl-empty-sub {
            font-size: 14px;
            color: #9d99c4;
        }

        .sl-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 22px;
            border-top: 1px solid #f0edfb;
            background: #fff;
        }

        .sl-footer-info {
            font-size: 14px;
            color: #6b68a8;
            font-weight: 500;
        }
    </style>

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">{{ __('list result test') }} Adaptive Learning</div>
        </div>

        <div class="sl-card">

            <form action="" method="get" id="filterSearchForm" style="margin: 0;">
                <div class="sl-toolbar">
                    <div class="sl-count-badge">
                        <strong>{{ method_exists($datas, 'total') ? $datas->total() : $datas->count() }}</strong>&nbsp;{{ __('Total Hasil') }}
                    </div>

                    <div class="sl-filter-group">
                        {{-- FILTER JENIS: Adaptive / Viat Map / Semua --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">Mode</label>
                            <select name="mode" class="sl-select"
                                onchange="document.getElementById('filterSearchForm').submit()">
                                <option value=""
                                    {{ request('mode') === null || request('mode') === '' ? 'selected' : '' }}>
                                    {{ __('Semua') }}
                                </option>
                                <option value="adaptive" {{ request('mode') === 'adaptive' ? 'selected' : '' }}>
                                    Adaptive
                                </option>
                                <option value="viatmap" {{ request('mode') === 'viatmap' ? 'selected' : '' }}>
                                    Viat Map
                                </option>
                            </select>
                        </div>

                        {{-- FILTER SESSION --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">{{ __('Session') }}</label>
                            <select name="session" class="sl-select"
                                onchange="document.getElementById('filterSearchForm').submit()">
                                <option value=""
                                    {{ request('session') === null || request('session') === '' ? 'selected' : '' }}>
                                    {{ __('Semua Session') }}
                                </option>
                                @foreach ($sessions ?? collect() as $sessionItem)
                                    <option value="{{ $sessionItem }}"
                                        {{ (string) request('session') === (string) $sessionItem ? 'selected' : '' }}>
                                        {{ $sessionItem }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- KEYWORD PENCARIAN --}}
                        <div class="sl-filter-item">
                            <label class="sl-filter-label">{{ __('pencarian') }}</label>
                            <div class="sl-search">
                                <input type="search" name="q" placeholder="{{ __('keyword') }}"
                                    value="{{ request('q') }}">
                                <button type="submit">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Custom Notification --}}
            @if (!empty(session('notif')))
                <div class="sl-notif sl-notif-success">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {!! session('notif') !!}
                </div>
            @endif

            <div class="table-responsive">
                <table class="sl-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>{{ __('nama') }}</th>
                            <th width="35%">{{ __('exam title') }}</th>
                            <th width="15%">{{ __('Session') }}</th>
                            <th width="15%">{{ __('avg nilai') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($datas as $item)
                            <tr>
                                <td><span class="sl-no">{{ $datas->firstItem() + $loop->index }}</span></td>
                                <td><span class="sl-student-name">{{ $item->user_name }}</span></td>
                                <td><span class="sl-exam-title">{{ $item->nama_ujian }}</span></td>
                                <td><span class="sl-session-text">{{ $item->session }}</span></td>
                                <td><span class="sl-badge-score">{{ number_format($item->avg_nilai, 2) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="sl-empty">
                                        <div class="sl-empty-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                <path
                                                    d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                                            </svg>
                                        </div>
                                        <div class="sl-empty-title">{{ __('No data found') }}</div>
                                        <div class="sl-empty-sub">
                                            {{ __('Try a different keyword or filter combination.') }}</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="sl-footer">
                <div class="sl-footer-info">
                    @if ($datas->total() > 0)
                        {{ __('Showing') }} {{ $datas->firstItem() }} {{ __('to') }} {{ $datas->lastItem() }}
                        {{ __('of') }} {{ $datas->total() }} {{ __('results') }}
                    @else
                        {{ __('No data found') }}
                    @endif
                </div>
                <div>
                    @if (method_exists($datas, 'links'))
                        {{ $datas->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
