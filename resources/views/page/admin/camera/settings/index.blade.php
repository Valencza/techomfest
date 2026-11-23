@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .cs-root {
            font-family: 'Inter', sans-serif;
        }

        .cs-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .cs-header-text {
            flex: 1;
            min-width: 200px;
        }

        .cs-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .cs-desc {
            font-size: 14px;
            color: #6b68a8;
            margin: 0;
        }

        .cs-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #3730a3;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 13.5px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .cs-alert svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .cs-notif {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        /* ===== Cards grid ===== */
        .cs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .cs-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .cs-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 14px 18px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
        }

        .cs-card-head-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .cs-card-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #ede9ff;
            color: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cs-card-type {
            font-size: 14.5px;
            font-weight: 700;
            color: #16143a;
        }

        .cs-card-no {
            font-size: 11px;
            font-weight: 700;
            color: #534ab7;
            background: #ede9ff;
            border-radius: 100px;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cs-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* ===== Unified metric row style (label+icon left, value right, note below) ===== */
        .cs-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .cs-item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .cs-item-label {
            font-size: 14px;
            font-weight: 600;
            color: #534ab7;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cs-item-label svg {
            flex-shrink: 0;
        }

        .cs-item-value {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
            white-space: nowrap;
        }

        .cs-item-note {
            font-size: 12.5px;
            color: #9d99c4;
            line-height: 1.4;
        }

        .cs-divider {
            height: 1px;
            background: #f0edfb;
            margin: 2px 0;
        }

        .cs-badge-yes {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
            background: #f0fdf4;
            color: #16a34a;
        }

        .cs-badge-no {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
            background: #f4f3fb;
            color: #9d99c4;
        }

        /* ===== Empty state ===== */
        .cs-empty {
            padding: 56px 24px;
            text-align: center;
            background: #fff;
            border: 1px dashed #d9d4f5;
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .cs-empty-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #ede9ff;
            color: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .cs-empty-title {
            font-size: 16px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 6px;
        }

        .cs-empty-sub {
            font-size: 14px;
            color: #9d99c4;
            margin-bottom: 20px;
        }

        .cs-btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s;
            white-space: nowrap;
        }

        .cs-btn-edit:hover {
            background: #3f36a0;
            color: #fff;
        }
    </style>

    <div class="cs-root">

        <div class="cs-header">
            <div class="cs-header-text">
                <div class="cs-title">{{ __('camera-setup.configuration') }}</div>
                <p class="cs-desc">{{ __('camera-setup.configuration description') }}</p>
            </div>
            <a href="{{ route('admin.camera.settings.edit') }}" class="cs-btn-edit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                </svg>
                {{ __('camera-setup.edit settings') }}
            </a>
        </div>

        @if (session('success'))
            <div class="cs-notif alert" role="alert">
                <span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" style="margin-right:6px;vertical-align:-2px">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {{ session('success') }}
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('close') }}"
                    style="filter:grayscale(1) opacity(.6)"></button>
            </div>
        @endif

        @php
            $metricNotes = [
                'interval_ms' => __('camera-setup.note interval ms'),
                'score_threshold' => __('camera-setup.note score threshold'),
                'min_confidence' => __('camera-setup.note min confidence'),
                'save_interval_ms' => __('camera-setup.note save interval ms'),
                'save_on_change_only' => __('camera-setup.note save on change only'),
                'max_retry' => __('camera-setup.note max retry'),
                'save_expression_image' => __('camera-setup.note save expression image'),
            ];
        @endphp

        <div class="cs-alert">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3730a3" stroke-width="2.2"
                stroke-linecap="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
            </svg>
            <span>{{ __('camera-setup.configuration info') }}</span>
        </div>

        @if ($datas->isEmpty())
            <div class="cs-empty">
                <div class="cs-empty-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                        <circle cx="12" cy="13" r="4" />
                        <line x1="2" y1="2" x2="22" y2="22" stroke="#d9d4f5" />
                    </svg>
                </div>
                <div class="cs-empty-title">{{ __('camera-setup.no data') }}</div>
                <div class="cs-empty-sub">{{ __('camera-setup.no data description') }}</div>
                <a href="{{ route('admin.camera.settings.edit') }}" class="cs-btn-edit">
                    {{ __('camera-setup.edit settings') }}
                </a>
            </div>
        @else
            <div class="cs-grid">
                @foreach ($datas as $data)
                    <div class="cs-card">
                        <div class="cs-card-head">
                            <div class="cs-card-head-left">
                                <span class="cs-card-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                        <circle cx="12" cy="13" r="4" />
                                    </svg>
                                </span>
                                <span class="cs-card-type">{{ __('camera-setup.configuration') }}
                                    #{{ $loop->iteration }}</span>
                            </div>
                            <span class="cs-card-no">{{ $loop->iteration }}</span>
                        </div>

                        <div class="cs-card-body">
                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.score threshold') }}
                                    </span>
                                    <span class="cs-item-value">{{ $data->score_threshold }}</span>
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['score_threshold'] }}</span>
                            </div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.min confidence') }}
                                    </span>
                                    <span class="cs-item-value">{{ $data->min_confidence }}</span>
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['min_confidence'] }}</span>
                            </div>

                            <div class="cs-divider"></div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.interval ms') }}
                                    </span>
                                    <span class="cs-item-value">{{ $data->interval_ms }} ms</span>
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['interval_ms'] }}</span>
                            </div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.save interval ms') }}
                                    </span>
                                    <span class="cs-item-value">{{ $data->save_interval_ms }} ms</span>
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['save_interval_ms'] }}</span>
                            </div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.save on change only') }}
                                    </span>
                                    @if ($data->save_on_change_only)
                                        <span class="cs-badge-yes">{{ __('yes') }}</span>
                                    @else
                                        <span class="cs-badge-no">{{ __('no') }}</span>
                                    @endif
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['save_on_change_only'] }}</span>
                            </div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.save expression image') }}
                                    </span>
                                    @if ($data->save_expression_image)
                                        <span class="cs-badge-yes">{{ __('yes') }}</span>
                                    @else
                                        <span class="cs-badge-no">{{ __('no') }}</span>
                                    @endif
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['save_expression_image'] }}</span>
                            </div>

                            <div class="cs-item">
                                <div class="cs-item-top">
                                    <span class="cs-item-label">
                                        {{ __('camera-setup.max retry') }}
                                    </span>
                                    <span class="cs-item-value">{{ $data->max_retry }}x</span>
                                </div>
                                <span class="cs-item-note">{{ $metricNotes['max_retry'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
