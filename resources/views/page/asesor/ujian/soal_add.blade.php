@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ep-root { font-family: 'Inter', sans-serif; }

    .ep-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ep-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

    .ep-btn-back {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 9px 18px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s; font-family: 'Inter', sans-serif;
    }
    .ep-btn-back:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }

    .ep-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .ep-body { padding: 24px; }

    .ep-check-all-row {
        display: flex; align-items: center; gap: 8px;
        padding: 12px 0 14px;
        border-bottom: 1px solid #f0edfb; margin-bottom: 4px;
    }
    .ep-check-all-label {
        font-size: 12px; font-weight: 700; color: #9d99c4;
        text-transform: uppercase; letter-spacing: .06em;
        cursor: pointer; display: flex; align-items: center; gap: 6px;
    }
    .ep-check-all-label input[type=checkbox] { accent-color: #534ab7; width: 15px; height: 15px; cursor: pointer; }

    .ep-table { width: 100%; border-collapse: collapse; }
    .ep-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ep-table thead th {
        padding: 9px 16px; font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ep-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ep-table tbody tr:last-child { border-bottom: none; }
    .ep-table tbody tr:hover { background: #faf9ff; }
    .ep-table tbody td { padding: 7px 16px; font-size: 14px; color: #16143a; vertical-align: middle; }

    .ep-check-cell { width: 40px; }
    .ep-check-cell input[type=checkbox] { accent-color: #534ab7; width: 15px; height: 15px; cursor: pointer; }

    .ep-lesson-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 12px; font-weight: 600; cursor: pointer;
    }
    .ep-material-label {
        font-size: 14px; font-weight: 500; color: #16143a; cursor: pointer; display: block;
    }

    .ep-empty { padding: 52px 24px; text-align: center; }
    .ep-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ep-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .ep-empty-sub { font-size: 14px; color: #9d99c4; }

    .ep-actions {
        display: flex; gap: 10px;
        padding-top: 20px; margin-top: 8px;
        border-top: 1px solid #f0edfb;
    }
    .ep-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ep-btn-save:hover { background: #3f36a0; }
</style>

<div class="ep-root">

    <div class="ep-header">
        <div class="ep-title">{{ __('list material tes') }}</div>
        <a href="{{ url()->previous() }}" class="ep-btn-back">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            {{ __('back') }}
        </a>
    </div>

    <div class="ep-card">
        @include('page.asesor.ujian.sub_menu')

        <div class="ep-body">
            <form action="{{ route('asesor.ujian.soal.save') }}" method="post">
                @csrf
                {!! Form::hidden('ujian_id', $data->id) !!}

                @if ($dataSoals->first() != null)

                    <div class="ep-check-all-row">
                        <label class="ep-check-all-label">
                            <input type="checkbox" id="checkAll">
                            {{ __('pilih semua') }}
                        </label>
                    </div>

                    <table class="ep-table">
                        <thead>
                            <tr>
                                <th class="ep-check-cell"></th>
                                <th width="28%">{{ __('lesson') }}</th>
                                <th>{{ __('material') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataSoals as $item)
                                <tr>
                                    <td class="ep-check-cell">
                                        <input type="checkbox"
                                            name="materials[]"
                                            id="material_{{ $item->id }}"
                                            value="{{ $item->id }}">
                                    </td>
                                    <td>
                                        <label for="material_{{ $item->id }}">
                                            <span class="ep-lesson-tag">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                                </svg>
                                                {{ $item->lesson_name }}
                                            </span>
                                        </label>
                                    </td>
                                    <td>
                                        <label class="ep-material-label" for="material_{{ $item->id }}">
                                            {{ $item->name }}
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="ep-actions">
                        <button class="ep-btn-save" type="submit">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                <polyline points="17 21 17 13 7 13 7 21"/>
                                <polyline points="7 3 7 8 15 8"/>
                            </svg>
                            {{ __('save') }}
                        </button>
                    </div>

                @else
                    <div class="ep-empty">
                        <div class="ep-empty-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                            </svg>
                        </div>
                        <div class="ep-empty-title">{{ __('material not available') }}</div>
                        <div class="ep-empty-sub">No materials found for this experiment.</div>
                    </div>
                @endif

            </form>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/asesor/ujian/material_add.js') }}"></script>
@endsection