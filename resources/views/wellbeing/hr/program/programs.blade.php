@extends('wellbeing.layouts.hr')

@section('title', 'Wellbeing Programs')
@section('page-title', 'Wellbeing Programs')

@section('content')

    <div class="space-y-7">

        {{-- PAGE HEADER --}}
        <section class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="flex items-center justify-center w-7 h-7 rounded-lg bg-[#EDF3EC] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v8" />
                            <path d="M8 12h8" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>

                    <p class="text-[10px] font-semibold tracking-[0.16em] uppercase text-[#78947B]">
                        Inisiatif Tempat Kerja
                    </p>
                </div>

                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Program Kesejahteraan
                </h1>

                <p class="text-[13px] text-[#89948B] mt-2 leading-relaxed">
                    Buat dan kelola inisiatif kesejahteraan untuk organisasi Anda.
                </p>
            </div>

            <button type="button" onclick="openCreateProgramModal()"
                class="inline-flex bg-emerald-800 items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-xs font-semibold text-white transition duration-200 hover:opacity-90 active:scale-[0.98]"
                style=" box-shadow: 0 3px 10px rgba(53, 77, 64, 0.12);">

                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>

                Buat Program
            </button>
        </section>


        {{-- FLASH SUCCESS --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-[#DCE9D9] bg-[#F3F8F1] p-4">
                <div class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#E2EEDD] text-[#587A60]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#526C54]">
                        Tindakan berhasil diselesaikan
                    </p>
                    <p class="text-xs text-[#789078] mt-1">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif


        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="rounded-xl border border-[#F0DDD9] bg-[#FBF5F3] p-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="#A66D61" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>

                    <p class="text-xs font-semibold text-[#98665C]">
                        Silakan periksa informasi berikut
                    </p>
                </div>

                <div class="space-y-1 pl-6">
                    @foreach ($errors->all() as $error)
                        <p class="text-xs text-[#A66D61]">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif


        {{-- PROGRAM STATISTICS --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-medium text-[#89948B]">
                        Total Program
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#EDF3EC] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M8 2v4" />
                            <path d="M16 2v4" />
                            <path d="M3 10h18" />
                            <path d="M8 14h3" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $totalPrograms }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Seluruh inisiatif organisasi
                </p>
            </div>

            {{-- ACTIVE --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-medium text-[#89948B]">
                        Program Aktif
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#E8F2E6] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $activePrograms }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Inisiatif yang sedang berjalan
                </p>
            </div>

            {{-- UPCOMING --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-medium text-[#89948B]">
                        Program Mendatang
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#F1F2EA] text-[#7C8462]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4" />
                            <path d="M8 2v4" />
                            <path d="M3 10h18" />
                            <path d="m9 16 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $upcomingPrograms }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Dijadwalkan untuk kegiatan mendatang
                </p>
            </div>

            {{-- COMPLETED --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-medium text-[#89948B]">
                        Program Selesai
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#F0F2F0] text-[#718276]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3" />
                            <path d="M16 3h5v5" />
                            <path d="m9 12 3 3L21 6" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $completedPrograms }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Inisiatif yang telah diselesaikan
                </p>
            </div>

        </section>


        {{-- CREATE PROGRAM --}}


        {{-- PROGRAM LIST --}}
        <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6 sm:p-7">

            {{-- SECTION HEADER --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between mb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#EDF3EC] text-[#587A60]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M8 6h13" />
                                <path d="M8 12h13" />
                                <path d="M8 18h13" />
                                <path d="M3 6h.01" />
                                <path d="M3 12h.01" />
                                <path d="M3 18h.01" />
                            </svg>
                        </div>

                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Daftar Program
                        </h2>
                    </div>

                    <p class="text-[11px] text-[#929B93] mt-2">
                        Manage and monitor wellbeing initiatives within your organization.
                    </p>
                </div>

                <div
                    class="inline-flex items-center gap-2 rounded-lg border border-[#E9EDE8] bg-[#FAFBF9] px-3 py-2 w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                    <span class="text-[10px] font-medium text-[#728273]">
                        Program Organisasi
                    </span>
                </div>
            </div>


            {{-- SEARCH & FILTER --}}
            <form method="GET" class="mb-6 rounded-xl border border-[#EEF1EC] bg-[#FAFBF9] p-4">
                <div class="grid gap-3 sm:grid-cols-3">

                    <div class="sm:col-span-1">
                        <label class="mb-2 block text-[10px] font-semibold text-[#728273]">
                            Cari Program
                        </label>

                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="#929B93" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>

                            <input name="search" value="{{ request('search') }}" placeholder="Cari judul program"
                                class="w-full rounded-xl border border-[#E2E8E0] bg-white pl-9 pr-3 py-3 text-xs text-[#526257] placeholder-[#A7B0A7] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-[10px] font-semibold text-[#728273]">
                            Status Program
                        </label>

                        <select name="status"
                            class="w-full rounded-xl border border-[#E2E8E0] bg-white px-3 py-3 text-xs text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">

                            <option value="">Semua Status</option>

                            @foreach (['upcoming', 'active', 'completed'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="inline-flex bg-emerald-800 items-center justify-center gap-2 w-full rounded-xl px-4 py-3 text-xs font-semibold text-white transition duration-200 hover:opacity-90"
                            >

                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>

                            Terapkan Saring
                        </button>
                    </div>

                </div>
            </form>


            {{-- PROGRAM ITEMS --}}
            <div class="space-y-4">

                @forelse($programs as $program)
                    <article
                        class="rounded-2xl border border-[#E9EDE8] bg-white p-5 transition duration-200 hover:border-[#D6E1D3]">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            {{-- PROGRAM DETAILS --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h3 class="text-sm font-semibold text-[#263B32]">
                                        {{ $program->title }}
                                    </h3>

                                    @if ($program->status === 'active')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F2E6] px-3 py-1 text-[10px] font-semibold text-[#587A60]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                                            Aktif
                                        </span>
                                    @elseif($program->status === 'upcoming')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#F1F2EA] px-3 py-1 text-[10px] font-semibold text-[#7C8462]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#A2A47A]"></span>
                                            Akan Datang
                                        </span>
                                    @elseif($program->status === 'completed')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#F0F2F0] px-3 py-1 text-[10px] font-semibold text-[#718276]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#8B9A8D]"></span>
                                            Selesai
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-[#F0F2F0] px-3 py-1 text-[10px] font-semibold text-[#718276]">
                                            {{ ucfirst($program->status) }}
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-3 whitespace-pre-line text-xs leading-relaxed text-[#758178]">
                                    {{ $program->description }}
                                </p>

                                {{-- PROGRAM DATES --}}
                                <div class="flex flex-wrap items-center gap-2 mt-4">

                                    <div
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#F7F9F6] border border-[#EEF1EC] px-3 py-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                            viewBox="0 0 24 24" fill="none" stroke="#829482" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <path d="M16 2v4" />
                                            <path d="M8 2v4" />
                                            <path d="M3 10h18" />
                                        </svg>

                                        <span class="text-[10px] font-medium text-[#728273]">
                                            {{ \Carbon\Carbon::parse($program->start_date)->format('d M Y') }}
                                        </span>
                                    </div>

                                    <span class="text-[10px] text-[#B0B8B0]">—</span>

                                    <div
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#F7F9F6] border border-[#EEF1EC] px-3 py-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                            viewBox="0 0 24 24" fill="none" stroke="#829482" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <path d="M16 2v4" />
                                            <path d="M8 2v4" />
                                            <path d="M3 10h18" />
                                        </svg>

                                        <span class="text-[10px] font-medium text-[#728273]">
                                            {{ \Carbon\Carbon::parse($program->end_date)->format('d M Y') }}
                                        </span>
                                    </div>

                                </div>

                            </div>


                            {{-- PROGRAM ACTIONS --}}
                            <div class="flex flex-wrap items-center gap-2 shrink-0">

                                <a href="{{ route('wellbeing.hr.programs.show', $program) }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E8E0] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#526257] transition duration-200 hover:bg-[#F7F9F6] hover:border-[#CCD8C9]">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                    Detail
                                </a>

                                <button type="button"
                                    onclick="document.getElementById('edit-program-{{ $program->id }}').classList.toggle('hidden')"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E8E0] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#526257] transition duration-200 hover:bg-[#F7F9F6] hover:border-[#CCD8C9]">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                    </svg>

                                    Ubah
                                </button>

                                <form method="POST" action="{{ route('wellbeing.hr.programs.destroy', $program) }}"
                                    onsubmit="return confirm('Hapus program ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#F0E1DE] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#A66D61] transition duration-200 hover:bg-[#FBF5F3] hover:border-[#E8CFC9]">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18" />
                                            <path d="M8 6V4h8v2" />
                                            <path d="m19 6-1 14H6L5 6" />
                                            <path d="M10 11v5" />
                                            <path d="M14 11v5" />
                                        </svg>

                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>


                        {{-- EDIT PROGRAM FORM --}}
                        <form id="edit-program-{{ $program->id }}" method="POST"
                            action="{{ route('wellbeing.hr.programs.update', $program) }}"
                            class="mt-5 hidden rounded-xl border border-[#E6ECE3] bg-[#F8FAF7] p-5">

                            @csrf
                            @method('PUT')

                            <div class="flex items-center gap-2 mb-5">
                                <div
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="text-xs font-semibold text-[#263B32]">
                                        Ubah Program
                                    </h4>
                                    <p class="text-[10px] text-[#929B93] mt-0.5">
                                        Update the program information below.
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">

                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-[11px] font-semibold text-[#526257]">
                                        Judul Program
                                    </label>

                                    <input name="title" value="{{ $program->title }}" required maxlength="255"
                                        class="w-full rounded-xl border border-[#E2E8E0] bg-white px-4 py-3 text-xs text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-[11px] font-semibold text-[#526257]">
                                        Deskripsi
                                    </label>

                                    <textarea name="description" rows="3" required
                                        class="w-full rounded-xl border border-[#E2E8E0] bg-white px-4 py-3 text-xs text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition resize-y">{{ $program->description }}</textarea>
                                </div>

                                <div>
                                    <label class="mb-2 block text-[11px] font-semibold text-[#526257]">
                                        Tanggal Mulai
                                    </label>

                                    <input type="date" name="start_date"
                                        value="{{ \Carbon\Carbon::parse($program->start_date)->format('Y-m-d') }}"
                                        required
                                        class="w-full rounded-xl border border-[#E2E8E0] bg-white px-4 py-3 text-xs text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                                </div>

                                <div>
                                    <label class="mb-2 block text-[11px] font-semibold text-[#526257]">
                                        Tanggal Selesai
                                    </label>

                                    <input type="date" name="end_date"
                                        value="{{ \Carbon\Carbon::parse($program->end_date)->format('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-[#E2E8E0] bg-white px-4 py-3 text-xs text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                                </div>

                                <div class="md:col-span-2 flex justify-end pt-3 border-t border-[#E5EBE2]">
                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold text-white transition duration-200 hover:opacity-90"
                                        style="background-color: #354D40;">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>

                                        Perbarui Program
                                    </button>
                                </div>

                            </div>
                        </form>

                    </article>

                @empty

                    {{-- EMPTY STATE --}}
                    <div class="rounded-2xl border border-dashed border-[#DDE5DA] bg-[#FAFBF9] px-6 py-14 text-center">

                        <div
                            class="flex items-center justify-center w-14 h-14 rounded-2xl bg-[#EDF3EC] text-[#78947B] mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2" />
                                <path d="M8 2v4" />
                                <path d="M16 2v4" />
                                <path d="M3 10h18" />
                                <path d="M12 14v4" />
                                <path d="M10 16h4" />
                            </svg>
                        </div>

                        <h3 class="text-sm font-semibold text-[#263B32]">
                            Program Tidak Ditemukan
                        </h3>

                        <p class="text-xs text-[#929B93] mt-2 max-w-sm mx-auto leading-relaxed">
                            There are no wellbeing programs matching your current filters.
                            Create a new program to get started.
                        </p>

                        <a href="#create-program"
                            class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 mt-5 text-xs font-semibold text-white transition hover:opacity-90"
                            style="background-color: #354D40;">

                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>

                            Buat Program Pertama Anda
                        </a>

                    </div>
                @endforelse

            </div>


            {{-- PAGINATION --}}
            <div class="mt-6 pt-5 border-t border-[#EEF1EC]">
                {{ $programs->links() }}
            </div>

        </section>

    </div>
    {{-- CREATE PROGRAM MODAL --}}
    <div id="createProgramModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4 py-6">

        {{-- OVERLAY --}}
        <div class="absolute inset-0 bg-[#1C2B21]/40 backdrop-blur-sm" onclick="closeCreateProgramModal()"></div>

        {{-- MODAL CONTAINER --}}
        <div id="createProgramModalContent"
            class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-[#E9EDE8]"
            style="box-shadow: 0 24px 70px rgba(30, 45, 35, 0.18);">

            {{-- MODAL HEADER --}}
            <div class="flex items-start justify-between p-6 sm:p-7 border-b border-[#EEF1EC]">

                <div class="flex items-start gap-3">
                    <div
                        class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#EDF3EC] text-[#587A60] shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 5v14" />
                            <path d="M5 12h14" />
                            <rect x="3" y="3" width="18" height="18" rx="4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#78947B]">
                            Inisiatif Tempat Kerja
                        </p>

                        <h2 class="text-lg font-semibold text-[#263B32] mt-1">
                            Buat Program Baru
                        </h2>

                        <p class="text-xs text-[#929B93] mt-1 leading-relaxed">
                            Set up a wellbeing initiative for your organization.
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeCreateProgramModal()"
                    class="flex items-center justify-center w-9 h-9 rounded-xl border border-[#E9EDE8] text-[#829082] hover:bg-[#F5F7F4] transition">

                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>

            </div>

            {{-- MODAL BODY --}}
            <form method="POST" action="{{ route('wellbeing.hr.programs.store') }}">
                @csrf

                <div class="p-6 sm:p-7 space-y-5">

                    {{-- TITLE --}}
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-[#526257]">
                            Judul Program
                            <span class="text-[#B77C6D]">*</span>
                        </label>

                        <input name="title" value="{{ old('title') }}" required maxlength="255"
                            class="w-full rounded-xl border border-[#E2E8E0] bg-[#FCFDFC] px-4 py-3 text-sm text-[#526257] placeholder-[#A7B0A7] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition"
                            placeholder="e.g. Mindfulness Session">

                        <p class="text-[10px] text-[#929B93] mt-2">
                            Use a clear and descriptive name for your program.
                        </p>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-[#526257]">
                            Deskripsi
                            <span class="text-[#B77C6D]">*</span>
                        </label>

                        <textarea name="description" rows="4" required
                            class="w-full rounded-xl border border-[#E2E8E0] bg-[#FCFDFC] px-4 py-3 text-sm text-[#526257] placeholder-[#A7B0A7] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition resize-y"
                            placeholder="Describe the purpose, activities, and expected benefits of this program">{{ old('description') }}</textarea>
                    </div>

                    {{-- DATES --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-[#526257]">
                                Tanggal Mulai
                                <span class="text-[#B77C6D]">*</span>
                            </label>

                            <input type="date" name="start_date" value="{{ old('start_date') }}" required
                                class="w-full rounded-xl border border-[#E2E8E0] bg-[#FCFDFC] px-4 py-3 text-sm text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-[#526257]">
                                Tanggal Selesai
                                <span class="text-[#B77C6D]">*</span>
                            </label>

                            <input type="date" name="end_date" value="{{ old('end_date') }}" required
                                class="w-full rounded-xl border border-[#E2E8E0] bg-[#FCFDFC] px-4 py-3 text-sm text-[#526257] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 transition">
                        </div>

                    </div>

                    {{-- REQUIRED INFO --}}
                    <div class="rounded-xl bg-[#F8FAF7] border border-[#EEF1EC] px-4 py-3">
                        <p class="text-[10px] text-[#829082] leading-relaxed">
                            <span class="text-[#B77C6D]">*</span>
                            Kolom wajib diisi. Please ensure the program dates and details are correct.
                        </p>
                    </div>

                </div>

                {{-- MODAL FOOTER --}}
                <div
                    class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 px-6 sm:px-7 py-5 border-t border-[#EEF1EC] bg-[#FCFDFC]">

                    <button type="button" onclick="closeCreateProgramModal()"
                        class="inline-flex items-center justify-center rounded-xl border border-[#E2E8E0] bg-white px-5 py-3 text-xs font-semibold text-[#526257] hover:bg-[#F7F9F6] transition">
                        Batal
                    </button>

                    <button type="submit"
                        class="inline-flex items-center bg-emerald-800 justify-center gap-2 rounded-xl px-5 py-3 text-xs font-semibold text-white transition hover:opacity-90 active:scale-[0.98]"
                        style=" box-shadow: 0 3px 10px rgba(53, 77, 64, 0.12);">

                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                        Simpan Program
                    </button>

                </div>
            </form>

        </div>
    </div>


    {{-- MODAL SCRIPT --}}
    <script>
        function openCreateProgramModal() {
            const modal = document.getElementById('createProgramModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.style.overflow = 'hidden';
        }

        function closeCreateProgramModal() {
            const modal = document.getElementById('createProgramModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCreateProgramModal();
            }
        });

        @if ($errors->any() && old('title'))
            openCreateProgramModal();
        @endif
    </script>
@endsection
