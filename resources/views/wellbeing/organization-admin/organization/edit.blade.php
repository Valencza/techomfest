@extends('wellbeing.layouts.organization-admin')

@section('title', 'Edit Organization')
@section('page-title', 'Edit Organization')

@section('content')
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">Organization Management</p>
        <div class="flex items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">Edit Organization</h1>
                <p class="text-sm text-[#89948B] mt-2">Fill in the organization profile information.</p>
            </div>
            <a href="{{ route('wellbeing.admin.organizations.index') }}" class="text-xs font-semibold text-[#587A60] hover:underline">← Back to directory</a>
        </div>
    </section>

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-xs text-red-700">
            Please check the fields below and try again.
        </div>
    @endif

    <section class="max-w-3xl bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('wellbeing.admin.organizations.update', $organization) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @include('wellbeing.organization-admin.organization._form')
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#EDF0EC]">
                <a href="{{ route('wellbeing.admin.organizations.index') }}" class="rounded-xl border border-[#E3EAE1] px-5 py-3 text-xs font-semibold text-[#718078]">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#385345] transition">Update Organization</button>
            </div>
        </form>
    </section>
@endsection
