<aside class="hidden lg:flex w-[260px] shrink-0 h-screen sticky top-0 self-start flex-col bg-[#263B32] text-white">

    {{-- BRAND --}}
    <div class="h-[76px] flex items-center px-6 border-b border-white/[0.08]">

        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center mr-3">
            <span class="text-lg text-[#B9D0B8]">✧</span>
        </div>

        <div>
            <h1 class="text-sm font-semibold tracking-wide">
                Wellbeing
            </h1>

            <p class="text-[10px] text-white/50 mt-0.5">
                HR Workspace
            </p>
        </div>

    </div>


    {{-- NAVIGATION LABEL --}}
    <div class="px-5 pt-7 pb-3">
        <p class="text-[9px] font-semibold tracking-[0.16em] uppercase text-white/40">
            Workspace
        </p>
    </div>


    {{-- MAIN NAVIGATION --}}
    <nav class="flex-1 px-3 space-y-1">

        {{-- DASHBOARD --}}
        <a href="{{ route('hr.dashboard') }}"
            class="flex items-center gap-3 px-3 py-3 rounded-xl text-xs font-medium transition
            {{ request()->routeIs('hr.dashboard') ? 'bg-white/10 text-white' : 'text-white/65 hover:bg-white/[0.06] hover:text-white' }}">

            <span class="w-5 text-center text-base">▦</span>

            Dashboard
        </a>


        {{-- WELLBEING INSIGHTS --}}
        <a href="{{ route('hr.insights') }}"
            class="flex items-center gap-3 px-3 py-3 rounded-xl text-xs font-medium transition
            {{ request()->routeIs('hr.insights*') ? 'bg-white/10 text-white' : 'text-white/65 hover:bg-white/[0.06] hover:text-white' }}">

            <span class="w-5 text-center text-base">⌁</span>

            Wellbeing Insights
        </a>


        {{-- REPORTS --}}
        <a href="{{ route('hr.reports') }}"
            class="flex items-center gap-3 px-3 py-3 rounded-xl text-xs font-medium transition
            {{ request()->routeIs('hr.reports*') ? 'bg-white/10 text-white' : 'text-white/65 hover:bg-white/[0.06] hover:text-white' }}">

            <span class="w-5 text-center text-base">▤</span>

            Reports
        </a>


        {{-- WELLBEING PROGRAMS --}}
        <a href="{{ route('hr.programs') }}"
            class="flex items-center gap-3 px-3 py-3 rounded-xl text-xs font-medium transition
            {{ request()->routeIs('hr.programs*') ? 'bg-white/10 text-white' : 'text-white/65 hover:bg-white/[0.06] hover:text-white' }}">

            <span class="w-5 text-center text-base">✧</span>

            Wellbeing Programs
        </a>

    </nav>


    {{-- PRIVACY INFORMATION --}}
    <div class="mx-4 mb-4 p-3 rounded-xl bg-white/[0.06] border border-white/[0.07]">

        <div class="flex items-center gap-2 mb-2">
            <span class="text-sm text-[#B9D0B8]">♧</span>

            <p class="text-[10px] font-semibold text-white/80">
                Employee privacy
            </p>
        </div>

        <p class="text-[9px] leading-relaxed text-white/45">
            Individual wellbeing records remain private.
            Only aggregated organizational insights are available.
        </p>

    </div>


    {{-- PROFILE FOOTER --}}
    <div class="mt-auto px-5 pt-4 pb-5 border-t border-white/[0.08]">

        <div class="flex items-center gap-3">

            <div
                class="w-9 h-9 shrink-0 rounded-full bg-[#78947B] flex items-center justify-center text-xs font-semibold text-white">
                {{ strtoupper(substr(auth()->user()->nama ?? 'HR', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold text-white truncate">
                    {{ auth()->user()->nama ?? 'HR User' }}
                </p>

                <p class="text-[10px] text-white/45 mt-0.5">
                    Human Resources
                </p>
            </div>

        </div>

    </div>

</aside>
