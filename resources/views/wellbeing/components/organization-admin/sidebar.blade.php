
<aside class="w-[260px] min-h-screen bg-[#263B32] text-white flex flex-col shrink-0">

    {{-- BRAND --}}
    <div class="h-[76px] px-7 flex items-center border-b border-white/10">
        <div>
            <h1 class="text-[19px] font-semibold tracking-tight">
                Wellbeing<span class="text-[#A4B99F]">.</span>
            </h1>
            <p class="text-[10px] tracking-[0.12em] uppercase text-white/45 mt-0.5">
                Organization Admin
            </p>
        </div>
    </div>


    {{-- NAVIGATION --}}
    <nav class="flex-1 px-4 py-7">

        <p class="px-3 mb-3 text-[10px] font-semibold tracking-[0.15em] uppercase text-white/35">
            Workspace
        </p>

        {{-- DASHBOARD --}}
        <a href="{{ route('organization.admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-3 mb-1 rounded-xl text-[12px] font-medium transition
           {{ request()->routeIs('organization.admin.dashboard') ? 'bg-[#78947B] text-white shadow-sm' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">

            <span class="w-5 text-center text-base">⌂</span>
            <span>Dashboard</span>
        </a>


        {{-- ORGANIZATIONS --}}
        <a href="{{ route('organization.admin.organizations.index') }}"
           class="flex items-center gap-3 px-3 py-3 mb-1 rounded-xl text-[12px] font-medium transition
           {{ request()->routeIs('organization.admin.organizations.*') ? 'bg-[#78947B] text-white shadow-sm' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">

            <span class="w-5 text-center text-base">▦</span>
            <span>Organizations</span>
        </a>


        {{-- DEPARTMENTS --}}
        <a href="{{ route('organization.admin.departments.index') }}"
           class="flex items-center gap-3 px-3 py-3 mb-1 rounded-xl text-[12px] font-medium transition
           {{ request()->routeIs('organization.admin.departments.*') ? 'bg-[#78947B] text-white shadow-sm' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">

            <span class="w-5 text-center text-base">▤</span>
            <span>Departments</span>
        </a>


        {{-- MEMBERS --}}
        <a href="{{ route('organization.admin.members.index') }}"
           class="flex items-center gap-3 px-3 py-3 mb-1 rounded-xl text-[12px] font-medium transition
           {{ request()->routeIs('organization.admin.members.*') ? 'bg-[#78947B] text-white shadow-sm' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">

            <span class="w-5 text-center text-base">♙</span>
            <span>Members</span>
        </a>


        {{-- SETTINGS --}}
        <div class="mt-8">
            <p class="px-3 mb-3 text-[10px] font-semibold tracking-[0.15em] uppercase text-white/35">
                Configuration
            </p>

            <a href="{{ route('organization.admin.settings') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-[12px] font-medium transition
               {{ request()->routeIs('organization.admin.settings*') ? 'bg-[#78947B] text-white shadow-sm' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">

                <span class="w-5 text-center text-base">⚙</span>
                <span>Organization Settings</span>
            </a>
        </div>

    </nav>


    {{-- ADMIN PROFILE --}}
    <div class="p-4 border-t border-white/10">

        <div class="flex items-center gap-3 px-2 py-2">

            <div class="w-9 h-9 rounded-full bg-[#78947B] flex items-center justify-center text-white text-sm font-semibold shrink-0">
                {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-[12px] font-semibold text-white truncate">
                    {{ auth()->user()->nama ?? 'Admin User' }}
                </p>

                <p class="text-[10px] text-white/45 mt-0.5">
                    Organization Administrator
                </p>
            </div>

        </div>

    </div>

</aside>
