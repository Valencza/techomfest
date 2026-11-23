@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ed-root { font-family: 'Inter', sans-serif; }

        .ed-header { margin-bottom: 24px; }

        .ed-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .ed-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        /* Sub-menu nav */
        .ed-subnav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 24px;
            border-bottom: 1px solid #f0edfb;
            background: #faf9ff;
        }

        .ed-subnav-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .15s;
            border: 1.5px solid transparent;
            white-space: nowrap;
        }

        .ed-subnav-btn-primary {
            background: #534ab7;
            color: #fff;
            border-color: #534ab7;
        }

        .ed-subnav-btn-primary:hover {
            background: #3f36a0;
            color: #fff;
            border-color: #3f36a0;
        }

        .ed-subnav-btn-outline {
            background: #fff;
            color: #534ab7;
            border-color: #c4bef0;
        }

        .ed-subnav-btn-outline:hover {
            background: #ede9ff;
            color: #3f36a0;
            border-color: #534ab7;
        }

        /* Detail body */
        .ed-card-body {
            padding: 28px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 32px;
        }

        @media (max-width: 640px) {
            .ed-card-body { grid-template-columns: 1fr; }
        }

        .ed-field-label {
            font-size: 12px;
            font-weight: 700;
            color: #9d99c4;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .ed-field-value {
            font-size: 15px;
            font-weight: 600;
            color: #16143a;
        }

        .ed-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
        }

        .ed-badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .ed-badge-inactive {
            background: #f3f4f6;
            color: #6b7280;
        }
    </style>

    <div class="ed-root">

        <div class="ed-header">
            <div class="ed-title">{{ __('detail group experiment') }}</div>
        </div>

        <div class="ed-card">

            {{-- Sub-menu --}}
            <div class="ed-subnav">
                <a href="{{ route('asesor.ujian.detil', $data->id) }}" class="ed-subnav-btn ed-subnav-btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    {{ __('detail group experiment') }}
                </a>
                <a href="{{ route('asesor.ujian.peserta.index', $data->id) }}" class="ed-subnav-btn ed-subnav-btn-outline">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    {{ __('partcipant') }}
                </a>
                <a href="{{ route('asesor.ujian.soal.index', $data->id) }}" class="ed-subnav-btn ed-subnav-btn-outline">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    {{ __('materials') }}
                </a>
            </div>

            {{-- Detail fields --}}
            <div class="ed-card-body">

                <div>
                    <div class="ed-field-label">{{ __('nama experiment') }}</div>
                    <div class="ed-field-value">{{ $data->nama_ujian }}</div>
                </div>

                <div>
                    <div class="ed-field-label">Status {{ __('group experiment') }}</div>
                    <div class="ed-field-value">
                        @if ($data->status == 1)
                            <span class="ed-badge ed-badge-active">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                {{ __('activated') }}
                            </span>
                        @else
                            <span class="ed-badge ed-badge-inactive">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                </svg>
                                {{ __('non activated') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="ed-field-label">{{ __('type experimen') }}</div>
                    <div class="ed-field-value">
                        @if ($data->type_latihan == 0)
                            {{ __('group') }} Viat Map
                        @elseif ($data->type_latihan == 1)
                            {{ __('group') }} Scratch Viat Map V1
                        @elseif ($data->type_latihan == 2)
                            {{ __('group') }} Scratch Viat Map V2
                        @elseif ($data->type_latihan == 4)
                            {{ __('group') }} Scratch Viat Map V3 (Summarization)
                        @endif
                    </div>
                </div>

                <div>
                    <div class="ed-field-label">{{ __('waktu pengerjaan') }}</div>
                    <div class="ed-field-value">
                        {{ $data->waktu }}
                        <span style="font-size:13px; font-weight:500; color:#9d99c4;">{{ __('minute') }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection