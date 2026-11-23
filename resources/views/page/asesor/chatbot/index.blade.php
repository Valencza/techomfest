@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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

        .sl-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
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

        .sl-btn-add:hover {
            background: #4138a3;
            color: #fff;
        }

        .sl-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            margin-bottom: 24px;
            padding: 24px;
        }

        /* Action Controls Layout */
        .sl-action-bar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        /* Search Form Customization */
        .sl-search-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sl-search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .sl-search-input {
            background: #fff;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 9px 40px 9px 14px;
            font-size: 14px;
            color: #16143a;
            width: 240px;
            transition: all .15s;
        }

        .sl-search-input:focus {
            outline: none;
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.15);
        }

        .sl-search-btn {
            position: absolute;
            right: 4px;
            background: none;
            border: none;
            color: #9d99c4;
            padding: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color .15s;
        }

        .sl-search-btn:hover {
            color: #534ab7;
        }

        /* Notifications Alert */
        .sl-alert {
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        .sl-alert-success { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
        .sl-alert-danger { background: #fff5f5; color: #e11d48; border-color: #ffe4e6; }

        /* Modernized Table Design */
        .sl-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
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

        .sl-profile-name {
            font-weight: 600;
            color: #16143a;
        }

        /* Prevents huge paragraphs from destroying layout */
        .sl-prompt-text {
            color: #6b68a8;
            font-size: 13.5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
        }

        /* Actions Button Utilities */
        .sl-btn-action-edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
            border-radius: 6px;
            padding: 5px 13px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .12s;
        }

        .sl-btn-action-edit:hover {
            background: #2563eb;
            color: #fff;
        }

        .sl-btn-action-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .12s;
        }

        .sl-btn-action-delete:hover {
            background: #e11d48;
            color: #fff;
        }

        .sl-empty-row {
            padding: 48px 24px;
            text-align: center;
            color: #9d99c4;
            font-style: italic;
        }

        /* Laravel Pagination Override Spacing */
        .sl-pagination-wrapper {
            margin-top: 4px;
        }
    </style>

    <div class="sl-root">

        <div class="sl-header">
            <div class="sl-title">{{ __("list prompt ai") }}</div>
            <a href="{{ route('asesor.chatconfiguration.add') }}" class="sl-btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                {{ __("Add Profile Prompt Chatbot") }}
            </a>
        </div>

        <div class="sl-card">

            {{-- ACTION CONTROLS & SEARCH BAR --}}
            <div class="sl-action-bar">
                <div class="sl-search-container">
                    <div class="sl-pagination-wrapper">
                        {{ $datas->withQueryString()->links() }}
                    </div>
                    <form action="" method="get" style="margin: 0;">
                        <div class="sl-search-wrapper">
                            <input type="search" name="q" class="sl-search-input" placeholder="{{ __("keyword") }}..." value="{{ request('q') }}">
                            <button class="sl-search-btn" type="submit">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- FLASH NOTIFICATIONS --}}
            @if (!empty(session('notif')))
                <div class="sl-alert sl-alert-success">{!! session('notif') !!}</div>
            @endif
            @if (!empty(session('error')))
                <div class="sl-alert sl-alert-danger">{!! session('error') !!}</div>
            @endif

            {{-- DATA PROMPT TABLE --}}
            <div class="table-responsive">
                <table class="sl-table">
                    <thead>
                        <tr>
                            <th width="8%">No</th>
                            <th width="22%">{{ __("Name Profile") }}</th>
                            <th width="52%">{{ __("Prompt") }}</th>
                            <th width="18%" class="text-center">{{ __("action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($getPrompts) && $getPrompts->count() > 0)
                            @foreach($getPrompts as $key => $prompt)
                                <tr>
                                    <td><span class="sl-no">{{ $key + 1 }}</span></td>
                                    <td><span class="sl-profile-name">{{ $prompt->nameProfile }}</span></td>
                                    <td>
                                        <div class="sl-prompt-text" title="{{ $prompt->prompt }}">
                                            {{ $prompt->prompt }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div style="display: inline-flex; gap: 8px; align-items: center;">
                                            <a href="{{ route('asesor.chatconfiguration.edit', $prompt->id) }}" class="sl-btn-action-edit">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                                {{ __("Edit") }}
                                            </a>
                                            <form action="{{ route('asesor.chatconfiguration.destroy', $prompt->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus prompt ini?');" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sl-btn-action-delete">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                        <polyline points="3 6 5 6 21 6"/>
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                        <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                                                    </svg>
                                                    {{ __("Delete") }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4">
                                    <div class="sl-empty-row">
                                        {{ __("Tidak ada data profile prompt chatbot ditemukan.") }}
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="{{ asset("assets/js/get_translation.js") }}"></script>
@endsection