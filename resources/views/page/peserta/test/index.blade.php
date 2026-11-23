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

    .ll-alert {
        padding: 12px 14px; border-radius: 10px; font-size: 13.5px;
        font-weight: 500; margin-bottom: 16px;
        display: flex; align-items: center; gap: 8px;
    }
    .ll-alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
    .ll-alert-danger  { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .ll-toolbar {
        display: flex; align-items: center; justify-content: flex-end;
        flex-wrap: wrap; gap: 10px; padding: 14px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }

    .ll-search {
        display: flex; align-items: center;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        overflow: hidden; background: #fff;
        transition: border-color .18s, box-shadow .18s;
    }
    .ll-search:focus-within { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ll-search input {
        border: none; outline: none; background: transparent;
        padding: 9px 14px; font-size: 14px;
        font-family: 'Inter', sans-serif; color: #16143a; width: 220px;
    }
    .ll-search input::placeholder { color: #c0bce0; }
    .ll-search button {
        border: none; background: transparent; padding: 9px 12px;
        cursor: pointer; color: #a8a4cc; display: flex; align-items: center;
        border-left: 1px solid #e2dff5; transition: all .15s;
    }
    .ll-search button:hover { background: #f0edfb; color: #534ab7; }

    .ll-table { width: 100%; border-collapse: collapse; }
    .ll-table thead tr { border-bottom: 1px solid #f0edfb; }
    .ll-table thead th {
        padding: 9px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .ll-table tbody tr { border-bottom: 1px solid #f7f5fd; transition: background .12s; }
    .ll-table tbody tr:last-child { border-bottom: none; }
    .ll-table tbody tr:hover { background: #faf9ff; }
    .ll-table tbody td { padding: 7px 22px; font-size: 14px; color: #16143a; vertical-align: middle; }

    .ll-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }

    .ll-type-tag {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 12px; font-weight: 600;
    }

    .ll-material-name { font-weight: 600; color: #16143a; }

    .ll-duration {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 13px; font-weight: 600; color: #6b68a8;
    }

    .ll-status {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 100px;
        font-size: 12px; font-weight: 600;
    }
    .ll-status-new      { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .ll-status-ongoing  { background: #fef9c3; color: #a16207; border: 1px solid #fef08a; }
    .ll-status-done     { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .ll-status-timeout  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    .ll-btn-start {
        display: inline-flex; align-items: center; gap: 6px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 8px; padding: 7px 16px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-start:hover { background: #3f36a0; color: #fff; }

    .ll-btn-continue {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fef9c3; color: #a16207;
        border: 1.5px solid #fef08a; border-radius: 8px;
        padding: 5px 13px; font-size: 13px; font-weight: 600;
        text-decoration: none; transition: all .15s;
    }
    .ll-btn-continue:hover { background: #f59e0b; color: #fff; border-color: #f59e0b; }

    .ll-empty { padding: 52px 24px; text-align: center; }
    .ll-empty-icon {
        width: 52px; height: 52px; margin: 0 auto 14px;
        background: #ede9ff; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ll-empty-title { font-size: 15px; font-weight: 700; color: #16143a; margin-bottom: 5px; }
    .ll-empty-sub { font-size: 14px; color: #9d99c4; }
</style>

<div class="ll-root">

    @if (session('notif'))
        <div class="ll-alert ll-alert-success">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('notif') }}
        </div>
    @endif
    @if (session('error'))
        <div class="ll-alert ll-alert-danger">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="ll-header">
        <div class="ll-title">{{ __('daftar test') }}</div>
    </div>

    <div class="ll-card">

        <div class="ll-toolbar">
            <form action="" method="get" style="display:flex">
                <div class="ll-search">
                    <input type="search" name="q" placeholder="{{ __('keyword') }}" value="{{ request('q') }}">
                    <button type="submit">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="ll-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">{{ __('Tipe Tes') }}</th>
                        <th width="25%">{{ __('material') }}</th>
                        <th width="12%">{{ __('Durasi') }}</th>
                        <th width="15%">Status</th>
                        <th width="18%">{{ __('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pivots as $i => $pivot)
                        @php
                            $key  = $pivot->id_jenis_test . '_' . $pivot->id_material;
                            $sesi = $sesiPeserta[$key] ?? null;
                        @endphp
                        <tr>
                            <td><span class="ll-no">{{ $i + 1 }}</span></td>
                            <td>
                                <span class="ll-type-tag">{{ $pivot->jenisTest->nama ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="ll-material-name">{{ $pivot->material->name ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="ll-duration">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    {{ $pivot->durasi_menit }} {{ __('menit') }}
                                </span>
                            </td>
                            <td>
                                @if (!$sesi)
                                    <span class="ll-status ll-status-new">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/></svg>
                                        {{ __('belum dikerjakan') }}
                                    </span>
                                @elseif ($sesi->status === 'ongoing')
                                    <span class="ll-status ll-status-ongoing">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        {{ __('sedang dikerjakan') }}
                                    </span>
                                @elseif ($sesi->status === 'submitted')
                                    <span class="ll-status ll-status-done">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ __('submitted') }}
                                    </span>
                                @elseif ($sesi->status === 'timeout')
                                    <span class="ll-status ll-status-timeout">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>
                                        {{ __('timeout') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    @if (!$sesi)
                                        <button class="ll-btn-start" type="button"
                                            onclick="konfirmasiMulai(
                                                '{{ route('peserta.test.mulai', [$pivot->id_jenis_test, $pivot->id_material]) }}',
                                                '{{ $pivot->material->name ?? '' }}',
                                                {{ $pivot->durasi_menit }}
                                            )">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                <polygon points="5 3 19 12 5 21 5 3"/>
                                            </svg>
                                            {{ __('start') }}
                                        </button>
                                    @elseif ($sesi->status === 'ongoing')
                                        <a href="{{ route('peserta.test.mulai', [$pivot->id_jenis_test, $pivot->id_material]) }}"
                                            class="ll-btn-continue">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                <polygon points="5 3 19 12 5 21 5 3"/>
                                            </svg>
                                            {{ __('continue exam') }}
                                        </a>
                                    @else
                                        <span style="color:#c4c0e8; font-size:18px;">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="ll-empty">
                                    <div class="ll-empty-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="ll-empty-title">{{ __('Belum ada test yang tersedia.') }}</div>
                                    <div class="ll-empty-sub">Silakan hubungi asesor Anda.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiMulai(url, namaMaterial, durasiMenit) {
        Swal.fire({
            title: '{{ __('Mulai Test?') }}',
            html: `{{ __('Kamu akan mengerjakan') }} <strong>${namaMaterial}</strong> {{ __('dengan waktu') }} <strong>${durasiMenit} {{ __('menit') }}</strong>.<br><br>{{ __('Setelah dimulai, waktu langsung berjalan dan tidak bisa diulang.') }}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('Ya, Mulai') }}',
            cancelButtonText: '{{ __('cancel') }}',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
@endsection