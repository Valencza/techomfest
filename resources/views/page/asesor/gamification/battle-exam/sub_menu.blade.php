<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .ed-subnav {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        padding: 14px 24px;
        border-bottom: 1px solid #f0edfb;
        background: #faf9ff;
    }

    .ed-subnav-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        text-decoration: none;
        transition: all .15s;
        border: 1.5px solid transparent;
        white-space: nowrap;
    }

    .ed-subnav-btn-primary {
        background: #534ab7;
        color: #fff;
        border-color: #534ab7;
    }

    .ed-subnav-btn-primary:hover {
        background: #3f36a0;
        color: #fff;
        border-color: #3f36a0;
    }

    .ed-subnav-btn-outline {
        background: #fff;
        color: #534ab7;
        border-color: #c4bef0;
    }

    .ed-subnav-btn-outline:hover {
        background: #ede9ff;
        color: #3f36a0;
        border-color: #534ab7;
    }
</style>

<div class="ed-subnav">
    <a href="{{ route('asesor.gamification.battle-exam.detil', $data->id) }}"
        class="ed-subnav-btn {{ request()->routeIs('asesor.gamification.battle-exam.detil') ? 'ed-subnav-btn-primary' : 'ed-subnav-btn-outline' }}">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        Battle Exam Detail
    </a>
    <a href="{{ route('asesor.gamification.battle-exam.peserta.index', $data->id) }}"
        class="ed-subnav-btn {{ request()->routeIs('asesor.gamification.battle-exam.peserta.*') ? 'ed-subnav-btn-primary' : 'ed-subnav-btn-outline' }}">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        {{ __('partcipant') }}
    </a>
    <a href="{{ route('asesor.gamification.battle-exam.soal.index', $data->id) }}"
        class="ed-subnav-btn {{ request()->routeIs('asesor.gamification.battle-exam.soal.*') ? 'ed-subnav-btn-primary' : 'ed-subnav-btn-outline' }}">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
        </svg>
        {{ __('materials') }}
    </a>
</div>