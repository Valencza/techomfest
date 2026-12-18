@extends('wellbeing.layouts.hr')

@section('title', 'Program Detail')
@section('page-title', 'Program Detail')

@section('content')
    <div class="space-y-8">

        {{-- PAGE HEADER --}}
        <div>
            <a href="{{ route('wellbeing.hr.programs') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#78947B] transition hover:text-[#263B32]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7" />
                </svg>
                Kembali ke program
            </a>

            <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#78947B]">
                        Pengelolaan Program
                    </p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-[#263B32]">
                        Detail Program
                    </h1>
                    <p class="mt-2 text-sm text-[#829087]">
                        Kelola peserta, kehadiran, dan evaluasi program wellbeing.
                    </p>
                </div>

                <div class="flex items-center gap-2 rounded-xl border border-[#E5EBE5] bg-white px-4 py-3 shadow-sm">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EC] text-[#52735A]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path d="M8 2v4m8-4v4M3 10h18m-12 4h6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium uppercase tracking-wider text-[#91A095]">
                            Ringkasan Program
                        </p>
                        <p class="text-sm font-semibold text-[#354A3B]">
                            Ruang Kerja SDM
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">Berhasil diperbarui</p>
                    <p class="mt-1 text-sm text-emerald-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- PROGRAM INFORMATION --}}
        <section class="relative overflow-hidden rounded-2xl border border-[#E1E9E1] bg-white shadow-sm">
            <div class="h-1.5 bg-[#78947B]"></div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#52735A]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <path d="M8 2v4m8-4v4M3 10h18m-12 4h6" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl font-semibold leading-7 text-[#263B32] sm:text-2xl">
                                {{ $program->title }}
                            </h2>
                            <p class="mt-2 text-xs font-medium uppercase tracking-wider text-[#91A095]">
                                Informasi Program
                            </p>
                        </div>
                    </div>

                    @if ($program->status === 'active')
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Aktif
                        </span>
                    @elseif($program->status === 'upcoming')
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                            Akan Datang
                        </span>
                    @else
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                            {{ ucfirst($program->status) }}
                        </span>
                    @endif
                </div>

                <div class="mt-6 rounded-xl bg-[#F7F9F7] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#91A095]">
                        Deskripsi Program
                    </p>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#647466]">
                        {{ $program->description }}
                    </p>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-3 rounded-xl border border-[#E5EBE5] bg-white px-4 py-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EC] text-[#52735A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M16 3v4M8 3v4M3 11h18" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase tracking-wider text-[#91A095]">
                                Tanggal Mulai
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#354A3B]">
                                {{ \Carbon\Carbon::parse($program->start_date)->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-xl border border-[#E5EBE5] bg-white px-4 py-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EC] text-[#52735A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M16 3v4M8 3v4M3 11h18m4 4h-6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase tracking-wider text-[#91A095]">
                                Tanggal Selesai
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#354A3B]">
                                {{ \Carbon\Carbon::parse($program->end_date)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATISTICS --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([['Pendaftar', $participantCount, 'Total peserta terdaftar', 'users'], ['Hadir', $attendedCount, 'Peserta yang hadir', 'check'], ['Kehadiran', $attendanceRate . '%', 'Tingkat kehadiran program', 'chart'], ['Rata-rata rating', $showEvaluationStats ? number_format((float) $averagePenilaian, 1) . '/5' : 'Belum tersedia', 'Penilaian agregat peserta', 'star']] as [$label, $value, $description, $icon])
                <div
                    class="rounded-2xl border border-[#E5EBE5] bg-white p-5 shadow-sm transition hover:border-[#CAD9CA] hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-[#829087]">{{ $label }}</p>
                            <p class="mt-3 text-2xl font-semibold tracking-tight text-[#263B32]">
                                {{ $value }}
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#52735A]">
                            @if ($icon === 'users')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            @elseif($icon === 'check')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            @elseif($icon === 'chart')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="M3 3v18h18M8 16v-5m5 5V7m5 9V4" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                                </svg>
                            @endif
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-[#96A197]">
                        {{ $description }}
                    </p>
                </div>
            @endforeach
        </section>

        {{-- PARTICIPANT MANAGEMENT --}}
        <section class="overflow-hidden rounded-2xl border border-[#E5EBE5] bg-white shadow-sm">

            <div
                class="flex flex-col gap-3 border-b border-[#EDF1ED] px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <div>
                    <h2 class="text-base font-semibold text-[#263B32]">
                        Daftar Peserta & Kehadiran
                    </h2>
                    <p class="mt-1 text-sm text-[#89968B]">
                        Periksa status peserta dan perbarui kehadiran program.
                    </p>
                </div>

                <div class="flex items-center gap-2 rounded-lg bg-[#F3F7F2] px-3 py-2 text-xs font-medium text-[#52735A]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path
                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    Pengelolaan Peserta
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead>
                        <tr class="bg-[#F8FAF8] text-[11px] font-semibold uppercase tracking-wider text-[#829087]">
                            <th class="px-6 py-4 sm:px-8">Peserta</th>
                            <th class="px-6 py-4">Surel</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Perbarui Kehadiran</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">
                        @forelse($participants as $participant)
                            <tr class="transition hover:bg-[#FAFCFA]">
                                <td class="px-6 py-4 sm:px-8">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-sm font-semibold text-[#52735A]">
                                            {{ strtoupper(substr($participant->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-[#354A3B]">
                                                {{ $participant->user->name ?? 'Akun tidak tersedia' }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#96A197]">Peserta Program</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-[#788579]">
                                    {{ $participant->user->email ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($participant->status === 'attended')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Hadir
                                        </span>
                                    @elseif($participant->status === 'cancelled')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Batal
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Terdaftar
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <form method="POST"
                                        action="{{ route('wellbeing.hr.programs.attendance', [$program->id, $participant->id]) }}"
                                        class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                            class="cursor-pointer rounded-lg border border-[#DDE5DD] bg-white px-3 py-2 text-xs text-[#354A3B] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                                            <option value="registered"
                                                {{ $participant->status === 'registered' ? 'selected' : '' }}>
                                                Terdaftar
                                            </option>
                                            <option value="attended"
                                                {{ $participant->status === 'attended' ? 'selected' : '' }}>
                                                Hadir
                                            </option>
                                            <option value="cancelled"
                                                {{ $participant->status === 'cancelled' ? 'selected' : '' }}>
                                                Batal
                                            </option>
                                        </select>

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-[#78947B]/20">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                                                <path d="M17 21v-8H7v8M7 3v5h8" />
                                            </svg>
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#78947B]">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.7">
                                            <path
                                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                                        </svg>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-[#354A3B]">
                                        Belum ada peserta
                                    </p>
                                    <p class="mt-1 text-xs text-[#96A197]">
                                        Peserta yang terdaftar akan muncul di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- PROGRAM EVALUATION --}}
        <section class="overflow-hidden rounded-2xl border border-[#E1E9E1] bg-white shadow-sm">
            <div class="flex items-start gap-4 border-b border-[#EDF1ED] px-6 py-5 sm:px-8">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF3EC] text-[#52735A]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-[#263B32]">
                        Evaluasi Program
                    </h2>
                    <p class="mt-1 text-sm text-[#89968B]">
                        Ringkasan umpan balik dan penilaian peserta.
                    </p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if ($showEvaluationStats)
                    <div class="flex items-start gap-4 rounded-xl border border-[#DCE8DC] bg-[#F4F8F3] p-5">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#52735A] shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-[#354A3B]">
                                Evaluasi tersedia
                            </p>
                            <p class="mt-2 text-sm leading-6 text-[#687A6C]">
                                Rata-rata rating ditampilkan secara agregat dari {{ $evaluationCount }} respons. Identitas
                                dan komentar individual tidak ditampilkan kepada HR.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex items-start gap-4 rounded-xl border border-amber-100 bg-amber-50/70 p-5">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4m0 4h.01" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-amber-900">
                                Evaluasi belum tersedia
                            </p>
                            <p class="mt-2 text-sm leading-6 text-amber-800">
                                Statistik evaluasi disembunyikan sampai terkumpul minimal 10 respons untuk menjaga privasi
                                peserta. Respons saat ini: {{ $evaluationCount }}.
                            </p>
                            <div class="mt-4 h-1.5 w-full max-w-xs overflow-hidden rounded-full bg-amber-100">
                                <div class="h-full rounded-full bg-amber-400"
                                    style="width: {{ min(($evaluationCount / 10) * 100, 100) }}%"></div>
                            </div>
                            <p class="mt-2 text-xs font-medium text-amber-700">
                                {{ $evaluationCount }} dari 10 respons minimum
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

    </div>
@endsection
