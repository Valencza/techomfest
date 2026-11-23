@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }

    .ll-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ll-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }
    .ll-card-body { padding: 28px; }

    .ll-alert-danger {
        padding: 12px 14px; border-radius: 10px; font-size: 13.5px;
        background: #fef2f2; border: 1px solid #fecaca;
        color: #dc2626; margin-bottom: 22px;
    }
    .ll-alert-danger ul { margin: 0; padding-left: 16px; }
    .ll-alert-danger li { margin-top: 3px; }

    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 22px; }
    .ll-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-input, .ll-select {
        width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 11px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px;
        outline: none; transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .ll-input::placeholder { color: #c4c0e8; }
    .ll-input:focus, .ll-select:focus {
        border-color: #534ab7; background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }

    .ll-field-row { display: flex; gap: 12px; }
    .ll-field-row > * { flex: 1; min-width: 0; }

    .ll-actions {
        display: flex; gap: 10px; justify-content: flex-end;
        border-top: 1px solid #f0edfb;
        padding-top: 20px; margin-top: 4px;
    }
    .ll-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ll-btn-save:hover { background: #3f36a0; }
    .ll-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">Edit Battle Exam</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">
            <form action="{{ route('asesor.gamification.battle-exam.update') }}" method="post">
                @csrf
                {!! Form::hidden('id', $data->id) !!}

                @if ($errors->any())
                    <div class="ll-alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="ll-field">
                    <label class="ll-label">{{ __('nama experiment') }}</label>
                    {!! Form::text('nama_ujian', $data->nama_ujian, ['class' => 'll-input', 'placeholder' => __('nama experiment') . '...']) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('waktu pengerjaan') }} ({{ __('minute') }})</label>
                    {!! Form::number('waktu', $data->waktu, ['class' => 'll-input', 'required']) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">Player Selection</label>
                    <div class="ll-field-row">
                        {!! Form::select('player_criteria', ['top' => 'Top', 'bottom' => 'Bottom'], explode('_', $data->battle_exam)[0], ['class' => 'll-select', 'placeholder' => 'Select Criteria']) !!}
                        {!! Form::number('player_count', explode('_', $data->battle_exam)[1], ['class' => 'll-input', 'required', 'min' => 1, 'max' => 10]) !!}
                    </div>
                </div>

                <div class="ll-actions">
                    <button class="ll-btn-save" type="submit">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ __('save') }}
                    </button>
                    <a href="{{ route('asesor.gamification.battle-exam.index') }}" class="ll-btn-cancel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/>
                            <polyline points="12 19 5 12 12 5"/>
                        </svg>
                        {{ __('cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection