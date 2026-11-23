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

    .ll-hint {
        font-size: 12px; color: #dc2626; margin-top: 3px;
    }
    .ll-hint b { color: #dc2626; }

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
        <div class="ll-title">{{ __('gamification.edit task') }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">
            <form action="{{ route('asesor.gamification.task.update') }}" method="post" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="ll-alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {!! Form::hidden('id', $task->id) !!}

                <div class="ll-field">
                    <label class="ll-label" for="material_id">{{ __('material') }}</label>
                    {!! Form::select('material_id', $materials, $task->material_id, [
                        'class' => 'll-select',
                        'required' => 'required',
                        'id' => 'material_id',
                        'onchange' => 'changeClaimOpt()',
                    ]) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label" for="claim_id">{{ __('argument') }}</label>
                    {!! Form::select('claim_id', $claims, $task->claim_id, [
                        'class' => 'll-select',
                        'required' => 'required',
                        'id' => 'claim_id',
                    ]) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label" for="task_description">{{ __('gamification.task description') }}</label>
                    {!! Form::text('task_description', $task->task_description, [
                        'class' => 'll-input',
                        'required' => 'required',
                        'placeholder' => __('gamification.task description'),
                        'id' => 'task_description',
                        'pattern' =>
                            '.*\d+.*(' .
                            __('gamification.second') .
                            '|' .
                            strtolower(__('gamification.second')) .
                            '|' .
                            strtoupper(__('gamification.second')) .
                            '|' .
                            __('gamification.steps') .
                            '|' .
                            strtolower(__('gamification.steps')) .
                            '|' .
                            strtoupper(__('gamification.steps')) .
                            ').*',
                        'title' =>
                            __('gamification.mission desc title') .
                            ' "' .
                            __('gamification.second') .
                            '" or "' .
                            __('gamification.steps') .
                            '"',
                    ]) !!}
                    <span class="ll-hint">
                        {{ __('gamification.example') }}: {{ __('gamification.mission example time') }} <b class="text-lowercase">90 {{ __('gamification.second') }}</b> /
                        {{ __('gamification.mission example step') }} <b class="text-lowercase">3 {{ __('gamification.steps') }}</b>
                    </span>
                </div>

                <div class="ll-field">
                    <label class="ll-label" for="point">{{ __('gamification.point') }}</label>
                    {!! Form::number('point', $task->point, [
                        'class' => 'll-input',
                        'required' => 'required',
                        'placeholder' => __('gamification.xp value'),
                        'id' => 'point',
                    ]) !!}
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
                    <a href="{{ route('asesor.gamification.task.index') }}" class="ll-btn-cancel">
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

<script type="text/javascript">
    const claims = {!! json_encode($claims) !!};
    document.addEventListener('DOMContentLoaded', function() {
        changeClaimOpt();
    });

    function changeClaimOpt() {
        const materialId = $("#material_id").val();
        const selectClaimElement = $("#claim_id");
        selectClaimElement.empty();

        const oldClaimId = {!! json_encode($task) !!};

        const filteredClaims = claims.filter(claim => claim.id_material == materialId);
        filteredClaims.forEach(claim => {
            const isSelected = claim.id == oldClaimId.claim_id ? 'selected' : '';
            selectClaimElement.append(`<option value="${claim.id}" ${isSelected}>${claim.claim}</option>`);
        });
    }
</script>
@endsection