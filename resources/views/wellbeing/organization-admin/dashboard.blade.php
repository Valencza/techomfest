@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organization Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization Management
        </p>
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Organization Dashboard
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Manage your organization, departments, and members in one place.
                </p>
            </div>

            <span
                class="inline-flex items-center gap-2 bg-white border border-[#E9EDE8] rounded-xl px-4 py-3 text-xs text-[#718078] w-fit">
                <span class="w-2 h-2 rounded-full bg-[#78947B]"></span>
                Organization Overview
            </span>
        </div>
    </section>


    {{-- WELCOME BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">
        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Administration workspace
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Everything your organization needs, in one place.
            </h2>
            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Oversee organization information, manage departments,
                organize members, and maintain your organization's settings
                through a centralized workspace.
            </p>
        </div>
        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
        <div class="absolute right-16 -bottom-16 w-40 h-40 rounded-full bg-white/20 hidden sm:block"></div>
    </section>
    {{-- ORGANIZATION STATISTICS --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Organization overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                A summary of your organization's structure and membership.
            </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- TOTAL ORGANIZATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Organizations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▦</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $totalOrganizations }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Registered organizations
                </p>
            </div>


            {{-- TOTAL DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Departments
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $totalDepartments }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Total organization departments
                </p>
            </div>


            {{-- TOTAL MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">♙</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $totalMembers }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Registered organization members
                </p>
            </div>


            {{-- ACTIVE MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $activeMembers }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently active members
                </p>

            </div>
        </div>
    </section>
    {{-- ORGANIZATION INFORMATION & QUICK ACTIONS --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-8">
        {{-- ORGANIZATION INFORMATION --}}
        <div class="xl:col-span-2 bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Organization information
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Basic information about your organization.
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                    <span class="text-lg">▦</span>
                </div>

            </div>
            <div class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-[#F0F2EF]">
                    <p class="text-xs text-[#929B93]">
                        Organization name
                    </p>

                    <p class="text-xs font-semibold text-[#526257]">
                        {{ $organization->name }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-[#F0F2EF]">
                    <p class="text-xs text-[#929B93]">
                        Organization code
                    </p>

                    <p class="text-xs font-semibold text-[#526257]">
                        {{ $organization->slug }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-[#F0F2EF]">
                    <p class="text-xs text-[#929B93]">
                        Organization email
                    </p>

                    <p class="text-xs font-semibold text-[#526257]">
                        {{ $organization->email ?? 'Not provided' }}
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <p class="text-xs text-[#929B93]">
                        Organization status
                    </p>

                    <span
                        class="inline-flex items-center gap-1.5 text-[10px] rounded-full px-3 py-1 w-fit
                               {{ $organization->status === 'active' ? 'text-[#587A60] bg-[#EDF3EC]' : 'text-[#929B93] bg-[#F3F5F2]' }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full
                                    {{ $organization->status === 'active' ? 'bg-[#78947B]' : 'bg-[#AAB3AA]' }}"></span>
                        {{ ucfirst($organization->status) }}
                    </span>
                </div>
            </div>
        </div>
        {{-- QUICK ACTIONS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="mb-5">
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Quick actions
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Manage your organization faster.
                </p>
            </div>
            <div class="space-y-3">
                <a href="{{ route('wellbeing.admin.organizations.index') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-[#E9EDE8] hover:bg-[#F8FAF7] transition">
                    <div class="w-9 h-9 rounded-lg bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-base">▦</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257]">
                            Manage organization
                        </p>

                        <p class="text-[10px] text-[#929B93] mt-0.5">
                            Organization profile
                        </p>
                    </div>

                    <span class="text-[#A0A9A1]">›</span>

                </a>
                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-[#E9EDE8] hover:bg-[#F8FAF7] transition">

                    <div class="w-9 h-9 rounded-lg bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-base">▤</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257]">
                            Manage departments
                        </p>

                        <p class="text-[10px] text-[#929B93] mt-0.5">
                            Organization structure
                        </p>
                    </div>

                    <span class="text-[#A0A9A1]">›</span>
                </a>
                <a href="{{ route('wellbeing.admin.members.index') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-[#E9EDE8] hover:bg-[#F8FAF7] transition">
                    <div class="w-9 h-9 rounded-lg bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-base">♙</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257]">
                            Manage members
                        </p>

                        <p class="text-[10px] text-[#929B93] mt-0.5">
                            Member directory
                        </p>
                    </div>

                    <span class="text-[#A0A9A1]">›</span>

                </a>


                <a href="{{ route('wellbeing.admin.settings') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-[#E9EDE8] hover:bg-[#F8FAF7] transition">

                    <div class="w-9 h-9 rounded-lg bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-base">⚙</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257]">
                            Organization settings
                        </p>

                        <p class="text-[10px] text-[#929B93] mt-0.5">
                            Configure preferences
                        </p>
                    </div>
                    <span class="text-[#A0A9A1]">›</span>
                </a>
            </div>
        </div>
    </section>

    {{-- DEPARTMENT OVERVIEW --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
        {{-- DEPARTMENTS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Department overview
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Overview of your organization departments.
                    </p>
                </div>
                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="text-[11px] font-semibold text-[#78947B] hover:text-[#526F56]">
                    View all
                </a>
            </div>
            @if ($departments->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($departments as $department)
                        <div class="flex items-center justify-between gap-3 p-3 bg-[#F8FAF7] rounded-xl">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 shrink-0 rounded-lg bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                                    <span class="text-base">▤</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#526257] truncate">{{ $department->name }}</p>
                                    <p class="text-[10px] text-[#929B93] mt-0.5">
                                        {{ $department->members_count }}
                                        {{ Str::plural('member', $department->members_count) }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-[10px] text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1">Department</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="min-h-[170px] flex flex-col items-center justify-center text-center px-4 bg-[#F8FAF7] rounded-xl">
                    <div class="w-11 h-11 rounded-full bg-[#EDF3EC] flex items-center justify-center mb-3">
                        <span class="text-xl text-[#78947B]">▤</span>
                    </div>
                    <p class="text-xs font-semibold text-[#526257]">No departments available</p>
                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[240px] leading-relaxed">
                        Your organization departments will appear here after they have been created.
                    </p>
                </div>
            @endif
        </div>
        {{-- RECENT MEMBERS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Recent members
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Recently registered organization members.
                    </p>
                </div>

                <a href="{{ route('wellbeing.admin.members.index') }}"
                    class="text-[11px] font-semibold text-[#78947B] hover:text-[#526F56]">
                    View all
                </a>
            </div>
            @if ($recentMembers->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($recentMembers as $member)
                        <div class="flex items-center justify-between gap-3 p-3 bg-[#F8FAF7] rounded-xl">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 shrink-0 rounded-lg bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                                    <span class="text-base">♙</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#526257] truncate">
                                        {{ $member->user->name ?? 'Unknown member' }}
                                    </p>
                                    <p class="text-[10px] text-[#929B93] mt-0.5 truncate">
                                        {{ $member->department->name ?? 'No department' }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-[10px] rounded-full px-3 py-1 shrink-0
                                         {{ $member->status === 'active' ? 'text-[#587A60] bg-[#EDF3EC]' : 'text-[#929B93] bg-[#F3F5F2]' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="min-h-[170px] flex flex-col items-center justify-center text-center px-4 bg-[#F8FAF7] rounded-xl">
                    <div class="w-11 h-11 rounded-full bg-[#EDF0F3] flex items-center justify-center mb-3">
                        <span class="text-xl text-[#72869A]">♙</span>
                    </div>
                    <p class="text-xs font-semibold text-[#526257]">No members available</p>
                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[240px] leading-relaxed">
                        Recently registered members will appear here.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- ADMINISTRATOR NOTICE --}}
    <section class="bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Organization administration
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Organization Administrators are responsible for maintaining
                organization information, managing departments, and controlling
                member access within their authorized organization.
            </p>
        </div>
    </section>
    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Organization Management Workspace
        </p>
    </footer>
@endsection
