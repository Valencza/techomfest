@extends('layouts.app')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .lb-root { font-family: 'Inter', sans-serif; }
    .lb-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .lb-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
    .lb-btn-back { display:inline-flex; align-items:center; gap:6px; background:#f4f3fb; color:#534ab7; border:1.5px solid #e2dff5; border-radius:10px; padding:9px 16px; font-size:13px; font-weight:600; text-decoration:none; transition:all .2s; white-space:nowrap; }
    .lb-btn-back:hover { background:#ede9ff; border-color:#534ab7; color:#534ab7; }
    .lb-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
    .lb-toolbar { padding:16px 22px; border-bottom:1px solid #f0edfb; background:#faf9ff; display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px; }
    .lb-filters { display:flex; gap:16px; flex-wrap:wrap; flex:1; }
    .lb-filter-group { display:flex; flex-direction:column; gap:5px; min-width:180px; flex:1; }
    .lb-filter-label { font-size:12px; font-weight:700; color:#9d99c4; text-transform:uppercase; letter-spacing:.06em; }
    .lb-select-wrap { position:relative; }
    .lb-select {
        width:100%; padding:9px 36px 9px 12px; border:1.5px solid #e2dff5; border-radius:9px;
        font-size:14px; font-family:'Inter',sans-serif; color:#16143a; background:#fff; outline:none;
        transition:border-color .18s,box-shadow .18s; appearance:none;
        background-image:url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 7L11 1' stroke='%239d99c4' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat:no-repeat; background-position:right 12px center;
    }
    .lb-select:focus { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
    .lb-challenge-wrap { display:flex; flex-direction:column; gap:5px; }
    .lb-challenge-label { font-size:12px; font-weight:700; color:#9d99c4; text-transform:uppercase; letter-spacing:.06em; }
    .lb-challenge-tabs { display:flex; gap:6px; flex-wrap:wrap; }
    .lb-tab { display:inline-flex; align-items:center; gap:6px; padding:8px 14px; border-radius:9px; font-size:13px; font-weight:600; cursor:pointer; transition:all .15s; border:1.5px solid #e2dff5; color:#9d99c4; background:#fff; white-space:nowrap; }
    .lb-tab:hover { border-color:#534ab7; color:#534ab7; background:#f0edfb; }
    .lb-tab.active { background:#534ab7; color:#fff; border-color:#534ab7; }
    .lb-tab svg { opacity:.7; }
    .lb-tab.active svg { opacity:1; }
    .lb-table-wrap { overflow-x:auto; }
    #table-rank { width:100%; border-collapse:collapse; font-family:'Inter',sans-serif; }
    #table-rank thead tr { border-bottom:1px solid #f0edfb; }
    #table-rank thead th { padding:11px 22px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; white-space:nowrap; }
    #table-rank tbody tr { border-bottom:1px solid #f7f5fd; transition:background .12s; }
    #table-rank tbody tr:last-child { border-bottom:none; }
    #table-rank tbody tr:hover { background:#faf9ff; }
    #table-rank tbody td { padding:12px 22px; font-size:14px; color:#16143a; vertical-align:middle; }
</style>

<div class="lb-root">

    <div class="lb-header">
        <div class="lb-title">{{ __('gamification.leaderboard') }}</div>
        <a href="{{ route('asesor.gamification.index') }}" class="lb-btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            {{ __('Back') }}
        </a>
    </div>

    <div class="lb-card">

        <div class="lb-toolbar">
            <div class="lb-filters">
                <div class="lb-filter-group">
                    <div class="lb-filter-label">{{ __('material') }}</div>
                    <div class="lb-select-wrap">
                        {!! Form::select('materials', ['all' => 'All Materials'] + $materials, old('materials'), [
                            'class' => 'lb-select nav-form this-material',
                            'required' => 'required',
                            'id' => 'materials-selected',
                            'onchange' => 'fetchRankData()',
                        ]) !!}
                    </div>
                </div>
                <div class="lb-filter-group">
                    <div class="lb-filter-label">{{ __('kelas') }}</div>
                    <div class="lb-select-wrap">
                        {!! Form::select('class', ['all' => 'All Classes'] + $class, old('class'), [
                            'class' => 'lb-select nav-form this-material',
                            'required' => 'required',
                            'id' => 'class-selected',
                            'onchange' => 'fetchRankData()',
                        ]) !!}
                    </div>
                </div>
            </div>

            <div class="lb-challenge-wrap">
                <div class="lb-challenge-label">Challenge Type</div>
                <div class="lb-challenge-tabs">
                    <button type="button" class="lb-tab" id="tab-reguler" onclick="setChallenge('reguler')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Reguler
                    </button>
                    <button type="button" class="lb-tab" id="tab-top" onclick="setChallenge('top')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
                        Peak
                    </button>
                    <button type="button" class="lb-tab" id="tab-bottom" onclick="setChallenge('bottom')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                        Comeback
                    </button>
                </div>
            </div>
        </div>

        <form action="" method="get" id="type-challenge-form" class="d-none">
            {!! Form::hidden('type', request('type', 'reguler'), ['id' => 'type-challenge-hidden']) !!}
        </form>

        <div class="lb-table-wrap">
            <table id="table-rank">
                <thead>
                    <tr>
                        <th class="rank">Rank</th>
                        <th class="username">{{ __('nama') }}</th>
                        <th class="xp_point text-center" id="th-point"></th>
                        <th class="xp_point">{{ __('gamification.record practice') }}</th>
                        <th class="xp_point text-center">{{ __('gamification.level') }}</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/css/leaderboard/style_leaderboard.css') }}">
<script src="{{ asset('assets/js/asesor/gamification/leaderboard.js') }}"></script>
<script>
    function setChallenge(type) {
        document.getElementById('type-challenge-hidden').value = type;
        document.querySelectorAll('.lb-tab').forEach(t => t.classList.remove('active'));
        document.getElementById('tab-' + type).classList.add('active');
        updateDropdownTitleAndFetch();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const currentType = urlParams.get('type') || 'reguler';

        document.getElementById('type-challenge-hidden').value = currentType;
        document.querySelectorAll('.lb-tab').forEach(t => t.classList.remove('active'));
        const activeTab = document.getElementById('tab-' + currentType);
        if (activeTab) activeTab.classList.add('active');

        if (!urlParams.has('type')) {
            document.getElementById('type-challenge-form').submit();
            return;
        }

        updateDropdownTitleAndFetch();
    });
</script>
@endsection