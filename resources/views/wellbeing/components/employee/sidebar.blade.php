<aside id="employeeSidebar"
    class="fixed inset-y-0 left-0 z-50
    flex w-[260px] h-screen shrink-0 flex-col
    bg-emerald-950 text-white
    -translate-x-full transition-transform duration-300 ease-in-out

    lg:sticky lg:top-0 lg:z-auto
    lg:translate-x-0 lg:flex">
    {{-- BRAND --}}
    <div class="h-[82px] flex items-center px-7 border-b border-white/[0.08]">
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center relative overflow-hidden">
                {{-- <div class="absolute inset-0 bg-white/10 rounded-lg"></div> --}}

                <img src="{{ asset('assets/img/icon.png') }}" alt="Wellbeing"
                    class="w-12 h-12 object-contain opacity-90 relative z-10">
            </div>

            <div>
                <h1 class="text-[17px] font-semibold tracking-tight">
                    wellbeing<span class="text-[#A9C5AD]">.</span>
                </h1>
                <p class="text-[10px] tracking-[0.12em] uppercase text-[#AFC0B1] mt-0.5">
                    Employee Assistant
                </p>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <div class="flex-1 px-4 py-8">

        {{-- WORKSPACE --}}
        <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
            Workspace
        </p>

        <nav class="space-y-1">

            {{-- Dashboard --}}
            <a href="{{ route('wellbeing.employee.dashboard') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.employee.dashboard')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="shrink-0 transition-colors duration-200
                {{ request()->routeIs('wellbeing.employee.dashboard')
                    ? 'text-[#B9D4BD]'
                    : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                    <rect x="3" y="16" width="7" height="5" rx="1.5" />

                </svg>

                <span>Dashboard</span>

                @if (request()->routeIs('wellbeing.employee.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif

            </a>


            {{-- Wellbeing Check-in --}}
            <a href="{{ route('wellbeing.employee.checkin') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.employee.checkin*') || request()->routeIs('wellbeing.employee.assessment*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="shrink-0 transition-colors duration-200
                {{ request()->routeIs('wellbeing.employee.checkin*') || request()->routeIs('wellbeing.employee.assessment*')
                    ? 'text-[#B9D4BD]'
                    : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />

                </svg>

                <span>Wellbeing Check-in</span>

                @if (request()->routeIs('wellbeing.employee.checkin*') || request()->routeIs('wellbeing.employee.assessment*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif

            </a>


            {{-- Recommendations --}}
            <a href="{{ route('wellbeing.employee.recommendation') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.employee.recommendation*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="shrink-0 transition-colors duration-200
                {{ request()->routeIs('wellbeing.employee.recommendation*')
                    ? 'text-[#B9D4BD]'
                    : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                    <path d="m19 14 1.2 2.8L23 18l-2.8 1.2L19 22l-1.2-2.8L15 18l2.8-1.2L19 14Z" />

                </svg>

                <span>Recommendations</span>

                @if (request()->routeIs('wellbeing.employee.recommendation*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif

            </a>

            {{-- Wellbeing Programs --}}
            <a href="{{ route('wellbeing.employee.programs') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
    {{ request()->routeIs('wellbeing.employee.programs*')
        ? 'bg-white/[0.12] text-white font-medium shadow-sm'
        : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="shrink-0 transition-colors duration-200
        {{ request()->routeIs('wellbeing.employee.programs*')
            ? 'text-[#B9D4BD]'
            : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <rect x="3" y="4" width="18" height="17" rx="2" />
                    <path d="M8 2v4m8-4v4M3 10h18" />
                    <path d="m9 15 2 2 4-4" />

                </svg>

                <span>Wellbeing Programs</span>

                @if (request()->routeIs('wellbeing.employee.programs*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif

            </a>


            {{-- My History --}}
            <a href="{{ route('wellbeing.employee.history') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.employee.history*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="shrink-0 transition-colors duration-200
                {{ request()->routeIs('wellbeing.employee.history*')
                    ? 'text-[#B9D4BD]'
                    : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <path d="M3 3h18v18H3z" />
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />

                </svg>

                <span>My History</span>

                @if (request()->routeIs('wellbeing.employee.history*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif

            </a>



        </nav>


        {{-- ACCOUNT --}}
        <div class="mt-10">

            <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
                Account
            </p>

            <form action="{{ route('wellbeing.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="group w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="shrink-0 transition-colors duration-200 text-[#91A99A] group-hover:text-[#B9D4BD]">

                        <path d="M10 17l5-5-5-5" />
                        <path d="M15 12H3" />
                        <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7" />

                    </svg>

                    <span>Sign out</span>

                </button>
            </form>

        </div>

    </div>


    {{-- FOOTER --}}
    <div class="mt-auto px-5 pt-4 pb-5 border-t border-white/[0.08]">

        <div class="flex items-center gap-3 rounded-xl bg-white/[0.05] px-3 py-3">

            {{-- User Avatar --}}
            <div
                class="w-9 h-9 rounded-full bg-[#78947B]/25 flex items-center justify-center text-sm font-semibold text-[#C5D9C8] shrink-0">

                {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}

            </div>

            {{-- User Information --}}
            <div class="min-w-0 flex-1">

                <p class="text-[12px] font-medium text-white truncate">
                    {{ auth()->user()->name ?? 'Employee' }}
                </p>

                <p class="text-[10px] text-[#AFC0B1] mt-0.5">
                    Employee Account
                </p>

            </div>

            {{-- Online Status --}}
            <span class="w-2 h-2 rounded-full bg-[#91B99A] shrink-0"></span>

        </div>

        <p class="text-[10px] text-[#829788] text-center mt-3">
            Your wellbeing matters.
        </p>

    </div>

</aside>
