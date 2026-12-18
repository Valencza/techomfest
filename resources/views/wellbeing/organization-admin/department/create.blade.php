@extends('wellbeing.layouts.organization-admin')

@section('title', 'Add Department')
@section('page-title', 'Add Department')

@section('content')

    {{-- BREADCRUMB --}}
    <nav class="flex items-center gap-2 text-xs mb-6">
        <a href="{{ route('wellbeing.admin.departments.index') }}" class="text-[#89948B] hover:text-emerald-800 transition">
            Departments
        </a>

        <svg class="w-3.5 h-3.5 text-[#B5BDB5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
        </svg>

        <span class="font-semibold text-[#35483B]">
            Add Department
        </span>
    </nav>
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization Structure
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Add Department
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Create a new department within your organization.
        </p>
    </section>


    {{-- FORM CARD --}}
    <section class="bg-white border border-[#E6EBE5] rounded-2xl shadow-sm overflow-hidden max-w-8xl">

        {{-- CARD HEADER --}}
        <div class="px-6 sm:px-8 py-6 border-b border-[#EDF0EC]">
            <div class="flex items-center gap-4">

                <div class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-emerald-800">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M8 8h8M8 12h8M8 16h4" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Department Information
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Provide the details to register a new department.
                    </p>
                </div>

            </div>
        </div>


        {{-- FORM CONTENT --}}
        <form action="{{ route('wellbeing.admin.departments.store') }}" method="POST">
            @csrf

            <div class="px-6 sm:px-8 py-7 space-y-6">

                {{-- ORGANIZATION --}}
                <div>
                    <label for="organization_id" class="block text-xs font-semibold text-[#35483B] mb-2.5">
                        Organization
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select id="organization_id" name="organization_id" required
                            class="w-full appearance-none rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 pr-11 text-xs text-[#526257] focus:bg-white focus:border-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-800/10 transition">

                            <option value="">Select organization</option>

                            @foreach ($organizations as $organization)
                                <option value="{{ $organization->id }}"
                                    {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                                    {{ $organization->name }}
                                </option>
                            @endforeach

                        </select>

                        <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#89948B] pointer-events-none"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>

                    @error('organization_id')
                        <p class="flex items-center gap-1.5 text-xs text-red-600 mt-2">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4M12 16h.01" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-[10px] text-[#A0A9A1] mt-2">
                        Select the organization this department belongs to.
                    </p>
                </div>


                {{-- DEPARTMENT NAME --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#35483B] mb-2.5">
                        Department Name
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100"
                        placeholder="Enter department name"
                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-xs text-[#526257] placeholder:text-[#A0A9A1] focus:bg-white focus:border-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-800/10 transition">

                    @error('name')
                        <p class="flex items-center gap-1.5 text-xs text-red-600 mt-2">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4M12 16h.01" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-[10px] text-[#A0A9A1] mt-2">
                        Use a clear name that represents the department's function.
                    </p>
                </div>

            </div>


            {{-- FORM FOOTER --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 px-6 sm:px-8 py-5 border-t border-[#EDF0EC] bg-[#FCFDFC]">

                <p class="text-[10px] text-[#A0A9A1]">
                    <span class="text-red-500">*</span>
                    Required fields
                </p>

                <div class="flex items-center justify-end gap-3">

                    <a href="{{ route('wellbeing.admin.departments.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14" />
                        </svg>

                        Save Department
                    </button>

                </div>
            </div>

        </form>
    </section>


    {{-- INFORMATION NOTICE --}}
    <section class="mt-6 max-w-4xl rounded-2xl border border-[#E3EAE1] bg-[#F7F9F6] p-5 flex items-start gap-3">

        <div
            class="w-9 h-9 shrink-0 rounded-xl bg-white border border-[#E6EBE5] flex items-center justify-center text-emerald-800">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5M12 8h.01" />
            </svg>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Organization structure
            </p>

            <p class="text-[11px] text-[#89948B] mt-1.5 leading-relaxed">
                Make sure the department is assigned to the correct organization
                to keep your workplace structure organized.
            </p>
        </div>

    </section>

@endsection
