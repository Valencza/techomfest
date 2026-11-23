@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .tp-root { font-family: 'Inter', sans-serif; }

        .tp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .tp-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }
        .tp-subtitle { font-size: 13px; font-weight: 500; color: #9d99c4; margin-top: 3px; }

        .tp-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .tp-card-header {
            padding: 15px 24px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .tp-card-header-icon {
            width: 32px; height: 32px;
            background: #ede9ff;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #534ab7; flex-shrink: 0;
        }

        .tp-card-header-title { font-size: 14px; font-weight: 700; color: #16143a; }

        /* Grid of class cards */
        .tp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 14px;
            padding: 24px;
        }

        .tp-class-card {
            background: #faf9ff;
            border: 1.5px solid #ebe8f8;
            border-radius: 12px;
            padding: 14px;
        }

        .tp-class-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f0edfb;
        }

        .tp-class-pill {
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

        .tp-check-all-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #9d99c4;
            cursor: pointer;
            margin-left: auto;
        }

        .tp-check-all-label input[type=checkbox] {
            accent-color: #534ab7;
            width: 14px; height: 14px;
            cursor: pointer;
        }

        .tp-table { width: 100%; border-collapse: collapse; }

        .tp-table tbody tr {
            border-bottom: 1px solid #f7f5fd;
            transition: background .12s;
        }

        .tp-table tbody tr:last-child { border-bottom: none; }
        .tp-table tbody tr:hover { background: #f3f0fc; }

        .tp-table tbody td {
            padding: 5px 4px;
            font-size: 13px;
            color: #16143a;
            vertical-align: middle;
        }

        .tp-check-cell { width: 30px; }

        .tp-check-cell input[type=checkbox] {
            accent-color: #534ab7;
            width: 14px; height: 14px;
            cursor: pointer;
        }

        .tp-student-label {
            font-size: 13px;
            font-weight: 500;
            color: #16143a;
            cursor: pointer;
            display: block;
            padding: 1px 0;
            line-height: 1.4;
        }

        /* Actions */
        .tp-actions {
            display: flex;
            gap: 10px;
            padding: 16px 24px 20px;
            border-top: 1px solid #f0edfb;
        }

        .tp-btn-save {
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

        .tp-btn-save:hover { background: #3f36a0; }

        .tp-btn-back {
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

        .tp-btn-back:hover { background: #ede9ff; border-color: #534ab7; color: #3f36a0; }

        .tp-empty {
            padding: 52px 24px;
            text-align: center;
        }

        .tp-empty-icon {
            width: 52px; height: 52px;
            margin: 0 auto 14px;
            background: #ede9ff;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: #534ab7;
        }

        .tp-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
        .tp-empty-sub { font-size: 14px; color: #9d99c4; }
    </style>

    <div class="tp-root">

        <div class="tp-header">
            <div>
                <div class="tp-title">{{ __('Tambah Peserta') }}</div>
                <div class="tp-subtitle">{{ $jenisTest->nama }} / {{ $material->name }}</div>
            </div>
        </div>

        <div class="tp-card">

            <form action="{{ route('asesor.jenisTest.soalTest.peserta.save', [$idJenisTest, $idMaterial]) }}" method="POST">
                @csrf

                @if ($dataPesertas->isNotEmpty())

                    <div class="tp-grid">
                        @foreach ($dataPesertas as $level => $pesertas)
                            @if (count($pesertas) < 1)
                                @continue
                            @endif

                            <div class="tp-class-card">
                                <div class="tp-class-card-header">
                                    <span class="tp-class-pill">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                        </svg>
                                        {{ __('kelas') }} {{ $level }}
                                    </span>
                                    <span style="font-size:12px; color:#c4bef0; font-weight:500; flex:1;">
                                        {{ count($pesertas) }} {{ __('siswa') }}
                                    </span>
                                    <label class="tp-check-all-label">
                                        <input type="checkbox"
                                            id="checkAll_{{ $level }}"
                                            class="checkAllByLevel"
                                            data-level="{{ $level }}">
                                        {{ __('pilih semua') }}
                                    </label>
                                </div>

                                <table class="tp-table">
                                    <tbody>
                                        @foreach ($pesertas as $item)
                                            <tr>
                                                <td class="tp-check-cell">
                                                    <input type="checkbox"
                                                        name="pesertas[]"
                                                        id="peserta_{{ $item->id }}"
                                                        value="{{ $item->id }}"
                                                        class="checkbox-peserta checkbox-level-{{ $level }}"
                                                        {{ in_array($item->id, $terdaftarIds) ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <label class="tp-student-label" for="peserta_{{ $item->id }}">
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

                    <div class="tp-actions">
                        <button class="tp-btn-save" type="submit">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                <polyline points="17 21 17 13 7 13 7 21"/>
                                <polyline points="7 3 7 8 15 8"/>
                            </svg>
                            {{ __('save') }}
                        </button>
                        <a href="{{ route('asesor.jenisTest.soalTest.peserta', [$idJenisTest, $idMaterial]) }}" class="tp-btn-back">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <line x1="19" y1="12" x2="5" y2="12"/>
                                <polyline points="12 19 5 12 12 5"/>
                            </svg>
                            {{ __('Kembali') }}
                        </a>
                    </div>

                @else
                    <div class="tp-empty">
                        <div class="tp-empty-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="tp-empty-title">Tidak ada peserta tersedia.</div>
                        <div class="tp-empty-sub">Semua siswa sudah terdaftar atau belum ada data siswa.</div>
                    </div>
                    <div class="tp-actions" style="border-top:none; padding-top:0;">
                        <a href="{{ route('asesor.jenisTest.soalTest.peserta', [$idJenisTest, $idMaterial]) }}" class="tp-btn-back">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <line x1="19" y1="12" x2="5" y2="12"/>
                                <polyline points="12 19 5 12 12 5"/>
                            </svg>
                            {{ __('Kembali') }}
                        </a>
                    </div>
                @endif

            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.checkAllByLevel').forEach(function (checkAll) {
        const level = checkAll.getAttribute('data-level');
        const levelCheckboxes = document.querySelectorAll('.checkbox-level-' + CSS.escape(level));

        checkAll.checked = [...levelCheckboxes].every(cb => cb.checked);
        checkAll.indeterminate = !checkAll.checked && [...levelCheckboxes].some(cb => cb.checked);

        checkAll.addEventListener('change', function () {
            levelCheckboxes.forEach(cb => cb.checked = this.checked);
        });

        levelCheckboxes.forEach(function (cb) {
            cb.addEventListener('change', function () {
                const allChecked  = [...levelCheckboxes].every(c => c.checked);
                const someChecked = [...levelCheckboxes].some(c => c.checked);
                checkAll.checked = allChecked;
                checkAll.indeterminate = !allChecked && someChecked;
            });
        });
    });
</script>
@endpush