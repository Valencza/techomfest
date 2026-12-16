<aside class="hidden lg:flex w-[260px] shrink-0 h-screen sticky top-0 self-start flex-col bg-[#263B32] text-white">

    {{-- BRAND --}}
    <div class="h-[82px] flex items-center px-7 border-b border-white/[0.08]">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#78947B]/20 flex items-center justify-center">
                <span class="text-[#B9D4BD] text-xl">✦</span>
            </div>

            <div>
                <h1 class="text-[17px] font-semibold tracking-tight">
                    wellbeing<span class="text-[#A9C5AD]">.</span>
                </h1>
                <p class="text-[10px] tracking-[0.12em] uppercase text-[#AFC0B1] mt-0.5">
                    Organization Admin
                </p>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <div class="flex-1 px-4 py-8">

        <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
            Workspace
        </p>

        <nav class="space-y-1">

            {{-- DASHBOARD --}}
            <a href="{{ route('wellbeing.admin.dashboard') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
                {{ request()->routeIs('wellbeing.admin.dashboard')
                    ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                    : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <span
                    class="w-5 text-center text-base {{ request()->routeIs('wellbeing.admin.dashboard') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    ▦
                </span>

                <span>Dashboard</span>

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

                <span
                    class="w-5 text-center text-base {{ request()->routeIs('wellbeing.admin.organizations.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    ▦
                </span>

                <span>Organizations</span>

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

                <span
                    class="w-5 text-center text-base {{ request()->routeIs('wellbeing.admin.departments.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    ▤
                </span>

                <span>Departments</span>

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

                <span
                    class="w-5 text-center text-base {{ request()->routeIs('wellbeing.admin.members.*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    ♙
                </span>

                <span>Members</span>

                @if (request()->routeIs('wellbeing.admin.members.*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

        </nav>

        {{-- CONFIGURATION --}}
        <div class="mt-10">

            <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
                Configuration
            </p>

            <a href="{{ route('wellbeing.admin.settings') }}"
                class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-all duration-200
                {{ request()->routeIs('wellbeing.admin.settings*')
                    ? 'bg-white/[0.12] text-white font-medium shadow-sm'
                    : 'text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white' }}">

                <span
                    class="w-5 text-center text-base {{ request()->routeIs('wellbeing.admin.settings*') ? 'text-[#B9D4BD]' : 'text-[#91A99A] group-hover:text-[#B9D4BD]' }}">
                    ⚙
                </span>

                <span>Organization Settings</span>

                @if (request()->routeIs('wellbeing.admin.settings*'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#B9D4BD]"></span>
                @endif
            </a>

        </div>

        {{-- ACCOUNT --}}
        <div class="mt-8">

            <p class="px-3 mb-4 text-[10px] font-semibold tracking-[0.16em] uppercase text-[#91A99A]">
                Account
            </p>

            <form action="{{ route('wellbeing.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="group w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-[13px] text-[#C5D1C7] hover:bg-white/[0.07] hover:text-white transition-all duration-200">

                    <span class="w-5 text-center text-base text-[#91A99A] group-hover:text-[#B9D4BD]">
                        ↪
                    </span>

                    <span>Sign out</span>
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
                    Organization Administrator
                </p>
            </div>

            <span class="w-2 h-2 rounded-full bg-[#91B99A]"></span>

        </div>

        <p class="text-[10px] text-[#829788] text-center mt-3">
            Your wellbeing matters.
        </p>
    </div>
</aside>
