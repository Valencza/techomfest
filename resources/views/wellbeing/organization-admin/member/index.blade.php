@extends('wellbeing.layouts.organization-admin')

@section('title', 'Members')
@section('page-title', 'Members')

@section('content')

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization Management
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Members
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Manage organization members, roles, and department assignments.
                </p>
            </div>

            <button type="button" disabled
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white opacity-50 cursor-not-allowed">
                <span class="text-base">＋</span>
                Add Member
            </button>
        </div>
    </section>


    {{-- INTRO BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Member directory
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Keep your organization connected.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Maintain member information, manage organizational roles,
                and ensure every member is assigned to the appropriate department.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>

    </section>


    {{-- MEMBER STATISTICS --}}
    <section class="mb-8">

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Member overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Summary of organization membership.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- TOTAL MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">♙</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    All registered members
                </p>
            </div>


            {{-- ACTIVE MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently active accounts
                </p>
            </div>


            {{-- PENDING MEMBERS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Pending members
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Accounts awaiting activation
                </p>
            </div>


            {{-- DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Assigned departments
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Departments with assigned members
                </p>
            </div>

        </div>

    </section>


    {{-- MEMBER DIRECTORY --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Member directory
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    View and manage registered organization members.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5 w-fit">
                All members
            </span>

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">

            <div class="relative md:col-span-1">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#A0A9A1]">
                    ⌕
                </span>

                <input type="text" placeholder="Search member name or email..." disabled
                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] pl-10 pr-4 py-3 text-xs text-[#526257] placeholder:text-[#A0A9A1] opacity-70">
            </div>

            <select disabled
                class="rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-xs text-[#929B93] opacity-70">
                <option>All departments</option>
            </select>

            <select disabled
                class="rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-xs text-[#929B93] opacity-70">
                <option>All statuses</option>
                <option>Active</option>
                <option>Pending</option>
                <option>Inactive</option>
            </select>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left">

                <thead>
                    <tr class="border-b border-[#EDF0EC]">

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Member
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Email
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Role
                        </th>

                        <th class="py-4 px-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Department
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

                    <tr>
                        <td colspan="6" class="py-16 text-center">

                            <div class="w-14 h-14 rounded-2xl bg-[#F3F6F2] flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl text-[#78947B]">♙</span>
                            </div>

                            <p class="text-xs font-semibold text-[#526257]">
                                No members found
                            </p>

                            <p class="text-[11px] text-[#9AA39B] mt-2">
                                Registered organization members will appear here.
                            </p>

                        </td>
                    </tr>

                </tbody>

            </table>

        </div>


        {{-- TABLE FOOTER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-3 border-t border-[#EDF0EC]">

            <p class="text-[10px] text-[#A0A9A1]">
                Showing 0 members
            </p>

            <div class="flex items-center gap-2">

                <button type="button" disabled
                    class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#A0A9A1] opacity-50">
                    Previous
                </button>

                <button type="button" disabled
                    class="px-3 py-2 rounded-lg border border-[#E9EDE8] text-[10px] text-[#A0A9A1] opacity-50">
                    Next
                </button>

            </div>

        </div>

    </section>


    {{-- ACCESS NOTICE --}}
    <section class="mt-8 bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">

        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Member access and role management
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Assign members only to their authorized organization and
                department. Role changes should follow the organization's
                access control policies.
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
