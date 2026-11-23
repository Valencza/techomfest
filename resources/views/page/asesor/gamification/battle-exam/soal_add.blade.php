@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }
    .ll-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .ll-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
    .ll-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
    .ll-card-body { padding:24px 28px 28px; }
    .ll-table { width:100%; border-collapse:collapse; }
    .ll-table thead tr { border-bottom:1px solid #f0edfb; }
    .ll-table thead th { padding:10px 18px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; white-space:nowrap; }
    .ll-table thead th:first-child { display:flex; align-items:center; gap:10px; }
    .ll-table tbody tr { border-bottom:1px solid #f7f5fd; transition:background .12s; }
    .ll-table tbody tr:last-child { border-bottom:none; }
    .ll-table tbody tr:hover { background:#faf9ff; }
    .ll-table tbody td { padding:11px 18px; font-size:14px; color:#16143a; vertical-align:middle; }
    .ll-table tbody td:first-child { width:52px; }
    /* Checkbox styling */
    .ll-table input[type="checkbox"] {
        width:16px; height:16px; accent-color:#534ab7; cursor:pointer; border-radius:4px;
    }
    /* Lesson & material labels */
    .ll-lesson { font-size:13px; color:#9d99c4; font-weight:500; }
    .ll-material { font-weight:600; font-size:14px; color:#16143a; }
    /* Empty state */
    .ll-empty { padding:40px; text-align:center; color:#9d99c4; font-size:14px; }
    /* Save button */
    .ll-btn-save { display:inline-flex; align-items:center; gap:7px; background:#534ab7; color:#fff; border:none; border-radius:10px; padding:11px 24px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600; cursor:pointer; transition:all .2s; white-space:nowrap; margin-top:16px; }
    .ll-btn-save:hover { background:#3f36a0; transform:translateY(-1px); }
    /* Check-all label */
    .ll-check-all-wrap { display:inline-flex; align-items:center; gap:8px; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; cursor:pointer; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __("list material tes") }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">

            @include('page.asesor.gamification.battle-exam.sub_menu')

            <div class="table-responsive" style="margin-top:16px;">
                <form action="{{ route('asesor.gamification.battle-exam.soal.save') }}" method="post">
                    @csrf
                    {!! Form::hidden('ujian_id', $data->id) !!}

                    <table class="ll-table">
                        <thead>
                            <tr>
                                <th>
                                    <label class="ll-check-all-wrap">
                                        <input type="checkbox" id="checkAll"> All
                                    </label>
                                </th>
                                <th width="38%">{{ __("lesson") }}</th>
                                <th>{{ __("material") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($dataSoals->first() != null)
                                @foreach ($dataSoals as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="materials[]" id="material_{{ $item->id }}" value="{{ $item->id }}">
                                        </td>
                                        <td>
                                            <label for="material_{{ $item->id }}" class="ll-lesson" style="cursor:pointer;margin:0;">
                                                {{ $item->lesson_name }}
                                            </label>
                                        </td>
                                        <td>
                                            <label for="material_{{ $item->id }}" class="ll-material" style="cursor:pointer;margin:0;">
                                                {{ $item->name }}
                                            </label>
                                        </td>
                                    </tr>
                                    @php $no++; @endphp
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="ll-empty">{{ __("material not available") }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <button class="ll-btn-save" type="submit">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        {{ __("save") }}
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset("assets/js/asesor/ujian/material_add.js") }}"></script>
@endsection