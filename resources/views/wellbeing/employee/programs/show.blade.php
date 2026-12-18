@extends('wellbeing.layouts.employee')

@section('title', 'Detail Program')
@section('page-title', 'Detail Program')

@section('content')

    <div class="mx-auto max-w-8xl space-y-6">

        {{-- BACK NAVIGATION --}}
        <a href="{{ route('wellbeing.employee.programs') }}"
            class="group inline-flex items-center gap-2 text-sm font-medium text-[#66806D] transition hover:text-emerald-800">

            <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>

            Programs
        </a>


        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 rounded-xl border border-emerald-100 bg-[#F1F7F1] px-4 py-3.5 text-sm text-emerald-800">

                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>

                {{ session('success') }}
            </div>
        @endif


        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div
                class="flex items-center gap-3 rounded-xl border border-red-100 bg-red-50 px-4 py-3.5 text-sm text-red-700">

                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 8v4m0 4h.01" />
                </svg>

                {{ $errors->first() }}
            </div>
        @endif


        {{-- PROGRAM CARD --}}
        <section class="overflow-hidden rounded-2xl border border-[#E1E9E0] bg-white shadow-sm">

            {{-- PROGRAM HEADER --}}
            <div
                class="border-b border-[#E5EBE3] bg-gradient-to-r from-[#F2F7F1] via-white to-white px-6 py-7 sm:px-8 sm:py-9">

                <div class="flex flex-wrap items-center gap-3">

                    @if ($program->status === 'active')
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                            Aktif
                        </span>
                    @elseif($program->status === 'upcoming')
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-[#DCE8DC] bg-[#E8EFE7] px-3 py-1 text-xs font-medium text-[#426B53]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#587A60]"></span>
                            Akan Datang
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-500">
                            Selesai
                        </span>
                    @endif

                    <span class="text-xs text-gray-400">
                        Wellbeing Program
                    </span>

                </div>

                <h1 class="mt-5 max-w-3xl text-2xl font-semibold leading-snug tracking-tight text-[#263B32] sm:text-3xl">
                    {{ $program->title }}
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#718173]">
                    Program wellbeing untuk mendukung kesehatan, keseimbangan, dan kualitas hidup di lingkungan kerja.
                </p>

            </div>


            {{-- PROGRAM BODY --}}
            <div class="px-6 py-7 sm:px-8 sm:py-8">

                {{-- DATE INFORMATION --}}
                <div class="grid gap-4 sm:grid-cols-2">

                    <div class="flex items-center gap-4 rounded-xl border border-[#E6ECE4] bg-[#FAFCF9] p-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7] text-[#426B53]">

                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>

                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Tanggal mulai</p>
                            <p class="mt-1 text-sm font-semibold text-[#263B32]">
                                {{ $program->start_date->format('d M Y') }}
                            </p>
                        </div>

                    </div>


                    <div class="flex items-center gap-4 rounded-xl border border-[#E6ECE4] bg-[#FAFCF9] p-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7] text-[#426B53]">

                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                            </svg>

                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Tanggal selesai</p>
                            <p class="mt-1 text-sm font-semibold text-[#263B32]">
                                {{ $program->end_date->format('d M Y') }}
                            </p>
                        </div>

                    </div>

                </div>


                {{-- DESCRIPTION --}}
                <div class="mt-9">

                    <div class="flex items-center gap-2.5">

                        <span class="h-5 w-1 rounded-full bg-emerald-800"></span>

                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Tentang program ini
                        </h2>

                    </div>

                    <p class="mt-4 whitespace-pre-line text-sm leading-7 text-[#647467]">
                        {{ $program->description }}
                    </p>

                </div>


                {{-- REGISTRATION ACTION --}}
                <div class="mt-9 border-t border-[#E8EDE7] pt-6">

                    @if (!$participation && in_array($program->status, ['upcoming', 'active']))

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <h3 class="text-sm font-semibold text-[#263B32]">
                                    Ikuti program ini
                                </h3>

                                <p class="mt-1 text-xs text-[#839084]">
                                    Daftarkan dirimu untuk mengikuti kegiatan wellbeing ini.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('wellbeing.employee.programs.register', $program->id) }}">
                                @csrf

                                <button type="submit"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-emerald-800 px-5 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-800 focus:ring-offset-2 sm:w-auto">

                                    Daftar program

                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7" />
                                    </svg>

                                </button>
                            </form>

                        </div>
                    @elseif($participation)
                        {{-- PARTICIPATION STATUS --}}
                        <div class="flex items-center gap-4 rounded-xl border border-[#DCE8DC] bg-[#F4F8F3] p-4">

                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E3EDE1] text-emerald-800">

                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>

                            </div>

                            <div class="min-w-0">
                                <p class="text-xs text-[#758575]">
                                    Status keikutsertaan
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#263B32]">
                                    {{ ucfirst($participation->status) }}
                                </p>
                            </div>

                        </div>


                        {{-- CANCEL REGISTRATION --}}
                        @if ($participation->status === 'registered' && $program->start_date->isFuture())
                            <form method="POST" action="{{ route('wellbeing.employee.programs.cancel', $program->id) }}"
                                class="mt-4">

                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex cursor-pointer items-center justify-center gap-2
    rounded-lg border border-red-200 bg-white
    px-4 py-2.5 text-sm font-medium text-red-600
    transition duration-200
    hover:border-red-300 hover:bg-red-50 hover:text-red-700
    focus:outline-none focus:ring-2 focus:ring-red-500/20">

                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>

                                    Batalkan pendaftaran
                                </button>

                            </form>
                        @endif

                    @endif

                </div>

            </div>

        </section>


        {{-- EVALUATION SECTION --}}
        @if ($participation && $participation->status === 'attended')

            <section class="overflow-hidden rounded-2xl border border-[#E1E9E0] bg-white shadow-sm">

                {{-- SECTION HEADER --}}
                <div class="border-b border-[#E8EDE7] bg-[#FAFCF9] px-6 py-5 sm:px-8">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8EFE7] text-emerald-800">

                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3l2.7 5.47L21 9.38l-4.5 4.38 1.06 6.19L12 17.03l-5.56 2.92 1.06-6.19L3 9.38l6.3-.91L12 3z" />
                            </svg>

                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-[#263B32]">
                                Evaluasi Program
                            </h2>

                            <p class="mt-1 text-xs text-[#839084]">
                                Bagikan pengalamanmu untuk meningkatkan kualitas program.
                            </p>
                        </div>

                    </div>

                </div>


                {{-- FORM --}}
                <div class="p-6 sm:p-8">

                    @if ($evaluation)
                        <div class="mb-6 rounded-xl border border-[#DCE8DC] bg-[#F4F8F3] px-4 py-3 text-sm text-[#426B53]">
                            Evaluasi berhasil dikirim. Kamu dapat memperbaruinya melalui formulir di bawah.
                        </div>
                    @endif


                    <form method="POST" action="{{ route('wellbeing.employee.programs.evaluate', $program->id) }}"
                        class="space-y-6">

                        @csrf


                        {{-- RATING --}}
                        <div>

                            <label for="rating" class="block text-sm font-medium text-[#263B32]">
                                Penilaian <span class="text-red-500">*</span>
                            </label>

                            <p class="mt-1 text-xs text-[#839084]">
                                Pilih rating antara 1 hingga 5.
                            </p>

                            <select id="rating" name="rating" required
                                class="mt-3 block w-full cursor-pointer rounded-lg border border-[#DCE4D9] bg-white px-3.5 py-2.5 text-sm text-[#263B32] outline-none transition focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/10 sm:max-w-sm">

                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}"
                                        {{ old('rating', $evaluation->rating ?? '') == $i ? 'selected' : '' }}>
                                        {{ $i }} —
                                        {{ $i === 5 ? 'Sangat baik' : ($i === 1 ? 'Kurang baik' : '') }}
                                    </option>
                                @endfor

                            </select>

                        </div>


                        {{-- FEEDBACK --}}
                        <div>

                            <label for="feedback" class="block text-sm font-medium text-[#263B32]">
                                Umpan Balik
                                <span class="font-normal text-[#9AA69A]">(Opsional)</span>
                            </label>

                            <p class="mt-1 text-xs text-[#839084]">
                                Tuliskan saran atau pengalamanmu selama mengikuti program.
                            </p>

                            <textarea id="feedback" name="feedback" rows="4" maxlength="2000" placeholder="Tulis feedback di sini..."
                                class="mt-3 block w-full resize-y rounded-lg border border-[#DCE4D9] bg-white px-3.5 py-3 text-sm leading-6 text-[#263B32] outline-none transition placeholder:text-gray-400 focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800/10">{{ old('feedback', $evaluation->feedback ?? '') }}</textarea>

                        </div>


                        {{-- SUBMIT --}}
                        <div
                            class="flex flex-col gap-4 border-t border-[#E8EDE7] pt-5 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs text-[#839084]">
                                Terima kasih atas feedback yang kamu berikan.
                            </p>

                            <button type="submit"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-emerald-800 px-5 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-800 focus:ring-offset-2">

                                {{ $evaluation ? 'Perbarui evaluasi' : 'Kirim evaluasi' }}

                            </button>

                        </div>

                    </form>

                </div>

            </section>

        @endif

    </div>

@endsection

