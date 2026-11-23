@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .las-root { font-family: 'Inter', sans-serif; }

    .las-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .las-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .las-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .las-table { width: 100%; border-collapse: collapse; }
    .las-table thead tr { border-bottom: 1px solid #f0edfb; }
    .las-table thead th {
        padding: 14px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .las-table tbody tr {
        border-bottom: 1px solid #f7f5fd; transition: background .12s;
    }
    .las-table tbody tr:last-child { border-bottom: none; }
    .las-table tbody tr:hover { background: #faf9ff; }
    .las-table tbody td {
        padding: 12px 22px; font-size: 15px;
        color: #16143a; vertical-align: middle;
    }

    /* Form Control Custom Style */
    .las-control {
        width: 100%; box-sizing: border-box;
        border: 1.5px solid #e2dff5; border-radius: 8px;
        padding: 8px 12px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a;
        background: #fff; transition: border-color .15s, box-shadow .15s;
    }
    .las-control:focus {
        outline: none; border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83,74,183,.12);
    }

    /* Button Custom Styles */
    .las-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 8px; font-size: 13px;
        font-weight: 600; text-decoration: none; transition: all .15s;
        white-space: nowrap; cursor: pointer; border: 1.5px solid transparent;
        font-family: 'Inter', sans-serif; background: none;
    }
    
    .las-btn-primary { background: #534ab7; color: #fff; }
    .las-btn-primary:hover { background: #3f36a0; }

    .las-btn-secondary { border-color: #e2dff5; color: #6b6699; background: #fff; }
    .las-btn-secondary:hover { background: #faf9ff; border-color: #c0bce0; color: #16143a; }

    .las-btn-success-outline { border-color: #22c55e; color: #16a34a; background: #f0fdf4; }
    .las-btn-success-outline:hover { background: #16a34a; color: #fff; border-color: #16a34a; }

    .las-btn-danger-outline { border-color: #fca5a5; color: #dc2626; background: #fef2f2; padding: 6px 12px; font-size: 12px; }
    .las-btn-danger-outline:hover { background: #dc2626; color: #fff; border-color: #dc2626; }

    .las-action-area {
        padding: 18px 22px; border-top: 1px solid #f0edfb;
        background: #faf9ff; display: flex; gap: 10px;
    }
</style>

<div class="las-root">

    <div class="las-header">
        <div class="las-title">{{ __('Edit Adaptive Learning Settings') }}</div>
    </div>

    <div class="las-card">
        <form action="{{ route('asesor.adaptive.update') }}" method="POST">
            @csrf

            <div class="table-responsive">
                <table class="las-table">
                    <thead>
                        <tr>
                            <th width="35%">{{ __('nama') }}</th>
                            <th width="20%">{{ __('Steps') }}</th>
                            <th width="20%">{{ __('Waktu (detik)') }}</th>
                            <th width="20%">{{ __('Poin') }}</th>
                            <th width="5%" style="text-align: center;">{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="adaptive-rows">
                        {{-- ROW DATA LAMA --}}
                        @foreach ($datas as $data)
                            <tr>
                                <td>
                                    <input type="hidden"
                                           name="kategori[{{ $data->id }}][id]"
                                           value="{{ $data->id }}">
                                    <input type="text"
                                           name="kategori[{{ $data->id }}][nama]"
                                           class="las-control"
                                           value="{{ $data->nama }}"
                                           required>
                                </td>
                                <td>
                                    <input type="number"
                                           name="kategori[{{ $data->id }}][step]"
                                           class="las-control"
                                           value="{{ $data->step }}"
                                           required>
                                </td>
                                <td>
                                    <input type="number"
                                           name="kategori[{{ $data->id }}][waktu]"
                                           class="las-control"
                                           value="{{ $data->waktu }}"
                                           required>
                                </td>
                                <td>
                                    <input type="number"
                                           name="kategori[{{ $data->id }}][poin]"
                                           class="las-control"
                                           value="{{ $data->poin }}"
                                           required>
                                </td>
                                <td style="text-align: center;">
                                    <input type="hidden"
                                           name="kategori[{{ $data->id }}][delete]"
                                           value="0"
                                           class="delete-flag">

                                    <button type="button" class="las-btn las-btn-danger-outline btn-delete-row">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                        </svg>
                                        {{ __('delete') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tombol tambah baris baru --}}
            <div style="padding: 16px 22px;">
                <button type="button" class="las-btn las-btn-success-outline" id="add-row">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    {{ __('Add Adaptive Category') }}
                </button>
            </div>

            {{-- Tombol Aksi Simpan / Batal di Bagian Bawah --}}
            <div class="las-action-area">
                <button type="submit" class="las-btn las-btn-primary">{{ __('save') }}</button>
                <a href="{{ route('asesor.adaptive.index') }}" class="las-btn las-btn-secondary">{{ __('cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js_admin')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let newIndex = 0;
        const tbody = document.getElementById('adaptive-rows');
        const addBtn = document.getElementById('add-row');

        addBtn.addEventListener('click', function () {
            const tr = document.createElement('tr');

            tr.innerHTML = `
                <td>
                    <input type="text"
                           name="new[${newIndex}][nama]"
                           class="las-control"
                           required>
                </td>
                <td>
                    <input type="number"
                           name="new[${newIndex}][step]"
                           class="las-control"
                           required>
                </td>
                <td>
                    <input type="number"
                           name="new[${newIndex}][waktu]"
                           class="las-control"
                           required>
                </td>
                <td>
                    <input type="number"
                           name="new[${newIndex}][poin]"
                           class="las-control"
                           required>
                </td>
                <td style="text-align: center;">
                    <button type="button" class="las-btn las-btn-danger-outline remove-row">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                        </svg>
                        Delete
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            newIndex++;
        });

        tbody.addEventListener('click', function (e) {
            const target = e.target.closest('.remove-row, .btn-delete-row');
            if (!target) return;

            if (target.classList.contains('remove-row')) {
                target.closest('tr').remove();
                return;
            }

            if (target.classList.contains('btn-delete-row')) {
                const tr = target.closest('tr');
                const deleteFlag = tr.querySelector('input.delete-flag');
                if (deleteFlag) {
                    deleteFlag.value = 1;
                }

                tr.style.display = 'none';
            }
        });
    });
</script>
@endsection