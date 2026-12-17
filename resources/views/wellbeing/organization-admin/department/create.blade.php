@extends('wellbeing.layouts.organization-admin')

@section('title', 'Add Department')
@section('page-title', 'Add Department')

@section('content')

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

    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-8 max-w-8xl">

        <form action="{{ route('wellbeing.admin.departments.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-xs font-semibold text-[#526257] mb-2">
                    Organization
                </label>

                <select name="organization_id" required
                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-xs text-[#526257] focus:outline-none focus:ring-2 focus:ring-[#78947B]/20">

                    <option value="">Select organization</option>

                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->id }}"
                            {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                            {{ $organization->name }}
                        </option>
                    @endforeach

                </select>

                @error('organization_id')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-[#526257] mb-2">
                    Department Name
                </label>

                <input type="text" name="name" value="{{ old('name') }}" required maxlength="100"
                    placeholder="Enter department name"
                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-xs text-[#526257] placeholder:text-[#A0A9A1] focus:outline-none focus:ring-2 focus:ring-[#78947B]/20">

                @error('name')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-5 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.admin.departments.index') }}"
                    class="rounded-xl border border-[#E3EAE1] px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#354D40] transition">
                    Save Department
                </button>
            </div>
        </form>
    </section>
@endsection
