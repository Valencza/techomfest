@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organizations')
@section('page-title', 'Organizations')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-[#D8E6D7] bg-[#F0F7EF] px-5 py-4 text-sm text-[#426849]">
            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold">Success</p>
                <p class="mt-0.5 text-xs leading-relaxed">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-[#EADBD3] bg-[#FBF3EF] px-5 py-4 text-sm text-[#A47E68]">
            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4m0 4h.01"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold">Something went wrong</p>
                <p class="mt-0.5 text-xs leading-relaxed">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <div class="mb-3 flex items-center gap-2">
            <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#78947B]">
                Organization Management
            </p>
        </div>

        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#263B32] sm:text-[30px]">
                    Organizations
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#89948B]">
                    Manage organization profiles, monitor their status, and keep your directory up to date.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.organizations.create') }}"
                class="inline-flex items-center justify-center gap-2.5 self-start rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-900 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#263B32]/10 lg:self-auto">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Add Organization
            </a>
        </div>
    </section>

    {{-- INTRO BANNER : KEEP ORIGINAL DESIGN --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Organization directory
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Keep your organization information organized.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Maintain organization profiles, monitor their status,
                and manage essential organizational information
                from one centralized workspace.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>

    </section>

    {{-- STATISTICS --}}
    <section class="mb-8">
        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-base font-semibold tracking-tight text-[#263B32]">
                    Organization overview
                </h2>
                <p class="mt-1 text-xs text-[#929B93]">
                    A quick summary of your organization directory.
                </p>
            </div>
            <span class="mt-2 text-[10px] font-medium text-[#89948B] sm:mt-0">
                Live directory summary
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- TOTAL ORGANIZATIONS --}}
            <div class="group rounded-2xl border border-[#E7ECE5] bg-white p-5 transition duration-200 hover:-translate-y-0.5 hover:border-[#D6E2D4] hover:shadow-[0_10px_28px_rgba(38,59,50,0.05)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#7D897F]">Total organizations</p>
                        <p class="mt-4 text-3xl font-semibold tracking-tight text-[#263B32]">
                            {{ $totalOrganizations }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#587A60]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2M10 21v-3h4v3"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 border-t border-[#F0F3EF] pt-3">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
                    <p class="text-[11px] text-[#A0A9A1]">All registered organizations</p>
                </div>
            </div>

            {{-- ACTIVE ORGANIZATIONS --}}
            <div class="group rounded-2xl border border-[#E7ECE5] bg-white p-5 transition duration-200 hover:-translate-y-0.5 hover:border-[#D6E2D4] hover:shadow-[0_10px_28px_rgba(38,59,50,0.05)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#7D897F]">Active organizations</p>
                        <p class="mt-4 text-3xl font-semibold tracking-tight text-[#263B32]">
                            {{ $activeOrganizations }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#587A60]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 border-t border-[#F0F3EF] pt-3">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#587A60]"></span>
                    <p class="text-[11px] text-[#A0A9A1]">Currently active organizations</p>
                </div>
            </div>

            {{-- INACTIVE ORGANIZATIONS --}}
            <div class="group rounded-2xl border border-[#E7ECE5] bg-white p-5 transition duration-200 hover:-translate-y-0.5 hover:border-[#E7D9D2] hover:shadow-[0_10px_28px_rgba(38,59,50,0.05)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#7D897F]">Inactive organizations</p>
                        <p class="mt-4 text-3xl font-semibold tracking-tight text-[#263B32]">
                            {{ $inactiveOrganizations }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F5EEEA] text-[#A47E68]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 border-t border-[#F0F3EF] pt-3">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#A47E68]"></span>
                    <p class="text-[11px] text-[#A0A9A1]">Currently inactive organizations</p>
                </div>
            </div>

        </div>
    </section>

    {{-- ORGANIZATION DIRECTORY --}}
    <section class="overflow-hidden rounded-2xl border border-[#E7ECE5] bg-white shadow-[0_4px_18px_rgba(38,59,50,0.025)]">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col gap-4 border-b border-[#EDF0EC] px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#587A60]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 7h18M3 12h18M3 17h18"/>
                        <circle cx="6" cy="7" r="1"/>
                        <circle cx="6" cy="12" r="1"/>
                        <circle cx="6" cy="17" r="1"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">Organization directory</h2>
                    <p class="mt-1 text-[11px] text-[#929B93]">
                        Browse, search, and manage registered organization profiles.
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-[#E1EADF] bg-[#F5F8F4] px-3 py-1.5 text-[10px] font-semibold text-[#587A60]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
                {{ $organizations->total() }} records
            </span>
        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="bg-[#FBFCFA] px-5 py-5 sm:px-6">
            <form method="GET" action="{{ route('wellbeing.admin.organizations.index') }}"
                class="flex flex-col gap-3 lg:flex-row">

                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A0A9A1]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5"/>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Search organization name or code..."
                        class="w-full rounded-xl border border-[#E3EAE1] bg-white py-3 pl-11 pr-4 text-xs text-[#526257] placeholder:text-[#A0A9A1] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                </div>

                <div class="relative lg:w-48">
                    <select name="status"
                        class="w-full appearance-none rounded-xl border border-[#E3EAE1] bg-white px-4 py-3 pr-10 text-xs text-[#526257] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                        <option value="">All statuses</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <svg class="pointer-events-none absolute right-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#89948B]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </div>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-[#263B32]/10">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5"/>
                    </svg>
                    Apply filters
                </button>

                @if ($search || $status)
                    <a href="{{ route('wellbeing.admin.organizations.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E3EAE1] bg-white px-4 py-3 text-xs font-semibold text-[#718078] transition hover:bg-[#F3F6F2]">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left">
                <thead>
                    <tr class="border-y border-[#EDF0EC] bg-[#F8FAF7]">
                        <th class="px-6 py-3.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Organization
                        </th>
                        <th class="px-4 py-3.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Organization code
                        </th>
                        <th class="px-4 py-3.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Email
                        </th>
                        <th class="px-4 py-3.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Members
                        </th>
                        <th class="px-4 py-3.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Status
                        </th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-bold uppercase tracking-[0.12em] text-[#929B93]">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F0F2EF]">
                    @forelse ($organizations as $organization)
                        <tr class="transition duration-150 hover:bg-[#FAFCF9]">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-[11px] font-bold uppercase text-[#587A60]">
                                        {{ substr($organization->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-[#35483B]">
                                            {{ $organization->name }}
                                        </p>
                                        <p class="mt-1 text-[10px] text-[#A0A9A1]">Organization profile</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-lg bg-[#F5F8F4] px-2.5 py-1.5 font-mono text-[11px] font-medium text-[#587A60]">
                                    {{ $organization->slug }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <span class="text-xs text-[#718078]">
                                    {{ $organization->email ?: '—' }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#526257]">
                                    <svg class="h-3.5 w-3.5 text-[#89948B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    {{ $organization->members_count }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                @if ($organization->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#DCE8DA] bg-[#EDF3EC] px-2.5 py-1 text-[10px] font-semibold text-[#587A60]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#EADBD3] bg-[#F5EEEA] px-2.5 py-1 text-[10px] font-semibold text-[#A47E68]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#A47E68]"></span>
                                        {{ ucfirst($organization->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- EDIT --}}
                                    <a href="{{ route('wellbeing.admin.organizations.edit', $organization->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#E3EAE1] bg-white px-3 py-2 text-[10px] font-semibold text-[#587A60] transition hover:border-[#C9D9C7] hover:bg-[#EDF3EC]">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('wellbeing.admin.organizations.destroy', $organization->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this organization?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#EADBD3] bg-white px-3 py-2 text-[10px] font-semibold text-[#A47E68] transition hover:border-[#DCC4B9] hover:bg-[#F9EFEC]">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3F6F2] text-[#78947B]">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2M10 21v-3h4v3"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-[#526257]">No organizations found</p>
                                <p class="mx-auto mt-2 max-w-xs text-xs leading-relaxed text-[#9AA39B]">
                                    No organizations match your current search or status filter. Try adjusting your filters.
                                </p>
                                @if ($search || $status)
                                    <a href="{{ route('wellbeing.admin.organizations.index') }}"
                                        class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#587A60] hover:text-[#263B32]">
                                        Clear filters
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TABLE FOOTER / PAGINATION --}}
        <div class="flex flex-col gap-4 border-t border-[#EDF0EC] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-[11px] text-[#929B93]">
                Showing
                <span class="font-semibold text-[#526257]">{{ $organizations->firstItem() ?? 0 }}–{{ $organizations->lastItem() ?? 0 }}</span>
                of
                <span class="font-semibold text-[#526257]">{{ $organizations->total() }}</span>
                organizations
            </p>
            <div class="flex items-center gap-2">
                {{ $organizations->links() }}
            </div>
        </div>
    </section>

    {{-- PRIVACY NOTICE --}}
    <section class="mt-7 flex items-start gap-3 rounded-2xl border border-[#E3EAE1] bg-[#F5F8F4] p-5">
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#587A60] shadow-sm">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">Organization data management</p>
            <p class="mt-1 text-[11px] leading-relaxed text-[#89948B]">
                Keep organization information accurate and up to date. Access and management actions must remain within the administrator's authorized scope.
            </p>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="mt-9 flex flex-col justify-between gap-2 border-t border-[#E9EDE8] pb-3 pt-5 sm:flex-row">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>
        <p class="text-[10px] text-[#A0A9A1]">
            Organization Management Workspace
        </p>
    </footer>

@endsection
