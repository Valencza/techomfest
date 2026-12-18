@extends('wellbeing.layouts.organization-admin')

@section('title', 'Edit Department')
@section('page-title', 'Edit Department')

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

        <span class="font-semibold text-[#35483B]">Edit Department</span>
    </nav>

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
                    Organization Structure
                </p>

                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Edit Department
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Update department information and organizational assignment.
                </p>
            </div>

            <div
                class="inline-flex items-center gap-2 self-start rounded-full bg-[#FFF7E8] border border-[#F2E5C8] px-3 py-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#C99A43]"></span>
                <span class="text-[10px] font-semibold text-[#9A7533]">
                    Editing Department
                </span>
            </div>
        </div>
    </section>

    {{-- FORM CARD --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl shadow-sm max-w-8xl overflow-hidden">

        {{-- CARD HEADER --}}
        <div class="px-6 sm:px-8 py-6 border-b border-[#EDF0EC]">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#E8EFE7] flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                        <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                        <path d="M16 14v.01M16 17v.01M16 20v.01" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Department Information
                    </h2>
                    <p class="text-[11px] text-[#929D93] mt-1">
                        Modify the details of this department.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('wellbeing.admin.departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="px-6 sm:px-8 py-7 space-y-6">

                {{-- ORGANIZATION --}}
                <div>
                    <label for="organization_id" class="block text-xs font-semibold text-[#526257] mb-2">
                        Organization
                        <span class="text-red-400">*</span>
                    </label>

                    <div class="relative">
                        <select id="organization_id" name="organization_id" required
                            class="w-full appearance-none rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 pr-11 text-sm text-[#35483B] transition focus:bg-white focus:outline-none focus:border-[#78947B] focus:ring-4 focus:ring-[#78947B]/10">

                            @foreach ($organizations as $organization)
                                <option value="{{ $organization->id }}"
                                    {{ old('organization_id', $department->organization_id) == $organization->id ? 'selected' : '' }}>
                                    {{ $organization->name }}
                                </option>
                            @endforeach

                        </select>

                        <svg class="w-4 h-4 text-[#89948B] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>

                    @error('organization_id')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-[11px] text-[#929D93] mt-2">
                        Select the organization this department belongs to.
                    </p>
                </div>

                {{-- DEPARTMENT NAME --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#526257] mb-2">
                        Department Name
                        <span class="text-red-400">*</span>
                    </label>

                    <input id="name" type="text" name="name" value="{{ old('name', $department->name) }}"
                        required maxlength="100" placeholder="e.g. Human Resources"
                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-sm text-[#35483B] placeholder:text-[#B2BBB2] transition focus:bg-white focus:outline-none focus:border-[#78947B] focus:ring-4 focus:ring-[#78947B]/10">

                    @error('name')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-[11px] text-[#929D93] mt-2">
                        Use a clear and recognizable department name.
                    </p>
                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 px-6 sm:px-8 py-5 bg-[#FAFBF9] border-t border-[#EDF0EC]">

                <p class="text-[11px] text-[#929D93]">
                    <span class="text-red-400">*</span>
                    Required fields
                </p>

                <div class="flex items-center justify-end gap-3">

                    <a href="{{ route('wellbeing.admin.departments.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] hover:border-[#D4DFD2] transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>

                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>

                        Update Department
                    </button>

                </div>
            </div>
        </form>
    </section>

@endsection
