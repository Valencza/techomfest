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

    .ep-btn-add {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 9px 18px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .ep-btn-add:hover { background: #3f36a0; color: #fff; }

    .ep-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
        margin-bottom: 16px;
    }
    .ep-card-header {
        padding: 14px 24px; background: #faf9ff;
        border-bottom: 1px solid #f0edfb;
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .ep-card-title {
        font-size: 13px; font-weight: 700;
        letter-spacing: .07em; text-transform: uppercase; color: #9d99c4;
    }

    .ep-table { width: 100%; border-collapse: collapse; }
    .ep-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ep-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ep-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ep-table tbody tr:last-child { border-bottom: none; }
    .ep-table tbody tr:hover { background: #faf9ff; }
    .ep-table tbody td { padding: 7px 22px; font-size: 14px; color: #16143a; vertical-align: middle; }

    .ep-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }

    .ep-lesson-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 12px; font-weight: 600;
    }
    .ep-material-name { font-weight: 600; font-size: 14px; color: #16143a; }

    .ep-actions { display: flex; gap: 7px; align-items: center; }

    .ep-btn-action {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 13px; border-radius: 7px; font-size: 13px;
        font-weight: 600; text-decoration: none; transition: all .15s;
        white-space: nowrap; cursor: pointer; border: 1.5px solid transparent;
    }
    .ep-btn-analysis { border-color: #93c5fd; color: #1d4ed8; background: #eff6ff; }
    .ep-btn-analysis:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
    .ep-btn-del { border-color: #fca5a5; color: #dc2626; background: #fef2f2; }
    .ep-btn-del:hover { background: #dc2626; color: #fff; border-color: #dc2626; }

    .ep-empty { padding: 52px 24px; text-align: center; }
    .ep-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ep-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .ep-empty-sub { font-size: 14px; color: #9d99c4; }

    /* ── Modal ── */
    .ep-modal-backdrop {
        position: fixed; inset: 0; background: rgba(22,20,58,.35);
        z-index: 1040; display: none; align-items: center; justify-content: center;
    }
    .ep-modal-backdrop.show { display: flex; }
    .ep-modal {
        background: #fff; border-radius: 16px; width: 100%; max-width: 440px;
        box-shadow: 0 8px 32px rgba(83,74,183,.18); overflow: hidden;
        margin: 16px;
    }
    .ep-modal-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 24px; border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }
    .ep-modal-title { font-size: 15px; font-weight: 700; color: #16143a; }
    .ep-modal-close {
        width: 28px; height: 28px; border-radius: 7px; border: none;
        background: transparent; cursor: pointer; display: flex;
        align-items: center; justify-content: center; color: #9d99c4;
        transition: background .15s;
    }
    .ep-modal-close:hover { background: #f0edfb; color: #534ab7; }
    .ep-modal-body { padding: 20px 24px; }
    .ep-modal-footer {
        display: flex; gap: 10px; justify-content: flex-end;
        padding: 14px 24px; border-top: 1px solid #f0edfb; background: #faf9ff;
    }

    .ep-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 16px; }
    .ep-field:last-child { margin-bottom: 0; }
    .ep-field-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ep-field-select {
        width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8;
        border-radius: 10px; padding: 10px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px; outline: none;
        transition: border-color .18s, box-shadow .18s;
    }
    .ep-field-select:focus { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }

    .ep-validation-msg { font-size: 12px; color: #dc2626; margin-top: 6px; display: none; }

    .ep-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 9px 20px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ep-btn-save:hover { background: #3f36a0; }
    .ep-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 9px 18px; font-size: 13px; font-weight: 500;
        cursor: pointer; font-family: 'Inter', sans-serif; transition: all .18s;
    }
    .ep-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
</style>

<div class="ep-root">

    <div class="ep-header">
        <div class="ep-title">{{ __('list material tes') }}</div>
        <a href="{{ route('asesor.ujian.soal.add', $data->id) }}" class="ep-btn-add">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            {{ __('add materials') }}
        </a>
    </div>

    <div class="ep-card">
        @include('page.asesor.ujian.sub_menu')

        <div class="table-responsive">
            <table class="ep-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">{{ __('lesson') }}</th>
                        <th>{{ __('material') }}</th>
                        @if ($data->type_latihan == 0)
                            <th width="18%" style="text-align:right">{{ __('overlapping analysis') }}</th>
                        @endif
                        <th width="12%" style="text-align:right">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp

                    @if ($dataSoals->first() != null)
                        @foreach ($dataSoals as $item)
                            <tr>
                                <td><span class="ep-no">{{ $no }}</span></td>
                                <td>
                                    <span class="ep-lesson-tag">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                        </svg>
                                        {{ $item->name_lesson }}
                                    </span>
                                </td>
                                <td><span class="ep-material-name">{{ $item->name }}</span></td>
                                @if ($data->type_latihan == 0)
                                    <td style="text-align:right">
                                        <div class="ep-actions" style="justify-content:flex-end">
                                            <a href="#" class="ep-btn-action ep-btn-analysis"
                                                data-material-id="{{ $item->id_material }}"
                                                onclick="openFilterModal(this)">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                                                </svg>
                                                {{ __('overlapping analysis') }}
                                            </a>
                                        </div>
                                    </td>
                                @endif
                                <td>
                                    <div class="ep-actions" style="justify-content:flex-end">
                                        <a href="{{ route('asesor.ujian.soal.remove', [$data->id, $item->id_material]) }}"
                                            class="ep-btn-action ep-btn-del"
                                            onclick="return confirm('{{ __('yakin') }}?')">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                                            </svg>
                                            {{ __('delete') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @php $no++; @endphp
                        @endforeach
                    @else
                        <tr>
                            <td colspan="{{ $data->type_latihan == 0 ? 5 : 4 }}">
                                <div class="ep-empty">
                                    <div class="ep-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                        </svg>
                                    </div>
                                    <div class="ep-empty-title">{{ __('No materials available') }}</div>
                                    <div class="ep-empty-sub">Add a material to get started.</div>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ── Modal Filter ── --}}
<div class="ep-modal-backdrop" id="filterModal">
    <div class="ep-modal">
        <div class="ep-modal-header">
            <span class="ep-modal-title">{{ __('Select Filters') }}</span>
            <button class="ep-modal-close" onclick="closeFilterModal()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="ep-modal-body">
            <div class="ep-field">
                <label class="ep-field-label">{{ __('Select Class') }}</label>
                <select id="filterKelas" class="ep-field-select">
                    <option value="">Select Class</option>
                    @foreach ($kelas as $kelasItem)
                        <option value="{{ $kelasItem }}">{{ $kelasItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ep-field">
                <label class="ep-field-label">{{ __('Select Session') }}</label>
                <select id="filterSession" class="ep-field-select">
                    <option value="">Select Session</option>
                    @foreach ($sesi as $sessionItem)
                        <option value="{{ $sessionItem }}">{{ $sessionItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ep-validation-msg" id="validationMessage"></div>
        </div>
        <div class="ep-modal-footer">
            <button class="ep-btn-cancel" onclick="closeFilterModal()">{{ __('Close') }}</button>
            <button class="ep-btn-save" id="applyFilters">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Apply Filters
            </button>
        </div>
    </div>
</div>

<script>
    let currentMaterialId;

    function openFilterModal(el) {
        currentMaterialId = el.getAttribute('data-material-id');
        document.getElementById('validationMessage').style.display = 'none';
        document.getElementById('filterModal').classList.add('show');
    }

    function closeFilterModal() {
        document.getElementById('filterModal').classList.remove('show');
    }

    document.getElementById('filterModal').addEventListener('click', function(e) {
        if (e.target === this) closeFilterModal();
    });

    document.getElementById('applyFilters').addEventListener('click', function() {
        const selectedKelas   = document.getElementById('filterKelas').value;
        const selectedSession = document.getElementById('filterSession').value;
        const msg = document.getElementById('validationMessage');

        msg.style.display = 'none';
        msg.textContent   = '';

        if (!selectedKelas && !selectedSession) {
            msg.style.display = 'block';
            msg.textContent   = 'Please select at least one option: class or session.';
            return;
        }

        const ujianId = "{{ $data->id }}";
        window.location.href = `{{ url('asesor/ujian/soal/analys') }}/${ujianId}/${currentMaterialId}?kelas=${selectedKelas}&session=${selectedSession}`;
        closeFilterModal();
    });
</script>
<script src="{{ asset('assets/js/get_translation.js') }}"></script>
@endsection