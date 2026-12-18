@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organization Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-800"></span>
                    <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-emerald-800">
                        Organization Management
                    </p>
                </div>

                <h1 class="text-2xl sm:text-[30px] font-semibold tracking-tight text-[#263B32]">
                    Organization Dashboard
                </h1>

                <p class="text-sm text-[#89948B] mt-2 max-w-2xl leading-relaxed">
                    Manage your organization, departments, and members from one centralized workspace.
                </p>
            </div>

            <div
                class="inline-flex items-center gap-2.5 w-fit rounded-full border border-[#DCE7DC] bg-white px-4 py-2.5 shadow-sm">
                <span class="relative flex w-2 h-2">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-700/30 animate-ping"></span>
                    <span class="relative inline-flex rounded-full w-2 h-2 bg-emerald-800"></span>
                </span>
                <span class="text-[11px] font-medium text-[#526257]">Organization Overview</span>
            </div>
        </div>
    </section>

    {{-- WELCOME BANNER --}}
    <section class="relative overflow-hidden rounded-3xl bg-[#E8EFE7] mb-8 shadow-sm">
        <div class="absolute inset-0 bg-gradient-to-r from-[#263B32] via-[#2D4939] to-[#365641]"></div>
        <div class="absolute -right-16 -top-24 w-72 h-72 rounded-full border-[42px] border-white/[0.05]"></div>
        <div class="absolute right-20 -bottom-28 w-52 h-52 rounded-full bg-white/[0.04]"></div>
        <div class="absolute right-32 top-8 w-16 h-16 rounded-2xl border border-white/[0.08] rotate-12 hidden md:block">
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-7 p-6 sm:p-8 xl:p-10">
            <div class="max-w-2xl">
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-white/[0.09] border border-white/[0.08] px-3 py-1.5 mb-5">
                    <svg class="w-3.5 h-3.5 text-[#B9D4BD]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3 14.8 8.7 21 9.6l-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                    </svg>
                    <span class="text-[10px] font-semibold tracking-[0.12em] uppercase text-[#C8D9CB]">
                        Administration workspace
                    </span>
                </div>

                <h2 class="text-xl sm:text-2xl xl:text-[27px] font-semibold tracking-tight text-white leading-snug">
                    Everything your organization needs,<br class="hidden sm:block">
                    <span class="text-[#B9D4BD]">in one place.</span>
                </h2>

                <p class="text-sm text-[#C5D1C7] mt-3 leading-relaxed max-w-xl">
                    Oversee organization information, manage departments, organize members,
                    and maintain your organization's settings through a centralized workspace.
                </p>
            </div>

            <div
                class="hidden lg:flex shrink-0 w-28 h-28 rounded-3xl bg-white/[0.06] border border-white/[0.10] items-center justify-center">
                <svg class="w-14 h-14 text-[#B9D4BD]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.25">
                    <rect x="3" y="3" width="7" height="7" rx="1.8" />
                    <rect x="14" y="3" width="7" height="7" rx="1.8" />
                    <rect x="3" y="14" width="7" height="7" rx="1.8" />
                    <rect x="14" y="14" width="7" height="7" rx="1.8" />
                    <path d="M6.5 6.5h0M17.5 6.5h0M6.5 17.5h0M17.5 17.5h0" stroke-linecap="round" stroke-width="2.5" />
                </svg>
            </div>
        </div>
    </section>

    {{-- ORGANIZATION STATISTICS --}}
    <section class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base font-semibold text-[#263B32]">Organization overview</h2>
                <p class="text-xs text-[#929B93] mt-1">A snapshot of your organization's structure and membership.</p>
            </div>
            <span class="text-[10px] text-[#A0A9A1]">Key metrics</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- TOTAL ORGANIZATIONS --}}
            <div
                class="group bg-white border border-[#E5EBE4] rounded-2xl p-5 hover:border-emerald-200 hover:shadow-[0_8px_24px_rgba(38,59,50,0.05)] transition-all duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">Organizations</p>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-800">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 21h18M5 21V5l7-2 7 2v16M9 8h.01M15 8h.01M9 12h.01M15 12h.01M9 16h.01M15 16h.01" />
                        </svg>
                    </div>
                </div>
                <p class="text-[28px] font-semibold tracking-tight text-[#263B32] mt-5">{{ $totalOrganizations }}</p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">Registered organizations</p>
            </div>

            {{-- TOTAL DEPARTMENTS --}}
            <div
                class="group bg-white border border-[#E5EBE4] rounded-2xl p-5 hover:border-emerald-200 hover:shadow-[0_8px_24px_rgba(38,59,50,0.05)] transition-all duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">Departments</p>
                    <div class="w-10 h-10 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="6" rx="1.5" />
                            <rect x="3" y="14" width="18" height="6" rx="1.5" />
                            <path d="M7 7h.01M7 17h.01" />
                        </svg>
                    </div>
                </div>
                <p class="text-[28px] font-semibold tracking-tight text-[#263B32] mt-5">{{ $totalDepartments }}</p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">Total organization departments</p>
            </div>

            {{-- TOTAL MEMBERS --}}
            <div
                class="group bg-white border border-[#E5EBE4] rounded-2xl p-5 hover:border-emerald-200 hover:shadow-[0_8px_24px_rgba(38,59,50,0.05)] transition-all duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">Total members</p>
                    <div class="w-10 h-10 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="9" cy="8" r="3.5" />
                            <path d="M2.5 20v-1.5A4.5 4.5 0 0 1 7 14h4a4.5 4.5 0 0 1 4.5 4.5V20" />
                            <path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.5a4 4 0 0 1 3.5 4V20" />
                        </svg>
                    </div>
                </div>
                <p class="text-[28px] font-semibold tracking-tight text-[#263B32] mt-5">{{ $totalMembers }}</p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">Registered organization members</p>
            </div>

            {{-- ACTIVE MEMBERS --}}
            <div
                class="group bg-white border border-[#E5EBE4] rounded-2xl p-5 hover:border-emerald-200 hover:shadow-[0_8px_24px_rgba(38,59,50,0.05)] transition-all duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">Active members</p>
                    <div class="w-10 h-10 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9" />
                        </svg>
                    </div>
                </div>
                <p class="text-[28px] font-semibold tracking-tight text-[#263B32] mt-5">{{ $activeMembers }}</p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">Currently active members</p>
            </div>
        </div>
    </section>

    {{-- ORGANIZATION INFORMATION & QUICK ACTIONS --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-8">
        {{-- ORGANIZATION INFORMATION --}}
        <div class="xl:col-span-2 bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">Organization information</h2>
                    <p class="text-[11px] text-[#929B93] mt-1">Basic information about your organization.</p>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-800">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V5l7-2 7 2v16M9 8h.01M15 8h.01M9 12h.01M15 12h.01M9 16h.01M15 16h.01" />
                    </svg>
                </div>
            </div>

            <div class="divide-y divide-[#F0F2EF]">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-4 first:pt-0">
                    <p class="text-xs text-[#929B93]">Organization name</p>
                    <p class="text-xs font-semibold text-[#526257] sm:text-right break-words">{{ $organization->name }}</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-4">
                    <p class="text-xs text-[#929B93]">Organization code</p>
                    <p class="text-xs font-semibold text-[#526257] sm:text-right break-words">{{ $organization->slug }}</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-4">
                    <p class="text-xs text-[#929B93]">Organization email</p>
                    <p class="text-xs font-semibold text-[#526257] sm:text-right break-all">
                        {{ $organization->email ?? 'Not provided' }}</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-4">
                    <p class="text-xs text-[#929B93]">Organization status</p>
                    <span
                        class="inline-flex items-center gap-2 text-[10px] font-semibold rounded-full px-3 py-1.5 w-fit
                        {{ $organization->status === 'active' ? 'text-emerald-800 bg-emerald-50' : 'text-[#929B93] bg-[#F3F5F2]' }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full {{ $organization->status === 'active' ? 'bg-emerald-800' : 'bg-[#AAB3AA]' }}"></span>
                        {{ ucfirst($organization->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-sm font-semibold text-[#263B32]">Quick actions</h2>
                <p class="text-[11px] text-[#929B93] mt-1">Jump directly to organization management.</p>
            </div>

            <div class="space-y-2.5">
                <a href="{{ route('wellbeing.admin.organizations.index') }}"
                    class="group flex items-center gap-3 p-3 rounded-xl border border-[#E5EBE4] hover:border-emerald-200 hover:bg-emerald-50/50 transition-all duration-200">
                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-800">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <path d="M3 21h18M5 21V5l7-2 7 2v16M9 8h.01M15 8h.01M9 12h.01M15 12h.01" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257] group-hover:text-emerald-900">Manage organization
                        </p>
                        <p class="text-[10px] text-[#929B93] mt-0.5">Organization profile</p>
                    </div>
                    <svg class="w-4 h-4 text-[#A0A9A1] group-hover:text-emerald-800 group-hover:translate-x-0.5 transition-all"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>

                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="group flex items-center gap-3 p-3 rounded-xl border border-[#E5EBE4] hover:border-emerald-200 hover:bg-emerald-50/50 transition-all duration-200">
                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="6" rx="1.5" />
                            <rect x="3" y="14" width="18" height="6" rx="1.5" />
                            <path d="M7 7h.01M7 17h.01" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257] group-hover:text-emerald-900">Manage departments</p>
                        <p class="text-[10px] text-[#929B93] mt-0.5">Organization structure</p>
                    </div>
                    <svg class="w-4 h-4 text-[#A0A9A1] group-hover:text-emerald-800 group-hover:translate-x-0.5 transition-all"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>

                <a href="{{ route('wellbeing.admin.members.index') }}"
                    class="group flex items-center gap-3 p-3 rounded-xl border border-[#E5EBE4] hover:border-emerald-200 hover:bg-emerald-50/50 transition-all duration-200">
                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="9" cy="8" r="3.5" />
                            <path d="M2.5 20v-1.5A4.5 4.5 0 0 1 7 14h4a4.5 4.5 0 0 1 4.5 4.5V20" />
                            <path d="M16 5a3.5 3.5 0 0 1 0 6M18 14.5a4 4 0 0 1 3.5 4V20" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257] group-hover:text-emerald-900">Manage members</p>
                        <p class="text-[10px] text-[#929B93] mt-0.5">Member directory</p>
                    </div>
                    <svg class="w-4 h-4 text-[#A0A9A1] group-hover:text-emerald-800 group-hover:translate-x-0.5 transition-all"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>

                <a href="{{ route('wellbeing.admin.settings') }}"
                    class="group flex items-center gap-3 p-3 rounded-xl border border-[#E5EBE4] hover:border-emerald-200 hover:bg-emerald-50/50 transition-all duration-200">
                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.7 2.9-.2-.1a1.7 1.7 0 0 0-1.8.2l-.2.1h-3.4l-.1-.2a1.7 1.7 0 0 0-1.6-1l-.2.1-2.9-1.7.1-.2a1.7 1.7 0 0 0-.2-1.8l-.1-.2v-3.4l.2-.1a1.7 1.7 0 0 0 1-1.6l-.1-.2 1.7-2.9.2.1a1.7 1.7 0 0 0 1.8-.2l.2-.1h3.4l.1.2a1.7 1.7 0 0 0 1.6 1l.2-.1 2.9 1.7-.1.2a1.7 1.7 0 0 0 .2 1.8l.1.2v3.4l-.2.1a1.7 1.7 0 0 0-1 1.6Z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#526257] group-hover:text-emerald-900">Organization settings
                        </p>
                        <p class="text-[10px] text-[#929B93] mt-0.5">Configure preferences</p>
                    </div>
                    <svg class="w-4 h-4 text-[#A0A9A1] group-hover:text-emerald-800 group-hover:translate-x-0.5 transition-all"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- DEPARTMENT OVERVIEW --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
        {{-- DEPARTMENTS --}}
        <div class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">Department overview</h2>
                    <p class="text-[11px] text-[#929B93] mt-1">Overview of your organization departments.</p>
                </div>
                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-800 hover:text-emerald-950 transition shrink-0">
                    View all
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>

            @if ($departments->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach ($departments as $department)
                        <div
                            class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-[#EEF2EC] bg-[#FAFBF9] hover:bg-emerald-50/40 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-800">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7">
                                        <rect x="3" y="4" width="18" height="6" rx="1.5" />
                                        <rect x="3" y="14" width="18" height="6" rx="1.5" />
                                        <path d="M7 7h.01M7 17h.01" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#526257] truncate">{{ $department->name }}</p>
                                    <p class="text-[10px] text-[#929B93] mt-1">
                                        {{ $department->members_count }}
                                        {{ Str::plural('member', $department->members_count) }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-[10px] font-medium text-emerald-800 bg-emerald-50 border border-emerald-100 rounded-full px-3 py-1.5 shrink-0">
                                Department
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="min-h-[190px] flex flex-col items-center justify-center text-center px-4 bg-[#FAFBF9] border border-dashed border-[#DCE7DC] rounded-xl">
                    <div
                        class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center mb-3 text-emerald-800">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="6" rx="1.5" />
                            <rect x="3" y="14" width="18" height="6" rx="1.5" />
                            <path d="M7 7h.01M7 17h.01" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-[#526257]">No departments available</p>
                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[240px] leading-relaxed">
                        Your organization departments will appear here after they have been created.
                    </p>
                </div>
            @endif
        </div>

        {{-- RECENT MEMBERS --}}
        <div class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">Recent members</h2>
                    <p class="text-[11px] text-[#929B93] mt-1">Recently registered organization members.</p>
                </div>
                <a href="{{ route('wellbeing.admin.members.index') }}"
                    class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-800 hover:text-emerald-950 transition shrink-0">
                    View all
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>

            @if ($recentMembers->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach ($recentMembers as $member)
                        <div
                            class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-[#EEF2EC] bg-[#FAFBF9] hover:bg-emerald-50/40 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 shrink-0 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7">
                                        <circle cx="9" cy="8" r="3.5" />
                                        <path d="M2.5 20v-1.5A4.5 4.5 0 0 1 7 14h4a4.5 4.5 0 0 1 4.5 4.5V20" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#526257] truncate">
                                        {{ $member->user->name ?? 'Unknown member' }}
                                    </p>
                                    <p class="text-[10px] text-[#929B93] mt-1 truncate">
                                        {{ $member->department->name ?? 'No department' }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-[10px] font-semibold rounded-full px-3 py-1.5 shrink-0
                                {{ $member->status === 'active' ? 'text-emerald-800 bg-emerald-50 border border-emerald-100' : 'text-[#929B93] bg-[#F3F5F2] border border-[#E8ECE7]' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="min-h-[190px] flex flex-col items-center justify-center text-center px-4 bg-[#FAFBF9] border border-dashed border-[#DCE7DC] rounded-xl">
                    <div class="w-12 h-12 rounded-2xl bg-[#EDF0F3] flex items-center justify-center mb-3 text-[#72869A]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="9" cy="8" r="3.5" />
                            <path d="M2.5 20v-1.5A4.5 4.5 0 0 1 7 14h4a4.5 4.5 0 0 1 4.5 4.5V20" />
                        </svg>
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
    <section class="rounded-2xl border border-[#DCE7DC] bg-[#F5F8F4] p-4 sm:p-5 flex items-start gap-3.5 mb-8">
        <div
            class="w-9 h-9 shrink-0 rounded-xl bg-white border border-[#E5EBE4] flex items-center justify-center text-emerald-800">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                <path d="m9 12 2 2 4-4" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">Organization administration</p>
            <p class="text-[11px] text-[#89948B] mt-1.5 leading-relaxed">
                Organization Administrators are responsible for maintaining organization information,
                managing departments, and controlling member access within their authorized organization.
            </p>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="pt-5 pb-3 border-t border-[#E5EBE4] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>
        <p class="text-[10px] text-[#A0A9A1]">
            Organization Management Workspace
        </p>
    </footer>
@endsection
