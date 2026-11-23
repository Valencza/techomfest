@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .lf-root { font-family: 'Inter', sans-serif; }
        .lf-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
        .lf-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
        .lf-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
        .lf-card-body { padding:28px 28px 24px; }
        .lf-alert-danger { display:flex; align-items:flex-start; gap:9px; background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 15px; font-size:13px; font-weight:500; color:#dc2626; margin-bottom:22px; }
        .lf-alert-danger ul { margin:0; padding-left:16px; }
        .lf-form { display:flex; flex-direction:column; gap:20px; }
        .lf-field { display:flex; flex-direction:column; gap:7px; }
        .lf-label { font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#6b7280; }
        .lf-hint { font-size:12px; color:#9d99c4; margin-top:2px; }
        .lf-form .form-control, .lf-form .form-select {
            font-family:'Inter',sans-serif !important; font-size:14px !important; font-weight:400 !important;
            color:#16143a !important; background:#f9fafb !important; border:1.5px solid #e2dff5 !important;
            border-radius:10px !important; padding:10px 14px !important; outline:none !important;
            transition:border-color .18s,box-shadow .18s !important; width:100% !important;
        }
        .lf-form .form-control:focus, .lf-form .form-select:focus { border-color:#534ab7 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(83,74,183,.1) !important; }
        /* Rules row: operator + value side by side */
        .lf-rules-row { display:flex; gap:12px; align-items:stretch; }
        .lf-rules-row .form-select { flex:0 0 220px; }
        .lf-rules-row .form-control { flex:1; }
        .lf-divider { height:1px; background:#f0edfb; margin:4px 0; }
        .lf-actions { display:flex; gap:10px; flex-wrap:wrap; }
        .lf-btn-save { display:inline-flex; align-items:center; gap:7px; background:#534ab7; color:#fff; border:none; border-radius:10px; padding:11px 24px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; white-space:nowrap; }
        .lf-btn-save:hover { background:#3f36a0; color:#fff; transform:translateY(-1px); }
        .lf-btn-cancel { display:inline-flex; align-items:center; gap:7px; background:#fff; color:#6b7280; border:1.5px solid #e2dff5; border-radius:10px; padding:11px 24px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; white-space:nowrap; }
        .lf-btn-cancel:hover { border-color:#9ca3af; color:#374151; background:#f9fafb; }
    </style>

    <div class="lf-root">
        <div class="lf-header">
            <div class="lf-title">{{ __("gamification.edit setup point") }}</div>
        </div>

        <div class="lf-card">
            <div class="lf-card-body">
                <form action="{{ route('asesor.gamification.setup-point.update') }}" method="post" enctype="multipart/form-data" class="lf-form">
                    @csrf
                    {!! Form::hidden('id', $datas->id) !!}

                    @if ($errors->any())
                        <div class="lf-alert-danger">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="lf-field">
                        <label class="lf-label" for="type">{{ __('gamification.point type') }}</label>
                        {!! Form::select('type',
                            ['times' => __("gamification.times"), 'steps' => __("gamification.steps")],
                            $datas->type,
                            ['class' => 'form-select', 'id' => 'type', 'onchange' => 'changeUnit(this.value)']
                        ) !!}
                    </div>

                    <div class="lf-field">
                        <label class="lf-label" for="rules">{{ __("gamification.rules") }}</label>
                        <div class="lf-rules-row">
                            {!! Form::select('operator',
                                [
                                    '<'  => "< (" . __("gamification.less") . ")",
                                    '<=' => "<= (" . __("gamification.less or equal") . ")",
                                    '>'  => "> (" . __("gamification.greater") . ")",
                                    '>=' => ">= (" . __("gamification.greater or equal") . ")",
                                ],
                                $datas->operator,
                                ['class' => 'form-select']
                            ) !!}
                            {!! Form::number('requirement_value', $datas->requirements_value, [
                                'class'    => 'form-control',
                                'required' => 'required',
                                'id'       => 'requirement_value',
                            ]) !!}
                        </div>
                    </div>

                    <div class="lf-field">
                        <label class="lf-label" for="point">{{ __("gamification.point") }}</label>
                        {!! Form::number('point', $datas->point, [
                            'class'       => 'form-control',
                            'required'    => 'required',
                            'placeholder' => lcfirst(__('gamification.point')),
                            'id'          => 'point',
                        ]) !!}
                    </div>

                    <div class="lf-divider"></div>

                    <div class="lf-actions">
                        <button type="submit" class="lf-btn-save">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            {{ __("save") }}
                        </button>
                        <a href="{{ route('asesor.gamification.setup-point.index') }}" class="lf-btn-cancel">{{ __("cancel") }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function () {
            const type = document.getElementById("type").value;
            changeUnit(type);
        });

        function changeUnit(type) {
            let inputField = document.getElementById("requirement_value");
            if (type === "times") {
                inputField.placeholder = "time (second)";
            } else if (type === "steps") {
                inputField.placeholder = "steps";
            }
        }
    </script>
@endsection