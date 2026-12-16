@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organization Settings')

@section('content')
    <div class="space-y-6">

        {{-- Page Header --}}
        <div>
            <p class="text-sm font-medium text-[#78947B]">
                Workspace Management
            </p>
            <h1 class="mt-1 text-2xl font-semibold text-[#263B32]">
                Organization Settings
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Kelola informasi dan konfigurasi workspace organisasi.
            </p>
        </div>

        {{-- Organization Profile --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="font-semibold text-[#263B32]">
                    Organization Profile
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi dasar organisasi yang terdaftar dalam sistem.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Organization Name
                    </label>
                    <input type="text" value="PT Techcomfest Indonesia" disabled
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Industry
                        </label>
                        <input type="text" value="Technology" disabled
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Organization Size
                        </label>
                        <input type="text" value="100–500 Employees" disabled
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Organization Address
                    </label>
                    <textarea rows="3" disabled
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">Jl. Contoh No. 10, Indonesia</textarea>
                </div>

                <p class="text-xs text-gray-400">
                    Organization profile changes can be managed by the platform administrator.
                </p>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="font-semibold text-[#263B32]">
                    Contact Information
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi kontak utama organisasi.
                </p>
            </div>

            <div class="grid gap-5 p-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Contact Email
                    </label>
                    <input type="email" value="hr@techcomfest.id" disabled
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Contact Phone
                    </label>
                    <input type="text" value="+62 812 0000 0000" disabled
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                </div>
            </div>
        </div>

        {{-- Workspace Preferences --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="font-semibold text-[#263B32]">
                    Workspace Preferences
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Preferensi penggunaan workspace organisasi.
                </p>
            </div>

            <div class="divide-y divide-gray-100">

                <div class="flex items-center justify-between gap-4 px-6 py-5">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Wellbeing Program
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Mengaktifkan program wellbeing untuk anggota organisasi.
                        </p>
                    </div>
                    <span class="rounded-full bg-[#E8EFE7] px-3 py-1 text-xs font-medium text-[#52765A]">
                        Enabled
                    </span>
                </div>

                <div class="flex items-center justify-between gap-4 px-6 py-5">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            HR Insights Access
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            HR dapat melihat ringkasan wellbeing dalam bentuk agregat.
                        </p>
                    </div>
                    <span class="rounded-full bg-[#E8EFE7] px-3 py-1 text-xs font-medium text-[#52765A]">
                        Enabled
                    </span>
                </div>

                <div class="flex items-center justify-between gap-4 px-6 py-5">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Individual Data Privacy
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Data self-assessment dan catatan personal tidak dapat diakses HR.
                        </p>
                    </div>
                    <span class="rounded-full bg-[#E8EFE7] px-3 py-1 text-xs font-medium text-[#52765A]">
                        Protected
                    </span>
                </div>

            </div>
        </div>

        {{-- Security Notice --}}
        <div class="flex gap-3 rounded-2xl border border-[#DCE8DC] bg-[#F3F7F2] p-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E3ECE2]">
                <svg class="h-5 w-5 text-[#52765A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-[#263B32]">
                    Data Privacy & Security
                </h3>
                <p class="mt-1 text-sm leading-6 text-gray-600">
                    Informasi wellbeing individu bersifat rahasia. Organization Admin
                    hanya mengelola konfigurasi organisasi dan tidak memiliki akses
                    terhadap hasil self-assessment, catatan personal, maupun hasil
                    analisis wajah setiap karyawan.
                </p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="button" disabled
                class="cursor-not-allowed rounded-xl bg-gray-300 px-5 py-3 text-sm font-medium text-gray-500">
                Save Changes
            </button>
        </div>

    </div>
@endsection
