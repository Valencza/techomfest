@extends('wellbeing.layouts.organization-admin')

@section('title', 'Departments')
@section('page-title', 'Departments')

@section('content')
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-[#D5E5D3] bg-[#EDF3EC] px-5 py-4 text-xs font-medium text-[#587A60]">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-xs font-medium text-red-600">
            {{ session('error') }}
        </div>
    @endif
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization Structure
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Departments
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Organize and manage departments within your organization.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.departments.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#354D40] transition">
                <span class="text-base">＋</span>
                Add Department
            </a>
        </div>
    </section>


    {{-- INTRO BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Department management
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Build a well-organized workplace structure.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Manage departments, organize team structures, and
                maintain a clear organizational directory.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>

    </section>


    {{-- DEPARTMENT STATISTICS --}}
    <section class="mb-8">

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Department overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Summary of your organization's department structure.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            {{-- TOTAL DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total departments
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalDepartments }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    All registered departments
                </p>
            </div>


            {{-- ACTIVE DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active departments
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $activeDepartments }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently active departments
                </p>
            </div>


            {{-- TOTAL MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Assigned members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">♙</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalMembers }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Members across all departments
                </p>
            </div>

        </div>

    </section>


    {{-- DEPARTMENT DIRECTORY --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Department directory
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    View and manage departments in your organization.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5 w-fit">
                All departments
            </span>

        </div>


        {{-- SEARCH AND FILTER --}}
        <form method="GET" action="{{ route('wellbeing.admin.departments.index') }}"
            class="flex flex-col md:flex-row gap-3 mb-6">

            <div class="relative flex-1">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#A0A9A1]">
                    ⌕
                </span>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search department name..."
                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] pl-10 pr-4 py-3 text-xs text-[#526257] placeholder:text-[#A0A9A1] focus:outline-none focus:ring-2 focus:ring-[#78947B]/20">
            </div>

            <button type="submit"
                class="rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#354D40] transition">
                Search
            </button>

            @if (request('search'))
                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="rounded-xl border border-[#E3EAE1] px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                    Reset
                </a>
            @endif
        </form>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">
                <thead>
                    <tr class="border-b border-[#EDF0EC]">

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Department
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Department Code
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Head of Department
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
                    @forelse ($departments as $department)
                        <tr class="border-b border-[#F0F3EF] hover:bg-[#FAFBF9] transition">

                            {{-- DEPARTMENT --}}
                            <td class="py-4 px-3">
                                <div class="text-xs font-semibold text-[#526257]">
                                    {{ $department->name }}
                                </div>

                                <div class="text-[10px] text-[#A0A9A1] mt-1">
                                    {{ $department->organization->name ?? '—' }}
                                </div>
                            </td>

                            {{-- DEPARTMENT CODE --}}
                            <td class="py-4 px-3">
                                <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-lg px-2.5 py-1">
                                    DEP-{{ str_pad($department->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            {{-- HEAD OF DEPARTMENT --}}
                            <td class="py-4 px-3">
                                <span class="text-[10px] text-[#A0A9A1]">
                                    —
                                </span>
                            </td>

                            {{-- MEMBERS --}}
                            <td class="py-4 px-3">
                                <span class="text-xs font-semibold text-[#526257]">
                                    {{ $department->members_count }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td class="py-4 px-3">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#EDF3EC] px-2.5 py-1 text-[10px] font-semibold text-[#587A60]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                                    Active
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td class="py-4 px-3 text-right">
                                <div class="inline-flex items-center justify-end gap-2">

                                    <a href="{{ route('wellbeing.admin.departments.edit', $department->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#E3EAE1] bg-white px-3 py-2 text-[10px] font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                                        <span>✎</span>
                                        Edit
                                    </a>

                                    <form action="{{ route('wellbeing.admin.departments.destroy', $department->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this department?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0E5DF] bg-white px-3 py-2 text-[10px] font-semibold text-[#A47E68] hover:bg-[#FAF3EF] transition">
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
                                    <span class="text-2xl text-[#78947B]">▤</span>
                                </div>

                                <p class="text-xs font-semibold text-[#526257]">
                                    No departments found
                                </p>

                                <p class="text-[11px] text-[#9AA39B] mt-2">
                                    @if (request('search'))
                                        No departments match your search.
                                    @else
                                        Your registered departments will appear here.
                                    @endif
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
                Showing {{ $departments->firstItem() ?? 0 }}
                to {{ $departments->lastItem() ?? 0 }}
                of {{ $departments->total() }} departments
            </p>

            <div class="flex items-center gap-2">

                @if ($departments->previousPageUrl())
                    <a href="{{ $departments->previousPageUrl() }}"
                        class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#587A60] hover:bg-[#EDF3EC] transition">
                        Previous
                    </a>
                @else
                    <button type="button" disabled
                        class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#A0A9A1] opacity-50">
                        Previous
                    </button>
                @endif

                @if ($departments->nextPageUrl())
                    <a href="{{ $departments->nextPageUrl() }}"
                        class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#587A60] hover:bg-[#EDF3EC] transition">
                        Next
                    </a>
                @else
                    <button type="button" disabled
                        class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#A0A9A1] opacity-50">
                        Next
                    </button>
                @endif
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
                Department structure management
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Keep department information accurate and ensure that
                member assignments follow your organization's structure
                and access policies.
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
