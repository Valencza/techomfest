@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .lrt-root { font-family: 'Inter', sans-serif; }

    .lrt-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .lrt-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .lrt-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .lrt-toolbar {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }

    .lrt-count-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; border-radius: 100px;
        padding: 6px 14px; font-size: 13px;
        font-weight: 600; color: #534ab7;
    }
    .lrt-count-badge strong { font-size: 14px; font-weight: 800; }

    .lrt-search {
        display: flex; align-items: center;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        overflow: hidden; background: #fff;
        transition: border-color .18s, box-shadow .18s;
    }
    .lrt-search:focus-within {
        border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }
    .lrt-search input {
        border: none; outline: none; background: transparent;
        padding: 9px 14px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a; width: 220px;
    }
    .lrt-search input::placeholder { color: #c0bce0; }
    .lrt-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .lrt-search button:hover { background: #f0edfb; color: #534ab7; }

    .lrt-notif {
        margin: 12px 22px 0; padding: 11px 14px;
        border-radius: 9px; font-size: 14px; font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
    }

    .lrt-class-title {
        font-size: 15px; font-weight: 700; color: #534ab7;
        padding: 18px 22px 10px; margin: 0;
        display: flex; align-items: center; gap: 8px;
        background: #fff;
    }
    .lrt-class-title::before {
        content: ''; display: inline-block; width: 4px; height: 16px;
        background: #534ab7; border-radius: 2px;
    }

    .lrt-table { width: 100%; border-collapse: collapse; }
    .lrt-table thead tr { border-bottom: 1px solid #f0edfb; }
    .lrt-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .lrt-table tbody tr {
        border-bottom: 1px solid #f7f5fd; transition: background .12s;
    }
    .lrt-table tbody tr:last-child { border-bottom: none; }
    .lrt-table tbody tr:hover { background: #faf9ff; }
    .lrt-table tbody td {
        padding: 7px 22px; font-size: 14px;
        color: #16143a; vertical-align: middle;
    }

    .lrt-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }
    .lrt-name { font-weight: 600; color: #16143a; }
    .lrt-email { color: #6b6699; font-size: 13.5px; }
    
    .lrt-badge-lesson {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 6px; padding: 4px 10px;
        font-size: 12.5px; font-weight: 600;
    }

    .lrt-footer {
        display: flex; align-items: center;
        justify-content: center; padding: 16px 22px;
        border-top: 1px solid #f0edfb; background: #faf9ff;
    }
    .lrt-footer .pagination { margin: 0; gap: 4px; display: flex; flex-wrap: wrap; list-style: none; padding: 0; }
    .lrt-footer .page-link {
        border-radius: 7px !important; border: 1.5px solid #e2dff5 !important;
        color: #9d99c4 !important; font-size: 13px; font-weight: 500;
        padding: 5px 12px; background: #fff !important; text-decoration: none;
    }
    .lrt-footer .page-link:hover {
        border-color: #534ab7 !important; color: #534ab7 !important;
        background: #f0edfb !important;
    }
    .lrt-footer .page-item.active .page-link {
        background: #534ab7 !important; border-color: #534ab7 !important; color: #fff !important;
    }
    .lrt-footer .page-item.disabled .page-link { opacity: .4; pointer-events: none; }
</style>

<div class="lrt-root">

    <div class="lrt-header">
        <div class="lrt-title">{{ __("list result test") }} Viat Map</div>
    </div>

    <div class="lrt-card">

        <div class="lrt-toolbar">
            <div class="lrt-count-badge">
                <strong>{{ $datas->total() }}</strong>&nbsp;{{ __('Total Hasil') }}
            </div>
            <form action="" method="get" style="display:flex; margin: 0;">
                <div class="lrt-search">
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
            <div class="lrt-notif">
                {!! session('notif') !!}
            </div>
        @endif

        @php
            $classes = $datas->pluck('kelas')->unique();
        @endphp

        @foreach ($classes as $i => $class)
            <h5 class="lrt-class-title">{{ __("kelas") }} {{ $class }}</h5>
            
            <div class="table-responsive">
                <table class="lrt-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">{{ __("nama") }}</th>
                            <th width="25%">Email</th>
                            <th width="20%">{{ __("lesson") }}</th>
                            <th width="12%">{{ __("time") }}</th>
                            <th width="13%">{{ __("date") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = $datas->firstItem(); @endphp
                        @foreach ($datas->where('kelas', $class) as $index => $item)
                            <tr>
                                <td><span class="lrt-no">{{ $no }}</span></td>
                                <td><span class="lrt-name">{{ $item->nama }}</span></td>
                                <td><span class="lrt-email">{{ $item->email }}</span></td>
                                <td><span class="lrt-badge-lesson">{{ $item->lesson }}</span></td>
                                <td>{{ \Carbon\Carbon::createFromTimestamp($item->waktu)->format('H:i:s') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_date)->format('Y-m-d') }}</td>
                            </tr>
                            @php $no++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        <div class="lrt-footer">
            {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
        </div>

    </div>
</div>
@endsection