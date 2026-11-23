@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ep-root {
            font-family: 'Inter', sans-serif;
        }

        .ep-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .ep-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .ep-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
            white-space: nowrap;
        }

        .ep-btn-add:hover {
            background: #3f36a0;
            color: #fff;
        }

        .ep-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .ep-class-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px 8px;
            border-top: 1px solid #f0edfb;
        }

        .ep-class-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ede9ff;
            border-radius: 100px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #534ab7;
        }

        .ep-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ep-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .ep-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .ep-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .ep-table tbody tr:last-child {
            border-bottom: none;
        }

        .ep-table tbody tr:hover {
            background: #faf9ff;
        }

        .ep-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .ep-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .ep-name {
            font-weight: 600;
            font-size: 14px;
            color: #16143a;
        }

        .ep-type-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            background: #ede9ff;
            color: #534ab7;
        }

        .ep-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        .ep-status-done {
            background: #dcfce7;
            color: #15803d;
        }

        .ep-status-ongoing {
            background: #fef9c3;
            color: #a16207;
        }

        .ep-status-new {
            background: #e0f2fe;
            color: #0369a1;
        }

        .ep-actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .ep-btn-action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
            border: 1.5px solid transparent;
        }

        .ep-btn-nilai {
            border-color: #fcd34d;
            color: #b45309;
            background: #fefce8;
        }

        .ep-btn-nilai:hover {
            background: #f59e0b;
            color: #fff;
            border-color: #f59e0b;
        }

        .ep-btn-log {
            border-color: #93c5fd;
            color: #1d4ed8;
            background: #eff6ff;
        }

        .ep-btn-log:hover {
            background: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }

        .ep-btn-expression {
            border-color: #c4bef0;
            color: #534ab7;
            background: #f0edfb;
        }

        .ep-btn-expression:hover {
            background: #534ab7;
            color: #fff;
            border-color: #534ab7;
        }

        .ep-empty {
            padding: 52px 24px;
            text-align: center;
        }

        .ep-empty-icon {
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

        .ep-empty-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 5px;
        }

        .ep-empty-sub {
            font-size: 14px;
            color: #9d99c4;
        }

        .ep-btn-del {
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .ep-btn-del:hover {
            background: #dc3545;
            color: #fff;
        }
    </style>

    <div class="ep-root">

        <div class="ep-header">
            <div class="ep-title">{{ __('siswa group experiment') }}</div>
            <a href="{{ route('admin.ujian.peserta.add', $data->id) }}" class="ep-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                    stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                {{ __('add siswa') }}
            </a>
        </div>

        <div class="ep-card">

            @include('page.admin.ujian.sub_menu')

            {{-- Participant list --}}
            @if ($dataPesertas->isNotEmpty())
                @foreach ($dataPesertas as $level => $pesertasPerLevel)
                    <div class="ep-class-header">
                        <span class="ep-class-pill">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                            </svg>
                            {{ __('kelas') }} {{ $level }}
                        </span>
                        <span style="font-size:12px; color:#c4bef0; font-weight:500;">
                            {{ count($pesertasPerLevel) }} {{ __('siswa') }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="ep-table">
                            <thead>
                                <tr>
                                    <th width="4%">No</th>
                                    <th>{{ __('nama') }}</th>
                                    <th width="14%">{{ __('type') }}</th>
                                    <th width="18%">{{ __('status') }}</th>
                                    <th width="22%" style="text-align:right">{{ __('action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($pesertasPerLevel as $item)
                                    <tr>
                                        <td><span class="ep-no">{{ $no }}</span></td>
                                        <td><span class="ep-name">{{ $item->nama_peserta }}</span></td>
                                        <td>
                                            @php
                                                $typeLabel = match ($item->type_ujian) {
                                                    'scratch' => 'SCRATCH 1',
                                                    'scratch1' => 'SCRATCH 2',
                                                    'viat_map' => 'VIAT MAP',
                                                    'battle_exam' => 'BATTLE EXAM',
                                                    'scratch3' => 'SUMMARIZATION',
                                                    default => '-',
                                                };
                                            @endphp
                                            @if ($typeLabel !== '-')
                                                <span class="ep-type-badge">{{ $typeLabel }}</span>
                                            @else
                                                <span style="color:#c4bef0">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status == 0 && $item->last_activity != null)
                                                <span class="ep-status ep-status-done">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                    {{ __('pernah dikerjakan') }}
                                                </span>
                                            @elseif ($item->status == 0)
                                                <span class="ep-status ep-status-new">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                                        <circle cx="12" cy="12" r="10" />
                                                    </svg>
                                                    {{ __('belum dikerjakan') }}
                                                </span>
                                            @elseif ($item->status == 1)
                                                <span class="ep-status ep-status-ongoing">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <polyline points="12 6 12 12 16 14" />
                                                    </svg>
                                                    {{ __('sedang dikerjakan') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="ep-actions" style="justify-content:flex-end">
                                                @if ($item->type_ujian != 'viat_map')
                                                    @if ($item->status != 2 && $item->type_ujian == 'scratch')
                                                        <a href="{{ route('admin.ujian.peserta.nilai', [$data->id, $item->id]) }}"
                                                            class="ep-btn-action ep-btn-nilai">
                                                            <svg width="11" height="11" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2.5"
                                                                stroke-linecap="round">
                                                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                                            </svg>
                                                            {{ __('nilai') }}
                                                        </a>
                                                    @elseif ($item->status != 2 && $item->type_ujian == 'scratch1')
                                                        <a href="{{ route('admin.ujian.peserta.nilai.scratch2', [$data->id, $item->id]) }}"
                                                            class="ep-btn-action ep-btn-nilai">
                                                            <svg width="11" height="11" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2.5"
                                                                stroke-linecap="round">
                                                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                                            </svg>
                                                            {{ __('nilai') }}
                                                        </a>
                                                    @elseif ($item->status != 2 && $item->type_ujian == 'scratch3')
                                                        <a href="{{ route('admin.ujian.peserta.nilai.summary', [$data->id, $item->id]) }}"
                                                            class="ep-btn-action ep-btn-nilai">
                                                            <svg width="11" height="11" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2.5"
                                                                stroke-linecap="round">
                                                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                                            </svg>
                                                            {{ __('nilai') }}
                                                        </a>
                                                    @endif
                                                @endif

                                                @if ($item->type_ujian == 'viat_map')
                                                    <a href="{{ route('admin.ujian.peserta.logChat', [$data->id, $item->id, 1]) }}"
                                                        class="ep-btn-action ep-btn-log allow-open"
                                                        onclick="checkStatus(event)" data-status="{{ $item->status }}"
                                                        data-last-activity="{{ $item->last_activity }}">
                                                        <svg width="11" height="11" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2.5"
                                                            stroke-linecap="round">
                                                            <path
                                                                d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                                        </svg>
                                                        {{ __('Log Chat') }}
                                                    </a>
                                                @endif

                                                <a href="{{ route('admin.ujian.peserta.logExpression', [$data->id, $item->id]) }}"
                                                    class="ep-btn-action ep-btn-expression allow-open">
                                                    <svg width="11" height="11" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.5"
                                                        stroke-linecap="round">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                                        <line x1="9" y1="9" x2="9.01"
                                                            y2="9" />
                                                        <line x1="15" y1="9" x2="15.01"
                                                            y2="9" />
                                                    </svg>
                                                    {{ __('Log Expression') }}
                                                </a>
                                                <a href="{{ route('admin.ujian.peserta.remove', [$data->id, $item->id]) }}"
                                                    class="ep-btn-action ep-btn-del"
                                                    onclick="return confirm('{{ __('yakin') }}?')">

                                                    <svg width="11" height="11" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.5">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        <path d="M10 11v6M14 11v6M9 6V4h6v2" />
                                                    </svg>

                                                    {{ __('delete') }}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @php $no++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @else
                <div class="ep-empty">
                    <div class="ep-empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                    </div>
                    <div class="ep-empty-title">No participants yet</div>
                    <div class="ep-empty-sub">Add a student to this experiment group.</div>
                </div>
            @endif

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function checkStatus(event) {
            const status = event.currentTarget.getAttribute('data-status');
            const lastActivity = event.currentTarget.getAttribute('data-last-activity');
            if ((status == 0 || status === "0") && !lastActivity) {
                event.preventDefault();
                alert('{{ __('Peserta belum mengerjakan soal') }}');
            } else if (status == 1 || status === "1") {
                event.preventDefault();
                alert('{{ __('Peserta sedang mengerjakan soal') }}');
            }
        }
    </script>
@endpush
