@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ce-root {
            font-family: 'Inter', sans-serif;
        }

        .ce-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .ce-header-text {
            flex: 1;
            min-width: 200px;
        }

        .ce-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .ce-desc {
            font-size: 14px;
            color: #6b68a8;
            margin: 0;
        }

        .ce-btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #fff;
            color: #534ab7;
            border: 1.5px solid #c4bef0;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }

        .ce-btn-back:hover {
            background: #ede9ff;
            border-color: #534ab7;
            color: #3f36a0;
        }

        .ce-alert {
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

        .ce-alert svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .ce-alert-title {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .ce-alert-danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13.5px;
        }

        .ce-alert-danger ul {
            margin: 8px 0 0;
            padding-left: 18px;
        }

        .ce-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            overflow: hidden;
            margin-bottom: 18px;
            transition: box-shadow .2s;
        }

        .ce-card:hover {
            box-shadow: 0 4px 16px rgba(83, 74, 183, .11);
        }

        .ce-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 20px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            flex-wrap: wrap;
        }

        .ce-card-head-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .ce-card-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #ede9ff;
            color: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ce-card-type {
            font-size: 14.5px;
            font-weight: 700;
            color: #16143a;
        }

        .ce-card-badge {
            font-size: 11.5px;
            font-weight: 700;
            color: #534ab7;
            background: #ede9ff;
            border-radius: 100px;
            padding: 4px 12px;
            flex-shrink: 0;
        }

        .ce-card-body {
            padding: 20px;
        }

        .ce-fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .ce-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #534ab7;
            margin-bottom: 6px;
        }

        .ce-field .form-control {
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            padding: 8px 12px;
            height: auto;
            transition: border-color .18s, box-shadow .18s;
        }

        .ce-field .form-control:focus {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .ce-field .input-group-text {
            background: #faf9ff;
            border: 1.5px solid #e2dff5;
            border-left: none;
            color: #9d99c4;
            font-size: 13px;
            font-weight: 600;
            border-radius: 0 9px 9px 0;
        }

        .ce-field .form-control:not(:last-child) {
            border-radius: 9px 0 0 9px;
        }

        .ce-field-note {
            display: block;
            font-size: 11.5px;
            color: #c0bce0;
            margin-top: 5px;
            line-height: 1.35;
        }

        .ce-toggle-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            border: 1.5px solid #e2dff5;
            border-radius: 12px;
            padding: 13px 16px;
            background: #faf9ff;
        }

        .ce-toggle-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ce-toggle-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #ede9ff;
            color: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ce-toggle-label {
            font-size: 14px;
            font-weight: 600;
            color: #16143a;
        }

        .ce-toggle-desc {
            font-size: 12.5px;
            color: #534ab7;
        }

        .ce-toggle-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .ce-badge-active {
            display: inline-flex;
            align-items: center;
            padding: 3px 12px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 700;
            background: #f0fdf4;
            color: #16a34a;
            white-space: nowrap;
        }

        .ce-badge-inactive {
            display: inline-flex;
            align-items: center;
            padding: 3px 12px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 700;
            background: #f4f3fb;
            color: #9d99c4;
            white-space: nowrap;
        }

        .ce-switch {
            position: relative;
            display: inline-block;
            width: 42px;
            height: 24px;
            flex-shrink: 0;
        }

        .ce-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .ce-switch-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: #e2dff5;
            border-radius: 100px;
            transition: .2s;
        }

        .ce-switch-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            top: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .15);
        }

        .ce-switch input:checked+.ce-switch-slider {
            background: #534ab7;
        }

        .ce-switch input:checked+.ce-switch-slider:before {
            transform: translateX(18px);
        }

        .ce-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 6px;
        }

        .ce-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #fff;
            color: #9d99c4;
            border: 1.5px solid #e2dff5;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }

        .ce-btn-cancel:hover {
            background: #f0edfb;
            border-color: #c4bef0;
            color: #534ab7;
        }

        .ce-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .ce-btn-save:hover {
            background: #3f36a0;
            color: #fff;
        }

        /* ===== Mobile (<=576px) ===== */
        /* ===== Mobile (<=576px) ===== */
        @media (max-width: 576px) {
            .ce-title {
                font-size: 21px;
            }

            .ce-header {
                gap: 14px;
            }

            .ce-btn-back {
                width: 100%;
            }

            .ce-card-head {
                padding: 12px 16px;
            }

            .ce-card-body {
                padding: 16px;
            }

            .ce-fields {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .ce-field .input-group {
                flex-wrap: nowrap;
            }

            .ce-toggle-bar {
                align-items: stretch;
            }

            .ce-toggle-left {
                flex: 1 1 100%;
            }

            .ce-toggle-right {
                flex: 1 1 100%;
                justify-content: space-between;
            }

            .ce-actions {
                flex-direction: column-reverse;
            }

            .ce-btn-cancel,
            .ce-btn-save {
                width: 100%;
            }
        }
    </style>

    <div class="ce-root">
        <div class="ce-header">
            <div class="ce-header-text">
                <div class="ce-title">{{ __('camera-setup.edit') }}</div>
                <p class="ce-desc">{{ __('camera-setup.edit subtitle') }}</p>
            </div>
            {{-- <a href="{{ route('admin.camera.settings.index') }}" class="ce-btn-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                {{ __('back') }}
            </a> --}}
        </div>

        <div class="ce-alert">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3730a3" stroke-width="2.2"
                stroke-linecap="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
            </svg>
            <div>
                <div class="ce-alert-title">{{ __('camera-setup.setting note') }}</div>
                <span>{{ __('camera-setup.edit info') }}</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="ce-alert-danger">
                <strong>{{ __('camera-setup.error occurred') }}</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.camera.settings.update') }}" method="POST">
            @csrf

            @foreach ($datas as $data)
                @php
                    $saveOn = old('camera.' . $data->id . '.save_on_change_only', $data->save_on_change_only);
                    $saveImage = old('camera.' . $data->id . '.save_expression_image', $data->save_expression_image);
                @endphp

                <div class="ce-card">
                    <div class="ce-card-head">
                        <div class="ce-card-head-left">
                            <span class="ce-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg>
                            </span>
                            <div class="ce-card-type">{{ __('camera-setup.configuration') }} #{{ $loop->iteration }}</div>
                        </div>
                        <span class="ce-card-badge">#{{ $loop->iteration }}</span>
                    </div>

                    <div class="ce-card-body">
                        <input type="hidden" name="camera[{{ $data->id }}][id]" value="{{ $data->id }}">
                        <div class="ce-fields">
                            <div class="ce-field">
                                <label>{{ __('camera-setup.interval detection') }}</label>
                                <div class="input-group">
                                    <input type="number" name="camera[{{ $data->id }}][interval_ms]"
                                        class="form-control"
                                        value="{{ old('camera.' . $data->id . '.interval_ms', $data->interval_ms) }}"
                                        min="100" required>
                                    <span class="input-group-text">ms</span>
                                </div>
                                <span class="ce-field-note">{{ __('camera-setup.interval detection note') }}</span>
                            </div>
                            <div class="ce-field">
                                <label>{{ __('camera-setup.score threshold') }}</label>
                                <input type="number" name="camera[{{ $data->id }}][score_threshold]"
                                    class="form-control"
                                    value="{{ old('camera.' . $data->id . '.score_threshold', $data->score_threshold) }}"
                                    min="0" max="1" step="0.01" required>
                                <span class="ce-field-note">{{ __('camera-setup.score threshold note') }}</span>
                            </div>
                            <div class="ce-field">
                                <label>{{ __('camera-setup.min confidence') }}</label>
                                <input type="number" name="camera[{{ $data->id }}][min_confidence]"
                                    class="form-control"
                                    value="{{ old('camera.' . $data->id . '.min_confidence', $data->min_confidence) }}"
                                    min="0" max="1" step="0.01" required>
                                <span class="ce-field-note">{{ __('camera-setup.min confidence note') }}</span>
                            </div>
                            <div class="ce-field">
                                <label>{{ __('camera-setup.save interval') }}</label>
                                <div class="input-group">
                                    <input type="number" name="camera[{{ $data->id }}][save_interval_ms]"
                                        class="form-control"
                                        value="{{ old('camera.' . $data->id . '.save_interval_ms', $data->save_interval_ms) }}"
                                        min="100" required>
                                    <span class="input-group-text">ms</span>
                                </div>
                                <span class="ce-field-note">{{ __('camera-setup.save interval note') }}</span>
                            </div>
                            <div class="ce-field">
                                <label>{{ __('camera-setup.max retry') }}</label>
                                <div class="input-group">
                                    <input type="number" name="camera[{{ $data->id }}][max_retry]"
                                        class="form-control"
                                        value="{{ old('camera.' . $data->id . '.max_retry', $data->max_retry) }}"
                                        min="1" max="10" required>
                                    <span class="input-group-text">x</span>
                                </div>
                                <span class="ce-field-note">{{ __('camera-setup.max retry note') }}</span>
                            </div>
                        </div>
                        <div class="ce-toggle-bar">
                            <div class="ce-toggle-left">
                                <span class="ce-toggle-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <ellipse cx="12" cy="5" rx="9" ry="3" />
                                        <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3" />
                                        <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="ce-toggle-label">{{ __('camera-setup.save on change') }}</div>
                                    <span class="ce-toggle-desc" id="saveDesc{{ $data->id }}">
                                        {{ $saveOn ? __('camera-setup.save storage efficient') : __('camera-setup.save by interval') }}
                                    </span>
                                </div>
                            </div>
                            <div class="ce-toggle-right">
                                <span id="saveBadge{{ $data->id }}"
                                    class="{{ $saveOn ? 'ce-badge-active' : 'ce-badge-inactive' }}">
                                    {{ $saveOn ? __('camera-setup.active') : __('camera-setup.inactive') }}
                                </span>
                                <label class="ce-switch">
                                    <input type="checkbox" name="camera[{{ $data->id }}][save_on_change_only]"
                                        class="save-change-toggle" value="1" id="saveChange{{ $data->id }}"
                                        data-badge-id="saveBadge{{ $data->id }}"
                                        data-desc-id="saveDesc{{ $data->id }}"
                                        data-active-text="{{ __('camera-setup.active') }}"
                                        data-inactive-text="{{ __('camera-setup.inactive') }}"
                                        data-active-desc="{{ __('camera-setup.save storage efficient') }}"
                                        data-inactive-desc="{{ __('camera-setup.save by interval') }}"
                                        {{ $saveOn ? 'checked' : '' }}>
                                    <span class="ce-switch-slider"></span>
                                </label>
                            </div>
                        </div>
                        <div class="ce-toggle-bar" style="margin-top: 12px;">
                            <div class="ce-toggle-left">
                                <span class="ce-toggle-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                        <circle cx="12" cy="13" r="4" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="ce-toggle-label">{{ __('camera-setup.save expression image') }}</div>
                                    <span class="ce-toggle-desc" id="saveImageDesc{{ $data->id }}">
                                        {{ $saveImage ? __('camera-setup.save expression image active') : __('camera-setup.save expression image inactive') }}
                                    </span>
                                </div>
                            </div>
                            <div class="ce-toggle-right">
                                <span id="saveImageBadge{{ $data->id }}"
                                    class="{{ $saveImage ? 'ce-badge-active' : 'ce-badge-inactive' }}">
                                    {{ $saveImage ? __('camera-setup.active') : __('camera-setup.inactive') }}
                                </span>
                                <label class="ce-switch">
                                    <input type="checkbox" name="camera[{{ $data->id }}][save_expression_image]"
                                        class="save-change-toggle" value="1" id="saveImage{{ $data->id }}"
                                        data-badge-id="saveImageBadge{{ $data->id }}"
                                        data-desc-id="saveImageDesc{{ $data->id }}"
                                        data-active-text="{{ __('camera-setup.active') }}"
                                        data-inactive-text="{{ __('camera-setup.inactive') }}"
                                        data-active-desc="{{ __('camera-setup.save expression image active') }}"
                                        data-inactive-desc="{{ __('camera-setup.save expression image inactive') }}"
                                        {{ $saveImage ? 'checked' : '' }}>
                                    <span class="ce-switch-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="ce-actions">
                <a href="{{ route('admin.camera.settings.index') }}" class="ce-btn-cancel">{{ __('cancel') }}</a>
                <button type="submit" class="ce-btn-save">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    {{ __('camera-setup.save changes') }}
                </button>
            </div>
        </form>
    </div>
@endsection

@section('js_admin')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.save-change-toggle').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const badge = document.getElementById(this.dataset.badgeId);
                    const desc = document.getElementById(this.dataset.descId);
                    if (!badge || !desc) return;

                    if (this.checked) {
                        badge.className = 'ce-badge-active';
                        badge.textContent = this.dataset.activeText;
                        desc.textContent = this.dataset.activeDesc;
                    } else {
                        badge.className = 'ce-badge-inactive';
                        badge.textContent = this.dataset.inactiveText;
                        desc.textContent = this.dataset.inactiveDesc;
                    }
                });
            });
        });
    </script>
@endsection
