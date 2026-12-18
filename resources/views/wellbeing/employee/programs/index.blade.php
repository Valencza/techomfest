
@extends('wellbeing.layouts.employee')

@section('title', 'Wellbeing Programs')
@section('page-title', 'Wellbeing Programs')

@section('content')
    <div class="space-y-7">

        {{-- HEADER --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-[#78947B]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#78947B]"></span>
                    Kesejahteraan Karyawan
                </div>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-[#263B32]">
                    Program Kesejahteraan
                </h1>

                <p class="mt-2 text-sm text-[#879387]">
                    Jelajahi kegiatan yang dirancang untuk mendukung kesejahteraan Anda.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-[#E5EBE5] bg-white px-4 py-3 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#52735A]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3v3m0 12v3M3 12h3m12 0h3" />
                        <circle cx="12" cy="12" r="5" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-[#91A095]">
                        Ruang Kerja Anda
                    </p>
                    <p class="text-sm font-semibold text-[#354A3B]">
                        Kegiatan Kesejahteraan
                    </p>
                </div>
            </div>
        </div>

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-emerald-700">{{ session('success') }}</p>
            </div>
        @endif

        {{-- SEARCH FILTER --}}
        <form method="GET" class="rounded-2xl border border-[#E5EBE5] bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">

                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#91A095]" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>

                    <input name="search" value="{{ request('search') }}" placeholder="Cari program kesejahteraan..."
                        class="w-full rounded-xl border border-[#DDE5DD] bg-[#FAFCFA] py-3 pl-11 pr-4 text-sm text-[#263B32] placeholder:text-[#A5B0A6] transition focus:border-[#78947B] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                </div>

                <div class="relative lg:w-52">
                    <select name="status"
                        class="w-full cursor-pointer appearance-none rounded-xl border border-[#DDE5DD] bg-[#FAFCFA] px-4 py-3 pr-10 text-sm text-[#354A3B] transition focus:border-[#78947B] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                        <option value="">Semua Program</option>

                        @foreach (['upcoming' => 'Upcoming', 'active' => 'Ongoing', 'completed' => 'Completed'] as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#91A095]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </div>

                <button type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-[#78947B]/20">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 4h16l-6 7v6l-4 3v-9L4 4Z" />
                    </svg>
                    Cari
                </button>
            </div>
        </form>

        {{-- PROGRAM LIST --}}
        <div>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-[#263B32]">
                        Temukan Program
                    </h2>
                    <p class="mt-1 text-xs text-[#89968B]">
                        Jelajahi kegiatan yang tersedia di organisasi Anda.
                    </p>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">

                @forelse($programs as $program)
                    <article
                        class="group flex flex-col overflow-hidden rounded-2xl border border-[#E5EBE5] bg-white transition duration-200 hover:-translate-y-1 hover:border-[#CAD9CA] hover:shadow-lg">

                        {{-- TOP ACCENT --}}
                        <div class="h-1 bg-[#78947B]"></div>

                        <div class="flex flex-1 flex-col p-5">

                            {{-- STATUS --}}
                            <div class="flex items-center justify-between gap-3">

                                @if ($program->status === 'active')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Sedang Berlangsung
                                    </span>
                                @elseif($program->status === 'upcoming')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                        Akan Datang
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                        Selesai
                                    </span>
                                @endif

                                @if ($program->participants->isNotEmpty())
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#52735A]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>
                                        Diikuti
                                    </span>
                                @endif
                            </div>

                            {{-- PROGRAM TITLE --}}
                            <h3
                                class="mt-5 text-lg font-semibold leading-7 text-[#263B32] transition group-hover:text-[#52735A]">
                                {{ $program->title }}
                            </h3>

                            {{-- DESCRIPTION --}}
                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-[#788579]">
                                {{ $program->description }}
                            </p>

                            {{-- SCHEDULE --}}
                            <div class="mt-5 flex items-center gap-3 rounded-xl border border-[#E8EEE8] bg-[#F8FAF8] p-3.5">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#78947B] shadow-sm">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path d="M16 3v4M8 3v4M3 11h18" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[10px] font-medium uppercase tracking-wider text-[#96A197]">
                                        Jadwal Program
                                    </p>
                                    <p class="mt-1 text-xs font-semibold text-[#354A3B]">
                                        {{ $program->start_date->format('d M Y') }}
                                        <span class="mx-1 text-[#A5B0A6]">—</span>
                                        {{ $program->end_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>

                            {{-- DETAIL --}}
                            <a href="{{ route('wellbeing.employee.programs.show', $program->id) }}"
                                class="mt-5 inline-flex w-full cursor-pointer items-center justify-between rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                                <span>Jelajahi Program</span>

                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>

                        </div>
                    </article>

                @empty

                    <div
                        class="col-span-full rounded-2xl border border-dashed border-[#DCE5DC] bg-white px-6 py-14 text-center">
                        <div
                            class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF3EC] text-[#78947B]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <path d="M8 2v4m8-4v4M3 10h18" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-[#354A3B]">
                            Program tidak ditemukan
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#89968B]">
                            Belum ada program tersedia atau tidak ditemukan berdasarkan pencarianmu.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-[#E5EBE5] pt-5">
            {{ $programs->links() }}
        </div>

    </div>
@endsection
