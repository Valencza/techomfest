@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .al-root {
            font-family: 'Inter', sans-serif;
        }

        .al-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .al-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .al-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
            white-space: nowrap;
        }

        .al-btn-add:hover {
            background: #3f36a0;
            color: #fff;
        }

        .al-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .al-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 22px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .al-count-badge {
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

        .al-count-badge strong {
            font-size: 14px;
            font-weight: 800;
        }

        .al-search {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            overflow: hidden;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
        }

        .al-search:focus-within {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .al-search input {
            border: none;
            outline: none;
            background: transparent;
            padding: 9px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            width: 220px;
        }

        .al-search input::placeholder {
            color: #c0bce0;
        }

        .al-search button {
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

        .al-search button:hover {
            background: #f0edfb;
            color: #534ab7;
        }

        .al-notif {
            margin: 12px 22px 0;
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .al-table {
            width: 100%;
            border-collapse: collapse;
        }

        .al-table thead tr {
            border-bottom: 1px solid #f0edfb;
        }

        .al-table thead th {
            padding: 9px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            background: #faf9ff;
            white-space: nowrap;
        }

        .al-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .al-table tbody tr:last-child {
            border-bottom: none;
        }

        .al-table tbody tr:hover {
            background: #faf9ff;
        }

        .al-table tbody td {
            padding: 7px 22px;
            font-size: 14px;
            color: #16143a;
            vertical-align: middle;
        }

        .al-no {
            font-size: 13px;
            font-weight: 600;
            color: #ccc8e8;
        }

        .al-material-name {
            font-weight: 600;
            font-size: 14px;
            color: #16143a;
        }

        .al-material-type {
            font-size: 12px;
            color: #9d99c4;
            font-weight: 500;
            margin-top: 2px;
        }

        .al-claim {
            font-size: 14px;
            color: #3d3a6b;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Format badges */
        .al-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .al-badge-default {
            background: #ede9ff;
            color: #534ab7;
        }

        .al-badge-normal {
            background: #e0f2fe;
            color: #0369a1;
        }

        .al-badge-ideal {
            background: #dcfce7;
            color: #15803d;
        }

        .al-badge-unknown {
            background: #f3f4f6;
            color: #6b7280;
        }

        /* Status badges */
        .al-badge-tambahan {
            background: #fef9c3;
            color: #a16207;
        }

        .al-badge-reguler {
            background: #f3f4f6;
            color: #6b7280;
        }

        .al-actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .al-btn-edit,
        .al-btn-del,
        .al-btn-toggle {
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
            border: 1.5px solid transparent;
        }

        .al-btn-edit {
            border-color: #22c55e;
            color: #16a34a;
            background: #f0fdf4;
        }

        .al-btn-edit:hover {
            background: #16a34a;
            color: #fff;
            border-color: #16a34a;
        }

        .al-btn-del {
            border-color: #fca5a5;
            color: #dc2626;
            background: #fef2f2;
        }

        .al-btn-del:hover {
            background: #dc2626;
            color: #fff;
            border-color: #dc2626;
        }

        .al-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 22px;
            border-top: 1px solid #f0edfb;
            background: #faf9ff;
            flex-wrap: wrap;
            gap: 8px;
        }

        .al-footer-info {
            font-size: 13px;
            color: #9d99c4;
        }

        .al-footer .pagination {
            margin: 0;
            gap: 4px;
            display: flex;
            flex-wrap: wrap;
        }

        .al-footer .page-link {
            border-radius: 7px !important;
            border: 1.5px solid #e2dff5 !important;
            color: #9d99c4 !important;
            font-size: 13px;
            font-weight: 500;
            padding: 5px 12px;
            background: #fff !important;
        }

        .al-footer .page-link:hover {
            border-color: #534ab7 !important;
            color: #534ab7 !important;
            background: #f0edfb !important;
        }

        .al-footer .page-item.active .page-link {
            background: #534ab7 !important;
            border-color: #534ab7 !important;
            color: #fff !important;
        }

        .al-footer .page-item.disabled .page-link {
            opacity: .4;
        }

        .al-empty {
            padding: 52px 24px;
            text-align: center;
        }

        .al-empty-icon {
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

        .al-empty-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 5px;
        }

        .al-empty-sub {
            font-size: 14px;
            color: #9d99c4;
        }

        .al-btn-toggle {
            border: 1px solid #f0ad4e;
            color: #f0ad4e;
        }

        .al-btn-toggle:hover {
            background: #f0ad4e;
            color: #fff;
        }
    </style>

    <div class="al-root">

        <div class="al-header">
            <div class="al-title">{{ __('list argument') }}</div>
            <a href="{{ route('admin.soal.add') }}" class="al-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                    stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                {{ __('add argument') }}
            </a>
        </div>

        <div class="al-card">

            <div class="al-toolbar">
                <div class="al-count-badge">
                    <strong>{{ $datas->total() }}</strong>&nbsp;{{ __('list argument') }}
                </div>
                <form action="" method="get" style="display:flex">
                    <div class="al-search">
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

            @if (!empty(session('notif')))
                <div class="al-notif">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {!! session('notif') !!}
                </div>
            @endif

            <div class="table-responsive">
                <table class="al-table">
                    <thead>
                        <tr>
                            <th width="4%">No</th>
                            <th width="16%">{{ __('material') }}</th>
                            <th>{{ __('argument') }}</th>
                            <th width="10%">Format</th>
                            <th width="10%">Status</th>
                            <th width="15%" style="text-align:right">{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = $datas->firstItem(); @endphp

                        @forelse ($datas as $item)
                            @php
                                $formatMap = [
                                    'default' => ['label' => 'Default', 'class' => 'al-badge-default'],
                                    'normal' => ['label' => 'Normal', 'class' => 'al-badge-normal'],
                                    'ideal' => ['label' => 'Ideal', 'class' => 'al-badge-ideal'],
                                ];
                                $fmt = $formatMap[$item->format_type ?? 'default'] ?? [
                                    'label' => 'Unknown',
                                    'class' => 'al-badge-unknown',
                                ];
                            @endphp
                            <tr>
                                <td><span class="al-no">{{ $no }}</span></td>
                                <td>
                                    <div class="al-material-name">{{ $item->name }}</div>
                                    <div class="al-material-type">
                                        {{ ucwords(str_replace('_', ' ', $item->type_challenge)) }}</div>
                                </td>
                                <td>
                                    <span class="al-claim">{{ $item->claim }}</span>
                                </td>
                                <td>
                                    <span class="al-badge {{ $fmt['class'] }}">{{ $fmt['label'] }}</span>
                                </td>
                                <td>
                                    @if ($item->is_additional_question ?? false)
                                        <span class="al-badge al-badge-tambahan">Tambahan</span>
                                    @else
                                        <span class="al-badge al-badge-reguler">Reguler</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="al-actions" style="justify-content:flex-end">

                                        <!-- EDIT -->
                                        <a href="{{ URL::to('admin/soal/edit/' . $item->id) }}" class="al-btn-edit">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                            {{ __('edit') }}
                                        </a>

                                        <!-- TOGGLE ACTIVE -->
                                        <form action="{{ route('admin.soal.toggleActive', $item->id) }}" method="POST"
                                            class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="al-btn-toggle"
                                                onclick="return confirm('{{ $item->deleted_at ? 'Aktifkan kembali argumen ini?' : 'Nonaktifkan (soft delete) argumen ini?' }}');">

                                                @if ($item->deleted_at)
                                                    <!-- ICON ACTIVE -->
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.5">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                    Active
                                                @else
                                                    <!-- ICON NONACTIVE -->
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.5">
                                                        <line x1="18" y1="6" x2="6"
                                                            y2="18" />
                                                        <line x1="6" y1="6" x2="18"
                                                            y2="18" />
                                                    </svg>
                                                    Nonactive
                                                @endif

                                            </button>
                                        </form>

                                        <!-- DELETE -->
                                        <a href="{{ URL::to('admin/soal/remove/' . $item->id) }}" class="al-btn-del"
                                            onclick="return confirm('{{ __('yakin') }}..?');">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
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

                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="al-empty">
                                        <div class="al-empty-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                            </svg>
                                        </div>
                                        <div class="al-empty-title">No arguments found</div>
                                        <div class="al-empty-sub">Try a different keyword or add a new argument.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="al-footer">
                <div class="al-footer-info">
                    Showing {{ $datas->firstItem() }}–{{ $datas->lastItem() }} of {{ $datas->total() }} arguments
                </div>
                {{ $datas->withQueryString()->links('pagination::bootstrap-4') }}
            </div>

        </div>
    </div>
@endsection
