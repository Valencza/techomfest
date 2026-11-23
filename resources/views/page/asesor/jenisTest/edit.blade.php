@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .ll-root { font-family: 'Inter', sans-serif; }
        .ll-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
        .ll-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
        .ll-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
        .ll-card-body { padding:28px 28px 24px; }
        .ll-alert-danger { display:flex; align-items:flex-start; gap:9px; background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 15px; font-size:13px; font-weight:500; color:#dc2626; margin-bottom:18px; }
        .ll-alert-danger ul { margin:0; padding-left:16px; }
        .ll-form { display:flex; flex-direction:column; gap:20px; }
        .ll-field { display:flex; flex-direction:column; gap:7px; }
        .ll-label { font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#6b7280; }
        .ll-form .form-control { font-family:'Inter',sans-serif !important; font-size:14px !important; font-weight:400 !important; color:#16143a !important; background:#f9fafb !important; border:1.5px solid #e2dff5 !important; border-radius:10px !important; padding:10px 14px !important; outline:none !important; transition:border-color .18s,box-shadow .18s !important; width:100% !important; }
        .ll-form .form-control:focus { border-color:#534ab7 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(83,74,183,.1) !important; }
        .ll-divider { height:1px; background:#f0edfb; margin:4px 0; }
        .ll-actions { display:flex; gap:10px; flex-wrap:wrap; }
        .ll-btn-save { display:inline-flex; align-items:center; gap:7px; background:#534ab7; color:#fff; border:none; border-radius:10px; padding:11px 24px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; white-space:nowrap; }
        .ll-btn-save:hover { background:#3f36a0; color:#fff; transform:translateY(-1px); }
        .ll-btn-cancel { display:inline-flex; align-items:center; gap:7px; background:#fff; color:#6b7280; border:1.5px solid #e2dff5; border-radius:10px; padding:11px 24px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; white-space:nowrap; }
        .ll-btn-cancel:hover { border-color:#9ca3af; color:#374151; background:#f9fafb; }
    </style>

    <div class="ll-root">
        <div class="ll-header">
            <div class="ll-title">{{ __('Edit Test Type') }}</div>
        </div>

        <div class="ll-card">
            <div class="ll-card-body">
                <form action="{{ route('asesor.jenisTest.update') }}" method="post" class="ll-form">
                    @csrf
                    {!! Form::hidden('id', $data->id) !!}

                    @if ($errors->any())
                        <div class="ll-alert-danger">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="ll-field">
                        <label class="ll-label" for="name">{{ __('Nama Tipe Tes') }}</label>
                        {!! Form::text('name', old('name', $data->nama), ['class' => 'form-control', 'id' => 'name']) !!}
                    </div>

                    <div class="ll-divider"></div>

                    <div class="ll-actions">
                        <button type="submit" class="ll-btn-save">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            {{ __('save') }}
                        </button>
                        <a href="{{ route('asesor.jenisTest.index') }}" class="ll-btn-cancel">{{ __('cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection