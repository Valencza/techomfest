@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ee-root {
            font-family: 'Inter', sans-serif;
        }

        .ee-header {
            margin-bottom: 24px;
        }

        .ee-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .ee-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        /* Two-column body */
        .ee-card-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        @media (max-width: 768px) {
            .ee-card-body {
                grid-template-columns: 1fr;
            }
            .ee-col-right {
                border-left: none !important;
                border-top: 1px solid #f0edfb;
            }
        }

        .ee-col {
            padding: 28px 24px;
        }

        .ee-col-right {
            border-left: 1px solid #f0edfb;
        }

        /* Section label */
        .ee-section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: #c4bef0;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ee-section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f0edfb;
        }

        /* Alert */
        .ee-alert-danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            border-radius: 9px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .ee-alert-danger ul { margin: 0; padding-left: 18px; }

        /* Form */
        .ee-form-group { margin-bottom: 20px; }
        .ee-form-group:last-child { margin-bottom: 0; }

        .ee-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #534ab7;
            margin-bottom: 7px;
        }

        .ee-input,
        .ee-select,
        .ee-textarea {
            width: 100%;
            border: 1.5px solid #e2dff5 !important;
            border-radius: 9px !important;
            padding: 10px 14px !important;
            font-size: 14px !important;
            font-family: 'Inter', sans-serif !important;
            color: #16143a !important;
            background: #fff !important;
            transition: border-color .18s, box-shadow .18s;
            box-sizing: border-box;
            outline: none;
            box-shadow: none !important;
        }

        .ee-input:focus,
        .ee-select:focus,
        .ee-textarea:focus {
            border-color: #534ab7 !important;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1) !important;
        }

        .ee-input[readonly],
        .ee-textarea[readonly] {
            background: #f7f5fd !important;
            color: #9d99c4 !important;
            cursor: not-allowed;
        }

        .ee-textarea {
            resize: vertical;
            min-height: 200px;
        }

        /* Sub-card for chatbot config */
        .ee-sub-card {
            border: 1.5px solid #e2dff5;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 4px;
        }

        .ee-sub-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            font-size: 12px;
            font-weight: 700;
            color: #9d99c4;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .ee-sub-card-body {
            padding: 18px 16px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .ee-divider {
            border: none;
            border-top: 1px solid #f0edfb;
            margin: 0;
        }

        .ee-actions {
            display: flex;
            gap: 10px;
            padding: 20px 24px;
        }

        .ee-btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background .2s;
        }

        .ee-btn-save:hover { background: #3f36a0; }

        .ee-btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff;
            color: #9d99c4;
            border: 1.5px solid #e2dff5;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            transition: all .2s;
        }

        .ee-btn-cancel:hover {
            border-color: #c4bef0;
            color: #534ab7;
            background: #f0edfb;
        }
    </style>

    <div class="ee-root">

        <div class="ee-header">
            <div class="ee-title">{{ __('edit experiment') }}</div>
        </div>

        <form action="{{ route('asesor.ujian.update') }}" method="post">
            @csrf
            {!! Form::hidden('id', $data->id) !!}

            <div class="ee-card">
                <div class="ee-card-body">
                    {{-- ── Kolom Kiri: Informasi Experiment ── --}}
                    <div class="ee-col">

                        @if ($errors->any())
                            <div class="ee-alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="ee-section-label">{{ __('Informasi Experiment') }}</div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('nama experiment') }}</label>
                            {!! Form::text('nama_ujian', $data->nama_ujian, ['class' => 'ee-input form-control']) !!}
                        </div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('status') }}</label>
                            {!! Form::select('status', ['1' => __('activated'), '0' => __('non activated')], $data->status, [
                                'class' => 'ee-select form-control',
                            ]) !!}
                        </div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('type latihan') }}</label>
                            {!! Form::select('latihan', [
                                '0' => 'Viat Map',
                                '1' => 'Scratch Viat Map V1',
                                '2' => 'Scratch Viat Map V2',
                                '4' => 'Scratch Viat Map V3 (Summarization)',
                            ], $data->type_latihan, [
                                'class' => 'ee-select form-control',
                                'style' => $data->type_latihan === 5 ? 'pointer-events:none;background:#f7f5fd!important;color:#9d99c4!important' : '',
                            ]) !!}
                        </div>

                    </div>

                    {{-- ── Kolom Kanan: Konfigurasi Fitur ── --}}
                    <div class="ee-col ee-col-right">

                        <div class="ee-section-label">{{ __('Konfigurasi Fitur') }}</div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('adaptive learning') }}</label>
                            {!! Form::select('adaptive_learning', [
                                '0' => __('Non Activated'),
                                '1' => __('Activated'),
                            ], $data->adaptive_learning, ['class' => 'ee-select form-control']) !!}
                        </div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('Chatbot') }}</label>
                            {!! Form::select('chatbot', ['0' => __('non activated'), '1' => __('activated')], $data->llm, [
                                'class' => 'ee-select form-control',
                            ]) !!}
                        </div>

                        {{-- Chatbot config panel --}}
                        <div class="configurationPrompt" style="display: {{ $data->llm == 1 ? 'block' : 'none' }}; margin-bottom: 20px;">
                            <div class="ee-sub-card">
                                <div class="ee-sub-card-header">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                    {{ __('konfigurasi chatbot') }}
                                </div>
                                <div class="ee-sub-card-body">
                                    <div class="ee-form-group" style="margin-bottom:0">
                                        <label class="ee-label">{{ __('Adaptive Chatbot') }}</label>
                                        {!! Form::select('adaptive_chatbot', [
                                            '0' => __('Non Activated'),
                                            '1' => __('Activated'),
                                        ], $data->adaptive_chatbot ?? 1, [
                                            'class' => 'ee-select form-control',
                                            'id' => 'adaptive_chatbot_select',
                                        ]) !!}
                                    </div>
                                    <div class="ee-form-group" style="margin-bottom:0">
                                        <label class="ee-label">{{ __('Prompt Profile') }}</label>
                                        <select class="ee-select form-control" name="profile_id" id="profile_id">
                                            <option value="">{{ __('Select Profile....') }}</option>
                                            @foreach ($profilePrompts as $profile)
                                                <option value="{{ $profile->id }}" {{ $data->profile_llm_id == $profile->id ? 'selected' : '' }}>
                                                    {{ $profile->nameProfile }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="ee-form-group" style="margin-bottom:0">
                                        <label class="ee-label">{{ __('Prompt') }}</label>
                                        @foreach ($profilePrompts as $profile)
                                            @if ($data->profile_llm_id == $profile->id)
                                                <textarea class="ee-textarea form-control" name="prompt" id="prompt" readonly>{{ $profile->prompt }}</textarea>
                                            @endif
                                        @endforeach
                                        @if ($data->profile_llm_id == null)
                                            <textarea class="ee-textarea form-control" name="prompt" id="prompt" readonly></textarea>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ee-form-group">
                            <label class="ee-label">{{ __('gamification') }}</label>
                            {!! Form::select('gamification', ['0' => __('non activated'), '1' => __('activated')], $data->gamification, [
                                'class' => 'ee-select form-control',
                                'onchange' => 'gamificationActivated()',
                            ]) !!}
                        </div>

                        <div class="ee-form-group d-none" id="battle-start-container" style="margin-bottom:0">
                            <label class="ee-label">Start Time For Battle Exam</label>
                            {!! Form::datetimeLocal('battle_start', $data->battle_start, ['class' => 'ee-input form-control']) !!}
                        </div>

                    </div>

                </div>{{-- end .ee-card-body --}}

                <hr class="ee-divider">
                <div class="ee-actions">
                    <button type="submit" class="ee-btn-save">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ __('save') }}
                    </button>
                    <a href="{{ route('asesor.ujian.index') }}" class="ee-btn-cancel">
                        {{ __('cancel') }}
                    </a>
                </div>

            </div>

        </form>
    </div>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            gamificationActivated();
        });

        function gamificationActivated() {
            const gamification = $('select[name="gamification"]').val();
            const battleStartContainer = $('#battle-start-container');
            if (gamification === "1") {
                battleStartContainer.removeClass("d-none");
            } else {
                battleStartContainer.addClass("d-none");
            }
        }
    </script>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const profileSelect         = $('#profile_id');
            const promptTextarea        = $('#prompt');
            const profilePrompts        = @json($profilePrompts);
            const chatbotSelect         = $('select[name="chatbot"]');
            const adaptiveChatbotSelect = $('#adaptive_chatbot_select');

            chatbotSelect.on('change', function() {
                if ($(this).val() === '1') {
                    $('.configurationPrompt').show();
                } else {
                    $('.configurationPrompt').hide();
                    promptTextarea.val('');
                    adaptiveChatbotSelect.val('0');
                }
            });

            profileSelect.on('change', function() {
                const selectedProfile = profilePrompts.find(p => p.id == $(this).val());
                promptTextarea.val(selectedProfile ? selectedProfile.prompt : '');
            });
        });
    </script>
@endpush