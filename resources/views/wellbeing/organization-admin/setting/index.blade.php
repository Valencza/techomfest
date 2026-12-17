@extends('wellbeing.layouts.organization-admin')
@section('title', 'Organization Settings')
@section('page-title', 'Organization Settings')
@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-[#78947B]">Workspace Management</p>
        <h1 class="mt-1 text-2xl font-semibold text-[#263B32]">Organization Settings</h1>
        <p class="mt-2 text-sm text-gray-500">Perbarui informasi dasar organisasi yang sedang dikelola.</p>
    </div>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ route('wellbeing.admin.settings.update') }}" class="overflow-hidden rounded-2xl border border-gray-200 bg-white">@csrf @method('PUT')
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="font-semibold text-[#263B32]">Organization Profile</h2>
            <p class="mt-1 text-sm text-gray-500">Data ini tersimpan pada tabel organizations.</p>
        </div>
        <div class="grid gap-5 p-6 md:grid-cols-2">
            <div class="md:col-span-2"><label class="mb-2 block text-sm font-medium">Organization Name</label><input name="name" required maxlength="255" value="{{ old('name',$organization->name) }}" class="w-full rounded-xl border-gray-200 text-sm"></div>
            <div><label class="mb-2 block text-sm font-medium">Organization Slug</label><input name="slug" required value="{{ old('slug',$organization->slug) }}" class="w-full rounded-xl border-gray-200 text-sm">
                <p class="mt-1 text-xs text-gray-400">Gunakan huruf, angka, tanda hubung atau underscore.</p>
            </div>
            <div><label class="mb-2 block text-sm font-medium">Contact Email</label><input type="email" name="email" value="{{ old('email',$organization->email) }}" class="w-full rounded-xl border-gray-200 text-sm"></div>
            <div><label class="mb-2 block text-sm font-medium">Organization Status</label><select name="status" class="w-full rounded-xl border-gray-200 text-sm">
                    <option value="active" @selected(old('status',$organization->status)==='active')>Active</option>
                    <option value="inactive" @selected(old('status',$organization->status)==='inactive')>Inactive</option>
                </select></div>
        </div>
        <div class="flex justify-end border-t border-gray-100 bg-gray-50 px-6 py-4"><button class="rounded-xl bg-[#263B32] px-5 py-3 text-sm font-semibold text-white">Save Changes</button></div>
    </form>
    <div class="rounded-2xl border border-[#DCE8DC] bg-[#F3F7F2] p-5">
        <h3 class="text-sm font-semibold text-[#263B32]">Data Privacy & Security</h3>
        <p class="mt-1 text-sm leading-6 text-gray-600">Organization Admin mengelola konfigurasi organisasi. Hasil self-assessment dan analisis wajah individu tetap bersifat privat dan tidak ditampilkan melalui halaman pengaturan ini.</p>
    </div>
</div>
@endsection