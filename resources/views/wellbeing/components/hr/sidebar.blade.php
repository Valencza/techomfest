<aside id="hrSidebar"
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
                    RUANG KERJA SDM
                </p>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <div class="flex-1 px-4 py-8">
        <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
            Ruang Kerja
        </p>
        <nav class="space-y-1">
            {{-- DASHBOARD --}}
            <a href="{{ route('wellbeing.hr.dashboard') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.hr.dashboard')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.hr.dashboard') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>

                <span>Dasbor</span>

                @if (request()->routeIs('wellbeing.hr.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- WELLBEING INSIGHTS --}}
            <a href="{{ route('wellbeing.hr.insights') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.hr.insights*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.hr.insights*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <path d="M3 3v18h18" />
                    <path d="m7 14 4-4 4 3 5-7" />
                    <circle cx="7" cy="14" r="1" />
                    <circle cx="11" cy="10" r="1" />
                    <circle cx="15" cy="13" r="1" />
                    <circle cx="20" cy="6" r="1" />
                </svg>

                <span>Wawasan Kesejahteraan</span>

                @if (request()->routeIs('wellbeing.hr.insights*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- REPORTS --}}
            <a href="{{ route('wellbeing.hr.reports') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.hr.reports*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.hr.reports*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <path d="M14 2v6h6" />
                    <path d="M8 13h8" />
                    <path d="M8 17h8" />
                    <path d="M8 9h2" />
                </svg>

                <span>Laporan</span>

                @if (request()->routeIs('wellbeing.hr.reports*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- WELLBEING PROGRAMS --}}

            <a href="{{ route('wellbeing.hr.programs') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
    {{ request()->routeIs('wellbeing.hr.programs*')
        ? 'bg-white/[0.12] text-white font-medium shadow-sm'
        : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.hr.programs*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">

                    <path
                        d="M12 21s-8.5-4.8-8.5-11A4.5 4.5 0 0 1 12 7.5 4.5 4.5 0 0 1 20.5 10C20.5 16.2 12 21 12 21Z" />
                    <path d="M7.5 12h2.5l1.5-3 2.5 6 1.5-3h1.5" />
                </svg>

                <span>Program Kesejahteraan</span>

                @if (request()->routeIs('wellbeing.hr.programs*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

        </nav>
        {{-- PRIVACY INFORMATION --}}
        <div class="mt-10 rounded-xl bg-white/[0.05] border border-white/[0.08] p-3">
            <div class="flex items-center gap-2 mb-2">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-4 h-4 text-[#B9D4BD] shrink-0">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>

                <p class="text-[11px] font-semibold text-white/85">
                    Privasi Karyawan
                </p>
            </div>

            <p class="text-[10px] leading-relaxed text-[#AFC0B1]">
                Individual wellbeing records remain private.
                Only aggregated organizational insights are available.
            </p>
        </div>
        {{-- ACCOUNT --}}
        <div class="mt-8">

            <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
                Akun
            </p>

            <form action="{{ route('wellbeing.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="group w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                        class="w-5 h-5 shrink-0 text-[#91A99A] group-hover:text-[#B9D4BD]">
                        <path d="M10 17l5-5-5-5" />
                        <path d="M15 12H3" />
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                    </svg>

                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
    {{-- FOOTER --}}
    <div class="mt-auto px-5 pt-4 pb-5 border-t border-white/[0.08]">

        <div class="flex items-center gap-3 rounded-xl bg-white/[0.05] px-3 py-3">

            <div
                class="w-9 h-9 rounded-full bg-[#78947B]/25 flex items-center justify-center text-sm font-semibold text-[#C5D9C8]">
                {{ strtoupper(substr(auth()->user()->name ?? 'H', 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[12px] font-medium text-white truncate">
                    {{ auth()->user()->name ?? 'HR User' }}
                </p>
                <p class="text-[10px] text-[#AFC0B1] mt-0.5">
                    Sumber Daya Manusia
                </p>
            </div>

            <span class="w-2 h-2 rounded-full bg-[#91B99A]"></span>
        </div>

        <p class="text-[10px] text-[#829788] text-center mt-3">
            Your wellbeing matters.
        </p>
    </div>
</aside>
