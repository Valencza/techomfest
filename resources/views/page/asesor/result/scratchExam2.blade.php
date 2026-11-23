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
            gap: 10px;
            padding: 14px 22px;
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

        .sl-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
        }

        .sl-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .sl-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 9px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 220px;
        }

        .sl-search input::placeholder {
            color: #c0bce0;
        }

        .sl-search button {
            border: none;
            background: transparent;
            padding: 9px 12px;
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
            margin: 12px 22px 0;
            padding: 11px 14px;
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

        .sl-class-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 22px 10px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #534ab7;
            background: #faf9ff;
            border-top: 1px solid #f0edfb;
        }

        .sl-class-header:first-of-type {
            border-top: none;
        }

        .sl-class-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ede9ff;
            border-radius: 100px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #534ab7;
            letter-spacing: .05em;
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

        .sl-email {
            font-size: 15px;
            color: #6b68a8;
        }

        .sl-exam-title {
            font-size: 15px;
            color: #16143a;
            font-weight: 500;
        }

        .sl-session-text {
            font-size: 14px;
            color: #9d99c4;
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

        .sl-actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .sl-btn-log {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
            cursor: pointer;
            border: 1.5px solid #22c55e;
            color: #16a34a;
            background: #f0fdf4;
        }

        .sl-btn-log:hover {
            background: #16a34a;
            color: #fff;
            border-color: #16a34a;
        }

        .sl-empty {
            padding: 52px 24px;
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
            <div class="sl-title">{{ __('list result test') }} Scratch II</div>
        </div>

        <div class="sl-card">

            <div class="sl-toolbar">
                <div class="sl-count-badge">
                    <strong>{{ method_exists($datas, 'total') ? $datas->total() : $datas->count() }}</strong>&nbsp;{{ __('Total Hasil') }}
                </div>
                <form action="" method="get" style="display:flex; margin: 0;">
                    <div class="sl-search">
                        <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                        <button type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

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

            @php
                $classes = $datas->pluck('level')->unique();
            @endphp

            @forelse ($classes as $class)
                <div class="sl-class-header">
                    <span class="sl-class-pill">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        {{ __('kelas') }} {{ $class }}
                    </span>
                    <span style="font-size:12px; color:#c4bef0; font-weight:500; text-transform:none; letter-spacing:0;">
                        {{ $datas->where('level', $class)->count() }} {{ __('Records') }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="sl-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>{{ __('nama') }}</th>
                                <th width="22%">Email</th>
                                <th width="25%">{{ __('exam title') }}</th>
                                <th width="12%">{{ __('session') }}</th>
                                <th width="12%">{{ __('score') }}</th>
                                <th width="10%" style="text-align:right">{{ __('action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $no = method_exists($datas, 'firstItem') ? $datas->firstItem() : 1; 
                            @endphp
                            @foreach ($datas->where('level', $class) as $item)
                                <tr>
                                    <td><span class="sl-no">{{ $no }}</span></td>
                                    <td><span class="sl-student-name">{{ $item->nama }}</span></td>
                                    <td><span class="sl-email">{{ $item->email }}</span></td>
                                    <td><span class="sl-exam-title">{{ $item->nama_ujian }}</span></td>
                                    <td><span class="sl-session-text">{{ $item->session }}</span></td>
                                    <td><span class="sl-badge-score">{{ $item->avg }}</span></td>
                                    <td>
                                        <div class="sl-actions" style="justify-content:flex-end">
                                            <a href="{{ URL::to('asesor/result/log/' . $item->type_ujian . '/' . $item->id_ujian_peserta) }}" class="sl-btn-log">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <polyline points="14 2 14 8 20 8"></polyline>
                                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                                    <polyline points="10 9 9 9 8 9"></polyline>
                                                </svg>
                                                Log
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @empty
                <div class="sl-empty">
                    <div class="sl-empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <div class="sl-empty-title">{{ __('No test results found') }}</div>
                    <div class="sl-empty-sub">{{ __('Try a different keyword or check back later.') }}</div>
                </div>
            @endforelse

            {{-- Footer Pagination --}}
            <div class="sl-footer">
                <div class="sl-footer-info">
                    {{ __('Showing') }} {{ $datas->count() }} {{ __('results') }}
                </div>
                @if (method_exists($datas, 'links'))
                    {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
                @endif
            </div>

        </div>
    </div>
@endsection