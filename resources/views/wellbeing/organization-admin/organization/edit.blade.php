@extends('wellbeing.layouts.organization-admin')

@section('title', 'Edit Organization')
@section('page-title', 'Edit Organization')

@section('content')

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                    <p class="text-[10px] font-semibold tracking-[0.16em] uppercase text-[#78947B]">
                        Organization Management
                    </p>
                </div>

                <h1 class="text-2xl sm:text-[30px] font-semibold tracking-tight text-[#263B32]">
                    Edit Organization
                </h1>

                <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
                    Update organization profile information and maintain accurate records.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.organizations.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-[#E3EAE1] bg-white text-xs font-semibold text-[#587A60] hover:bg-[#F5F8F4] hover:border-[#CAD8C8] transition">

                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>

                Back to directory
            </a>
        </div>
    </section>


    {{-- ORGANIZATION INFO BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-7 mb-7">
        <div class="relative z-10 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="7" width="18" height="14" rx="2" />
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    <path d="M7 11h.01M7 15h.01M12 11h.01M12 15h.01M17 11h.01M17 15h.01" />
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-1">
                    Organization Profile
                </p>

                <h2 class="text-base sm:text-lg font-semibold text-[#263B32] truncate">
                    {{ $organization->name }}
                </h2>

                <p class="text-xs text-[#718078] mt-1">
                    Review and modify this organization's information.
                </p>
            </div>
        </div>

        <div class="absolute -right-10 -bottom-20 w-48 h-48 rounded-full border-[28px] border-white/30"></div>
    </section>


    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-100 bg-red-50 p-4">
            <div class="w-9 h-9 shrink-0 rounded-xl bg-white flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4M12 16h.01" />
                </svg>
            </div>

            <div>
                <p class="text-xs font-semibold text-red-700">
                    Please check your information
                </p>

                <p class="text-[11px] text-red-600 mt-1 leading-relaxed">
                    Some fields contain errors. Review the highlighted inputs and try again.
                </p>
            </div>
        </div>
    @endif


    {{-- EDIT FORM --}}
    <section class="max-w-8xl bg-white border border-[#E9EDE8] rounded-2xl overflow-hidden shadow-sm">

        {{-- FORM HEADER --}}
        <div class="px-6 sm:px-8 py-6 border-b border-[#EDF0EC]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F0F5EF] flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Organization Details
                    </h2>

                    <p class="text-[11px] text-[#929C93] mt-1">
                        Fill in the fields below to update the organization profile.
                    </p>
                </div>
            </div>
        </div>


        {{-- FORM BODY --}}
        <form method="POST" action="{{ route('wellbeing.admin.organizations.update', $organization) }}">
            @csrf
            @method('PUT')

            <div class="px-6 sm:px-8 py-7">
                @include('wellbeing.organization-admin.organization._form')
            </div>

            {{-- FORM FOOTER --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 px-6 sm:px-8 py-5 bg-[#FAFBF9] border-t border-[#EDF0EC]">

                <p class="text-[10px] text-[#929C93] leading-relaxed">
                    Ensure all organization information is accurate before saving.
                </p>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('wellbeing.admin.organizations.index') }}"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-[#E3EAE1] bg-white text-xs font-semibold text-[#718078] hover:bg-[#F4F7F3] transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-800 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 hover:shadow-md transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                            <path d="M17 21v-8H7v8M7 3v5h8" />
                        </svg>

                        Update Organization
                    </button>
                </div>
            </div>
        </form>
    </section>

@endsection
