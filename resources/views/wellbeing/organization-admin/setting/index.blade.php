@extends('wellbeing.layouts.organization-admin')

@section('title', 'Organization Settings')
@section('page-title', 'Organization Settings')

@section('content')
    <div class="mx-auto max-w-8xl space-y-8">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#78947B]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
                    Pengelolaan Ruang Kerja
                </div>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-[#263B32]">
                    Pengaturan Organisasi
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-[#829087]">
                    Kelola informasi dasar, identitas, dan status organisasi dalam satu tempat.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-[#E5EBE5] bg-white px-4 py-3 shadow-sm">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EC] text-[#52735A]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h1m4 0h1M9 14h1m4 0h1M10 21v-4h4v4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-[#91A095]">Ruang Kerja Saat Ini</p>
                    <p class="text-sm font-semibold text-[#354A3B]">Profil Organisasi</p>
                </div>
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/80 p-4">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">Perubahan berhasil disimpan</p>
                    <p class="mt-1 text-sm text-emerald-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-2xl border border-red-100 bg-red-50/80 p-4">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M12 9v4m0 4h.01M10.3 3.9 2.6 17.3A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.7L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-red-800">Tidak dapat menyimpan perubahan</p>
                    <div class="mt-1 space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- ORGANIZATION PROFILE FORM --}}
        <form method="POST" action="{{ route('wellbeing.admin.settings.update') }}"
            class="overflow-hidden rounded-2xl border border-[#E5EBE5] bg-white shadow-sm">
            @csrf
            @method('PUT')

            {{-- FORM HEADER --}}
            <div class="flex items-start gap-4 border-b border-[#EDF1ED] px-6 py-6 sm:px-8">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#52735A]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h1m4 0h1M9 14h1m4 0h1M10 21v-4h4v4" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-base font-semibold text-[#263B32]">Profil Organisasi</h2>
                    <p class="mt-1 text-sm leading-5 text-[#89968B]">
                        Informasi utama organisasi yang digunakan dalam workspace.
                    </p>
                </div>
            </div>

            {{-- FORM FIELDS --}}
            <div class="space-y-6 px-6 py-7 sm:px-8">

                {{-- ORGANIZATION NAME --}}
                <div>
                    <label for="organization-name" class="mb-2 block text-sm font-medium text-[#354A3B]">
                        Nama Organisasi
                        <span class="text-red-500">*</span>
                    </label>

                    <input id="organization-name" name="name" required maxlength="255"
                        value="{{ old('name', $organization->name) }}" placeholder="Masukkan nama organisasi"
                        class="w-full rounded-xl border border-[#DDE5DD] bg-white px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A5B0A6] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">

                    <p class="mt-2 text-xs text-[#96A197]">
                        Nama resmi organisasi yang ditampilkan dalam workspace.
                    </p>
                </div>

                {{-- SLUG & EMAIL --}}
                <div class="grid gap-6 md:grid-cols-2">

                    <div>
                        <label for="organization-slug" class="mb-2 block text-sm font-medium text-[#354A3B]">
                            Kode Unik Organisasi
                            <span class="text-red-500">*</span>
                        </label>

                        <div
                            class="flex overflow-hidden rounded-xl border border-[#DDE5DD] transition focus-within:border-[#78947B] focus-within:ring-4 focus-within:ring-[#78947B]/10">
                            <div class="flex items-center border-r border-[#E5EBE5] bg-[#F7F9F7] px-3 text-[#8C9A8E]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path
                                        d="M10 13a5 5 0 0 0 7.07 0l3-3A5 5 0 0 0 13 2.93l-1.72 1.72M14 11a5 5 0 0 0-7.07 0l-3 3A5 5 0 0 0 11 21.07l1.72-1.72" />
                                </svg>
                            </div>

                            <input id="organization-slug" name="slug" required
                                value="{{ old('slug', $organization->slug) }}" placeholder="nama-organisasi"
                                class="min-w-0 flex-1 border-0 bg-white px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A5B0A6] focus:outline-none focus:ring-0">
                        </div>

                        <p class="mt-2 text-xs text-[#96A197]">
                            Gunakan huruf, angka, tanda hubung atau underscore.
                        </p>
                    </div>

                    <div>
                        <label for="organization-email" class="mb-2 block text-sm font-medium text-[#354A3B]">
                            Surel Kontak
                        </label>

                        <div
                            class="flex overflow-hidden rounded-xl border border-[#DDE5DD] transition focus-within:border-[#78947B] focus-within:ring-4 focus-within:ring-[#78947B]/10">
                            <div class="flex items-center border-r border-[#E5EBE5] bg-[#F7F9F7] px-3 text-[#8C9A8E]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>
                            </div>

                            <input id="organization-email" type="email" name="email"
                                value="{{ old('email', $organization->email) }}" placeholder="kontak@organisasi.com"
                                class="min-w-0 flex-1 border-0 bg-white px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A5B0A6] focus:outline-none focus:ring-0">
                        </div>

                        <p class="mt-2 text-xs text-[#96A197]">
                            Surel kontak resmi organisasi.
                        </p>
                    </div>
                </div>

                {{-- ORGANIZATION STATUS --}}
                <div>
                    <label for="organization-status" class="mb-2 block text-sm font-medium text-[#354A3B]">
                        Status Organisasi
                    </label>

                    <select id="organization-status" name="status"
                        class="w-full rounded-xl border border-[#DDE5DD] bg-white px-4 py-3 text-sm text-[#263B32] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 md:max-w-md">
                        <option value="active" {{ old('status', $organization->status) == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive" {{ old('status', $organization->status) == 'inactive' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    <p class="mt-2 text-xs text-[#96A197]">
                        Status menentukan kondisi organisasi dalam sistem.
                    </p>
                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div
                class="flex flex-col-reverse gap-3 border-t border-[#EDF1ED] bg-[#FAFBFA] px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p class="text-xs text-[#96A197]">
                    Pastikan informasi sudah benar sebelum menyimpan.
                </p>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#78947B]/20">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                        <path d="M17 21v-8H7v8M7 3v5h8" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>

        {{-- PRIVACY & SECURITY --}}
        <div class="relative overflow-hidden rounded-2xl border border-[#DCE8DC] bg-[#F4F8F3] p-6">
            <div class="flex items-start gap-4">
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#DCE8DC] bg-white text-[#52735A]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-[#263B32]">
                        Privasi & Keamanan Data
                    </h3>

                    <p class="mt-2 max-w-3xl text-sm leading-6 text-[#687A6C]">
                        Organisasi Administrator mengelola konfigurasi organisasi. Hasil self-assessment dan analisis wajah
                        individu tetap bersifat privat dan tidak ditampilkan melalui halaman pengaturan ini.
                    </p>

                    <div class="mt-4 flex items-center gap-2 text-xs font-medium text-[#52735A]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                        </svg>
                        <span>Ruang kerja dengan perlindungan privasi</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
