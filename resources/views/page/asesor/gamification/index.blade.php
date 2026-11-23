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
    .ll-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .ll-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 14px;
    }

    .ll-menu-item {
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; gap: 12px;
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; padding: 24px 12px;
        text-decoration: none; text-align: center;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
        transition: all .18s;
    }
    .ll-menu-item:hover {
        border-color: #c4bef0;
        box-shadow: 0 4px 14px rgba(83,74,183,.12);
        transform: translateY(-2px);
    }

    .ll-menu-icon {
        width: 52px; height: 52px; border-radius: 14px;
        background: #ede9ff; color: #534ab7;
        display: flex; align-items: center; justify-content: center;
    }

    .ll-menu-label {
        font-size: 13px; font-weight: 700;
        color: #16143a; line-height: 1.4;
    }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('gamification') }}</div>
    </div>

    <div class="ll-grid">

        <a href="{{ route('asesor.gamification.title.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.title') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.level.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.level') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.avatar.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/>
                </svg>
            </div>
            <div class="ll-menu-label">Avatar</div>
        </a>

        <a href="{{ route('asesor.gamification.badge.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.badge') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.setup-point.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.setup poin') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.task.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.task') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.mission.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2 3 14h9l-1 8 10-12h-9z"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.mission') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.leaderboard') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                </svg>
            </div>
            <div class="ll-menu-label">{{ __('gamification.leaderboard') }}</div>
        </a>

        <a href="{{ route('asesor.gamification.battle-exam.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                </svg>
            </div>
            <div class="ll-menu-label">Battle Exam</div>
        </a>

        <a href="{{ route('asesor.gamification.frame.index') }}" class="ll-menu-item">
            <div class="ll-menu-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="9" cy="9" r="2"/>
                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                </svg>
            </div>
            <div class="ll-menu-label">Avatar Frame</div>
        </a>

    </div>
</div>
@endsection