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

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }
    .ll-card-body { padding: 28px; }

    .ll-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }
    .ll-detail-item { display: flex; flex-direction: column; gap: 6px; }
    .ll-detail-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-detail-value { font-size: 15px; font-weight: 600; color: #16143a; }

    .ll-status {
        display: inline-flex; align-items: center; gap: 5px;
        border-radius: 100px; padding: 4px 12px; width: fit-content;
        font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .03em;
    }
    .ll-status-active { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .ll-status-inactive { background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; }

    .ll-type-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 5px 12px;
        font-size: 13px; font-weight: 600; width: fit-content;
    }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">Battle Exam Detail</div>
    </div>

    <div class="ll-card">
        @include('page.asesor.gamification.battle-exam.sub_menu')

        <div class="ll-card-body">
            <div class="ll-detail-grid">

                <div class="ll-detail-item">
                    <span class="ll-detail-label">Battle Exam Name</span>
                    <span class="ll-detail-value">{{ $data->nama_ujian }}</span>
                </div>

                <div class="ll-detail-item">
                    <span class="ll-detail-label">Battle Exam Type</span>
                    <span class="ll-type-badge">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                        </svg>
                        @if (explode('_', $data->battle_exam)[0] === 'top')
                            Peak Challenge - Top {{ explode('_', $data->battle_exam)[1] }} Players
                        @elseif (explode('_', $data->battle_exam)[0] === 'bottom')
                            Comeback Challenge - Bottom {{ explode('_', $data->battle_exam)[1] }} Players
                        @endif
                    </span>
                </div>

                <div class="ll-detail-item">
                    <span class="ll-detail-label">Status Battle Exam</span>
                    @if ($data->status == 1)
                        <span class="ll-status ll-status-active">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ __('activated') }}
                        </span>
                    @else
                        <span class="ll-status ll-status-inactive">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/></svg>
                            {{ __('non activated') }}
                        </span>
                    @endif
                </div>

                <div class="ll-detail-item">
                    <span class="ll-detail-label">{{ __('waktu pengerjaan') }}</span>
                    <span class="ll-detail-value">{{ $data->waktu }} {{ __('minute') }}</span>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection