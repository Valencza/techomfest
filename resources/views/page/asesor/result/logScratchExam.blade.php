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
            padding: 24px;
        }

        .sl-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .sl-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .sl-student-email {
            font-weight: 600;
            color: #16143a;
        }

        /* Action Counters Badge */
        .sl-counter-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            border-radius: 8px;
            padding: 4px 12px;
            min-width: 45px;
        }

        .sl-badge-claim { background: #fff1f2; color: #e11d48; border: 1px solid #ffe4e6; }
        .sl-badge-ground { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .sl-badge-warrant { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }

        .sl-meta-text {
            font-size: 13px;
            color: #6b68a8;
            font-weight: 500;
        }

        .sl-empty {
            padding: 56px 24px;
            text-align: center;
        }

        /* Back Navigation Button */
        .sl-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #534ab7;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            cursor: pointer;
        }

        .sl-btn-back:hover {
            background: #f4f3ff;
            border-color: #534ab7;
            color: #534ab7;
        }
    </style>

    @php
        $isScratch2 = explode('.', $menu_aktif)[2] === 'scratch2';
    @endphp

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">
                Data Log Scratch {{ $isScratch2 ? 'II' : 'I' }}
            </div>
        </div>

        <div class="sl-card">
            <div class="table-responsive">
                <table class="sl-table">
                    <thead>
                        <tr>
                            <th width="8%">No</th>
                            <th>{{ __("nama") }}</th>
                            @if ($isScratch2)
                                <th width="12%">{{ __("claim action") }}</th>
                            @endif
                            <th width="14%">{{ __("ground action") }}</th>
                            <th width="14%">{{ __("warrant action") }}</th>
                            <th width="12%">{{ __("duration") }}</th>
                            <th width="18%">{{ __("end date") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataLog as $index => $data)
                            <tr>
                                <td><span class="sl-no">{{ $index + 1 }}</span></td>
                                <td><span class="sl-student-email">{{ $data->email }}</span></td>
                                @if ($isScratch2)
                                    <td>
                                        <span class="sl-counter-badge sl-badge-claim">
                                            {{ $data->claim_count }}
                                        </span>
                                    </td>
                                @endif
                                <td>
                                    <span class="sl-counter-badge sl-badge-ground">
                                        {{ $data->ground_count }}
                                    </span>
                                </td>
                                <td>
                                    <span class="sl-counter-badge sl-badge-warrant">
                                        {{ $data->warrant_count }}
                                    </span>
                                </td>
                                <td>
                                    <span class="sl-meta-text" style="color: #16143a; font-weight: 600;">
                                        {{ \Carbon\Carbon::createFromTimestamp($data->totalTime)->format('H:i:s') }}
                                    </span>
                                </td>
                                <td><span class="sl-meta-text">{{ $data->end_time }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isScratch2 ? 7 : 6 }}">
                                    <div class="sl-empty">
                                        <div style="width: 44px; height: 44px; margin: 0 auto 12px; background: #f4f3ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #534ab7;">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                                            </svg>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 4px;">{{ __("no data found") }}</div>
                                        <div style="font-size: 13px; color: #9d99c4;">Belum ada aktivitas log pengerjaan yang terekam pada sesi ini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 8px;">
                <a href="javascript:history.back()" class="sl-btn-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    {{ __("back") }}
                </a>
            </div>
        </div>

    </div>
@endsection