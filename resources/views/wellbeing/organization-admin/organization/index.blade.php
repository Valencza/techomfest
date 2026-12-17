@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organizations')
@section('page-title', 'Organizations')

@section('content')

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-[#DCE8DA] bg-[#EDF3EC] px-4 py-3 text-xs text-[#587A60]">
            {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-5 rounded-xl border border-[#EADBD3] bg-[#F8F0EC] px-4 py-3 text-xs text-[#A47E68]">
            {{ session('error') }}</div>
    @endif

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization Management
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Organizations
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Manage organization profiles and their information.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.organizations.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#385345] transition">
                <span class="text-base">＋</span>
                Add Organization
            </a>
        </div>
    </section>


    {{-- INTRO BANNER --}}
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

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Organization overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Summary of registered organizations.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            {{-- TOTAL ORGANIZATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total organizations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▦</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $totalOrganizations }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    All registered organizations
                </p>
            </div>


            {{-- ACTIVE ORGANIZATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active organizations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $activeOrganizations }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently active organizations
                </p>
            </div>


            {{-- INACTIVE ORGANIZATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Inactive organizations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">{{ $inactiveOrganizations }}</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently inactive organizations
                </p>
            </div>

        </div>

    </section>


    {{-- ORGANIZATION DIRECTORY --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Organization directory
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    View and manage registered organization profiles.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5 w-fit">
                All organizations
            </span>

        </div>


        {{-- SEARCH AND FILTER --}}
        <form method="GET" action="{{ route('wellbeing.admin.organizations.index') }}"
            class="flex flex-col md:flex-row gap-3 mb-6">

            <div class="relative flex-1">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#A0A9A1]">
                    ⌕
                </span>

                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Search organization name or code..."
                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] pl-10 pr-4 py-3 text-xs text-[#526257] placeholder:text-[#A0A9A1] focus:outline-none focus:ring-2 focus:ring-[#78947B]/20">
            </div>

            <select name="status"
                class="rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-xs text-[#526257] focus:outline-none focus:ring-2 focus:ring-[#78947B]/20">
                <option value="">All statuses</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit"
                class="rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#344D40]">
                Apply
            </button>
        </form>
        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">
                <thead>
                    <tr class="border-b border-[#EDF0EC]">

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Organization
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Organization Code
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Email
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Members
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Status
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93] text-right">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizations as $organization)
                        <tr class="border-b border-[#F0F2EF] hover:bg-[#FAFBF9]">
                            <td class="py-4 px-3">
                                <p class="text-xs font-semibold text-[#526257]">{{ $organization->name }}</p>
                            </td>
                            <td class="py-4 px-3">
                                <span class="text-xs text-[#78947B] font-medium">{{ $organization->slug }}</span>
                            </td>
                            <td class="py-4 px-3">
                                <span class="text-xs text-[#718078]">{{ $organization->email ?: '—' }}</span>
                            </td>
                            <td class="py-4 px-3">
                                <span class="text-xs font-medium text-[#526257]">{{ $organization->members_count }}</span>
                            </td>
                            <td class="py-4 px-3">
                                @if ($organization->status === 'active')
                                    <span
                                        class="inline-flex rounded-full bg-[#EDF3EC] px-3 py-1 text-[10px] font-semibold text-[#587A60]">Active</span>
                                @else
                                    <span
                                        class="inline-flex rounded-full bg-[#F3ECE8] px-3 py-1 text-[10px] font-semibold text-[#A47E68]">{{ ucfirst($organization->status) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    {{-- EDIT --}}
                                    <a href="{{ route('wellbeing.admin.organizations.edit', $organization->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#E3EAE1] bg-white px-3 py-2 text-[10px] font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                                        <span>✎</span>
                                        Edit
                                    </a>
                                    {{-- DELETE --}}
                                    <form action="{{ route('wellbeing.admin.organizations.destroy', $organization->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this organization?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0DFDA] bg-white px-3 py-2 text-[10px] font-semibold text-[#A47E68] hover:bg-[#F9EFEC] transition">
                                            <span>×</span>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-[#F3F6F2] flex items-center justify-center mx-auto mb-4">
                                    <span class="text-2xl text-[#78947B]">▦</span>
                                </div>
                                <p class="text-xs font-semibold text-[#526257]">No organizations found</p>
                                <p class="text-[11px] text-[#9AA39B] mt-2">
                                    No organizations match your search or filter.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TABLE FOOTER --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-3 border-t border-[#EDF0EC]">
            <p class="text-[10px] text-[#A0A9A1]">
                Showing {{ $organizations->firstItem() ?? 0 }}–{{ $organizations->lastItem() ?? 0 }}
                of {{ $organizations->total() }} organizations
            </p>
            <div class="flex items-center gap-2">
                {{ $organizations->links() }}
            </div>
        </div>
    </section>

    {{-- PRIVACY NOTICE --}}
    <section class="mt-8 bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Organization data management
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Organization information should be maintained accurately.
                Access and management actions must remain within the
                administrator's authorized scope.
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
