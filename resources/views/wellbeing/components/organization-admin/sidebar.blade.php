<aside id="organizationAdminSidebar"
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
                    ADMINISTRATOR ORGANISASI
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
            <a href="{{ route('wellbeing.admin.dashboard') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.admin.dashboard')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.admin.dashboard') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>

                <span>Dasbor</span>

                @if (request()->routeIs('wellbeing.admin.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- ORGANIZATIONS --}}
            <a href="{{ route('wellbeing.admin.organizations.index') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.admin.organizations.*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.admin.organizations.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <path d="M9 21V9h6v12" />
                    <path d="M7 6h2" />
                    <path d="M15 6h2" />
                    <path d="M7 12h2" />
                    <path d="M15 12h2" />
                    <path d="M7 16h2" />
                    <path d="M15 16h2" />
                </svg>

                <span>Organisasi</span>

                @if (request()->routeIs('wellbeing.admin.organizations.*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- DEPARTMENTS --}}
            <a href="{{ route('wellbeing.admin.departments.index') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.admin.departments.*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.admin.departments.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <path d="M3 9h18" />
                    <path d="M9 9v12" />
                    <path d="M15 9v12" />
                </svg>

                <span>Departemen</span>

                @if (request()->routeIs('wellbeing.admin.departments.*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

            {{-- MEMBERS --}}
            <a href="{{ route('wellbeing.admin.members.index') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.admin.members.*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.admin.members.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="10" cy="7" r="4" />
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>

                <span>Anggota</span>

                @if (request()->routeIs('wellbeing.admin.members.*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

        </nav>

        {{-- CONFIGURATION --}}
        <div class="mt-10">

            <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
                Konfigurasi
            </p>

            <a href="{{ route('wellbeing.admin.settings') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
            {{ request()->routeIs('wellbeing.admin.settings*')
                ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    class="w-5 h-5 shrink-0 {{ request()->routeIs('wellbeing.admin.settings*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06-1.7 2.94-.08-.02a1.65 1.65 0 0 0-1.77.5l-.05.07h-3.4l-.05-.07a1.65 1.65 0 0 0-1.77-.5l-.08.02-1.7-2.94.06-.06A1.65 1.65 0 0 0 7.6 15l-.07-.04v-3.4L7.6 11.5a1.65 1.65 0 0 0-.33-1.82l-.06-.06 1.7-2.94.08.02a1.65 1.65 0 0 0 1.77-.5l.05-.07h3.4l.05.07a1.65 1.65 0 0 0 1.77.5l.08-.02 1.7 2.94-.06.06A1.65 1.65 0 0 0 19.4 11.5l.07.04v3.4z" />
                </svg>

                <span>Pengaturan Organisasi</span>

                @if (request()->routeIs('wellbeing.admin.settings*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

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
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[12px] font-medium text-white truncate">
                    {{ auth()->user()->name ?? 'Admin User' }}
                </p>

                <p class="text-[10px] text-[#AFC0B1] mt-0.5">
                    Administratoristrator Organisasi
                </p>
            </div>

            <span class="w-2 h-2 rounded-full bg-[#91B99A]"></span>

        </div>

        <p class="text-[10px] text-[#829788] text-center mt-3">
            Your wellbeing matters.
        </p>
    </div>
</aside>
