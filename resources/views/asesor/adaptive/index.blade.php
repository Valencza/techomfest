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

    .las-btn-edit {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 20px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: background .2s; white-space: nowrap;
    }
    .las-btn-edit:hover { background: #3f36a0; color: #fff; }

    .las-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .las-toolbar {
        padding: 18px 22px;
        border-bottom: 1px solid #f0edfb; background: #faf9ff;
    }
    .las-toolbar p {
        margin: 0; font-size: 14px; color: #6b6699; font-weight: 500;
    }
    .las-toolbar strong { color: #534ab7; font-weight: 600; }

    .las-table { width: 100%; border-collapse: collapse; }
    .las-table thead tr { border-bottom: 1px solid #f0edfb; }
    .las-table thead th {
        padding: 11px 22px; font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #9d99c4; background: #faf9ff; white-space: nowrap;
    }
    .las-table tbody tr {
        border-bottom: 1px solid #f7f5fd; transition: background .12s;
    }
    .las-table tbody tr:last-child { border-bottom: none; }
    .las-table tbody tr:hover { background: #faf9ff; }
    .las-table tbody td {
        padding: 15px 22px; font-size: 15px;
        color: #16143a; vertical-align: middle;
    }

    .las-no { font-size: 13px; font-weight: 600; color: #ccc8e8; }
    .las-category { font-weight: 600; font-size: 15px; color: #16143a; }
    
    .las-badge-step {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 10px;
        font-size: 13px; font-weight: 600;
    }
    .las-badge-time {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fffbeb; color: #b45309; border: 1px solid #fcd34d;
        border-radius: 7px; padding: 4px 10px;
        font-size: 13px; font-weight: 600;
    }
    .las-badge-point {
        display: inline-flex; align-items: center; gap: 4px;
        background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;
        border-radius: 7px; padding: 4px 10px;
        font-size: 13px; font-weight: 700;
    }
</style>

<div class="las-root">

    <div class="las-header">
        <div class="las-title">{{ __('Adaptive Learning Setting') }}</div>
        <a href="{{ route('asesor.adaptive.edit') }}" class="las-btn-edit">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            {{ __('Edit Semua Pengaturan') }}
        </a>
    </div>

    <div class="las-card">
        
        <div class="las-toolbar">
            <p>{{ __('Berikut adalah pengaturan') }} <strong>{{ __('kategori peserta') }}</strong> {{ __('berdasarkan performa:') }}</p>
        </div>

        <div class="table-responsive">
            <table class="las-table">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="32%">{{ __('Kategori') }}</th>
                        <th width="20%">{{ __('Steps') }}</th>
                        <th width="20%">{{ __('Waktu (detik)') }}</th>
                        <th width="20%">{{ __('Poin') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $data)
                        <tr>
                            <td><span class="las-no">{{ $loop->iteration }}</span></td>
                            <td><span class="las-category">{{ $data->nama }}</span></td>
                            <td>
                                <span class="las-badge-step">{{ $data->step }}</span>
                            </td>
                            <td>
                                <span class="las-badge-time">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    {{ $data->waktu }} s
                                </span>
                            </td>
                            <td>
                                <span class="las-badge-point">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                    {{ $data->poin }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection