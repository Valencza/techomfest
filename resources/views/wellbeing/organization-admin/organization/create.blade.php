@extends('wellbeing.layouts.organization-admin')

@section('title', 'Create Organization')
@section('page-title', 'Create Organization')

@section('content')

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <div class="mb-3 flex items-center gap-2">
            <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#78947B]">
                Organization Management
            </p>
        </div>

        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#263B32] sm:text-[30px]">
                    Create Organization
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#89948B]">
                    Add a new organization profile and configure its basic information.
                </p>
            </div>

            <a href="{{ route('wellbeing.admin.organizations.index') }}"
                class="inline-flex items-center gap-2 self-start rounded-xl border border-[#E3EAE1] bg-white px-4 py-2.5 text-xs font-semibold text-[#587A60] transition hover:border-[#C9D9C7] hover:bg-[#F5F8F4] sm:self-auto">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7" />
                </svg>
                Back to directory
            </a>
        </div>
    </section>

    {{-- INTRO / FORM CONTEXT --}}
    <section class="relative mb-7 overflow-hidden rounded-2xl border border-[#E1EADF] bg-[#F3F7F1] p-5 sm:p-6">
        <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#587A60] shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path
                        d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2M10 21v-3h4v3" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-[#35483B]">New organization profile</p>
                <p class="mt-1 max-w-2xl text-xs leading-relaxed text-[#7D897F]">
                    Enter the organization details below. Make sure the information is accurate before saving the new
                    profile.
                </p>
            </div>
        </div>

        <div class="absolute -right-10 -top-16 h-40 w-40 rounded-full border-[24px] border-white/40"></div>
    </section>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#EADBD3] bg-[#FBF3EF] px-5 py-4 text-[#A47E68]">
            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold">Please review your information</p>
                <p class="mt-1 text-[11px] leading-relaxed">
                    Some fields need your attention. Check the form below and try submitting it again.
                </p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-[11px]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- CREATE FORM --}}
    <section class="overflow-hidden rounded-2xl border border-[#E7ECE5] bg-white shadow-[0_4px_18px_rgba(38,59,50,0.025)]">

        {{-- CARD HEADER --}}
        <div class="flex items-center gap-3 border-b border-[#EDF0EC] px-5 py-5 sm:px-7">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#587A60]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M12 5v14M5 12h14" />
                    <rect x="3" y="3" width="18" height="18" rx="4" />
                </svg>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">Organization details</h2>
                <p class="mt-1 text-[11px] text-[#929B93]">Complete the required profile fields.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('wellbeing.admin.organizations.store') }}">
            @csrf

            <div class="px-5 py-6 sm:px-7 sm:py-8">
                @include('wellbeing.organization-admin.organization._form')
            </div>

            {{-- FORM ACTIONS --}}
            <div
                class="flex flex-col-reverse gap-3 border-t border-[#EDF0EC] bg-[#FBFCFA] px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <p class="text-[10px] leading-relaxed text-[#A0A9A1]">
                    Please review the entered information before creating the organization.
                </p>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('wellbeing.admin.organizations.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#718078] transition hover:bg-[#F3F6F2]">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-[#263B32]/10">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Create Organization
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- HELPFUL NOTICE --}}
    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-[#E3EAE1] bg-[#F5F8F4] p-4">
        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#587A60]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5m0-8h.01" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">A quick reminder</p>
            <p class="mt-1 text-[11px] leading-relaxed text-[#89948B]">
                Organization profiles are managed within the administrator workspace. Keep profile information accurate and
                up to date.
            </p>
        </div>
    </div>

@endsection
