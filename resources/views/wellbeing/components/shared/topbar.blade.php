
@php
    $workspaceRole = $workspaceRole ?? 'Employee';

    $accountLabel =
        $accountLabel ??
        match ($workspaceRole) {
            'HR' => 'Human Resources',
            'Organization Admin' => 'Organization Administrator',
            default => 'Employee Account',
        };
@endphp

<header
    class="sticky top-0 z-30 h-[76px]
    bg-white/95 backdrop-blur-sm
    border-b border-[#E9EDE8]
    flex items-center justify-between
    px-5 sm:px-8 lg:px-10">

    {{-- LEFT --}}
    <div class="flex items-center gap-4 min-w-0">

        {{-- HAMBURGER MOBILE --}}
        <button id="sidebarToggle" type="button" aria-label="Toggle sidebar" aria-controls="employeeSidebar"
            aria-expanded="false"
            class="lg:hidden w-10 h-10 shrink-0
            flex items-center justify-center
            rounded-xl text-[#263B32]
            hover:bg-[#E8EFE7]
            transition-colors duration-200">

            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                <line x1="4" y1="6" x2="20" y2="6" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="18" x2="20" y2="18" />

            </svg>
        </button>

        {{-- PAGE INFORMATION --}}
        <div class="min-w-0">

            <div class="flex items-center gap-2 mb-1">

                <span class="text-[10px] font-medium uppercase tracking-[0.13em] text-[#91A99A]">
                    Workspace
                </span>

                <span class="text-[10px] text-[#C5CEC6]">/</span>

                <span class="text-[10px] font-medium text-[#78947B]">
                    {{ $workspaceRole }}
                </span>

            </div>

            <h1 class="text-[16px] font-semibold tracking-tight text-[#263B32] truncate">
                @yield('page-title', 'Dashboard')
            </h1>

        </div>
    </div>

    {{-- USER PROFILE --}}
    <div class="flex items-center gap-3 sm:gap-4 shrink-0">

        <div class="hidden sm:block text-right">

            <p class="text-[12px] font-semibold text-[#34443A]">
                {{ auth()->user()->nama ?? $workspaceRole }}
            </p>

            <p class="text-[10px] text-[#929B93] mt-0.5">
                {{ $accountLabel }}
            </p>

        </div>

        <div
            class="w-10 h-10 rounded-full
            bg-[#E8EFE7] border border-[#DCE7DC]
            flex items-center justify-center
            text-[#426B53] text-sm font-semibold">

            {{ strtoupper(substr(auth()->user()->nama ?? $workspaceRole, 0, 1)) }}

        </div>

    </div>

</header>
