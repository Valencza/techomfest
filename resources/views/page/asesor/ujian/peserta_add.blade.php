@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ep-root { font-family: 'Inter', sans-serif; }

        .ep-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .ep-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .ep-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .ep-body { padding: 24px; }

        .ep-class-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ede9ff;
            border-radius: 100px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #534ab7;
        }

        .ep-check-all {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #9d99c4;
            cursor: pointer;
        }

        .ep-check-all input[type=checkbox] {
            accent-color: #534ab7;
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .ep-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ep-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .ep-table tbody tr:last-child { border-bottom: none; }
        .ep-table tbody tr:hover { background: #f3f0fc; }

        /* ── Perubahan utama: padding dikecilkan dari 11px menjadi 5px ── */
        .ep-table tbody td {
            padding: 5px 4px;
            font-size: 13px;
            color: #16143a;
            vertical-align: middle;
        }

        .ep-check-cell { width: 30px; }

        .ep-check-cell input[type=checkbox] {
            accent-color: #534ab7;
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .ep-student-label {
            font-size: 13px;
            font-weight: 500;
            color: #16143a;
            cursor: pointer;
            display: block;
            padding: 1px 0;
            line-height: 1.4;
        }

        .ep-actions {
            display: flex;
            gap: 10px;
            padding-top: 20px;
            margin-top: 8px;
            border-top: 1px solid #f0edfb;
        }

        .ep-btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 22px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background .2s;
        }

        .ep-btn-save:hover { background: #3f36a0; }

        .ep-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff;
            color: #534ab7;
            border: 1.5px solid #c4bef0;
            border-radius: 10px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .18s;
            font-family: 'Inter', sans-serif;
        }

        .ep-btn-back:hover {
            background: #ede9ff;
            border-color: #534ab7;
            color: #3f36a0;
        }
    </style>

    <div class="ep-root">

        <div class="ep-header">
            <div class="ep-title">{{ __('siswa group experiment') }}</div>
            <a href="{{ url()->previous() }}" class="ep-btn-back">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                {{ __('back') }}
            </a>
        </div>

        <div class="ep-card">

            @include('page.asesor.ujian.sub_menu')

            <div class="ep-body">
                <form action="{{ route('asesor.ujian.peserta.save') }}" method="post">
                    @csrf
                    {!! Form::hidden('ujian_id', $data->id) !!}

                    @if ($dataPesertas->isNotEmpty())
                        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:14px; margin-bottom:20px;">
                            @foreach ($dataPesertas as $level => $pesertas)
                                @if (count($pesertas) < 1)
                                    @continue
                                @endif

                                <div style="background:#faf9ff; border:1.5px solid #ebe8f8; border-radius:12px; padding:14px;">

                                    {{-- Class header --}}
                                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #f0edfb;">
                                        <span class="ep-class-pill">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                                <circle cx="9" cy="7" r="4"/>
                                            </svg>
                                            {{ __('kelas') }} {{ $level }}
                                        </span>
                                        <span style="font-size:12px; color:#c4bef0; font-weight:500; flex:1;">
                                            {{ count($pesertas) }} {{ __('siswa') }}
                                        </span>
                                        <label class="ep-check-all">
                                            <input type="checkbox" id="checkAll_{{ $level }}" class="checkAllByLevel">
                                            {{ __('pilih semua') }}
                                        </label>
                                    </div>

                                    {{-- Student list --}}
                                    <table class="ep-table">
                                        <tbody>
                                            @foreach ($pesertas as $item)
                                                <tr>
                                                    <td class="ep-check-cell">
                                                        <input type="checkbox" name="pesertas[]"
                                                            id="peserta_{{ $item->id }}"
                                                            value="{{ $item->id }}"
                                                            class="checkbox-peserta checkbox-level-{{ $level }}">
                                                    </td>
                                                    <td>
                                                        <label class="ep-student-label" for="peserta_{{ $item->id }}">
                                                            {{ $item->nama }}
                                                        </label>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                            @endforeach
                        </div>

                        <div class="ep-actions">
                            <button class="ep-btn-save" type="submit">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                {{ __('save') }}
                            </button>
                        </div>

                    @else
                        <div class="ep-actions" style="border-top:none; padding-top:0;">
                            <a href="{{ url()->previous() }}" class="ep-btn-back">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                    <line x1="19" y1="12" x2="5" y2="12"/>
                                    <polyline points="12 19 5 12 12 5"/>
                                </svg>
                                {{ __('back') }}
                            </a>
                        </div>
                    @endif

                </form>
            </div>

        </div>
    </div>

    <script src="{{ asset('assets/js/asesor/ujian/peserta_add.js') }}"></script>
@endsection