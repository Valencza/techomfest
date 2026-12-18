@extends('wellbeing.layouts.employee')

@section('title', 'Wellbeing Check-in')
@section('page-title', 'Wellbeing Check-in')

@section('content')

    {{-- PAGE INTRODUCTION --}}
    <section class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-800">
                Refleksi Harian
            </p>
        </div>

        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#263B32]">
            Mari periksa kondisi diri Anda.
        </h1>

        <p class="text-sm text-[#89948B] mt-3 leading-relaxed max-w-2xl">
            Take a moment to understand how you are feeling today.
            There are no right or wrong answers.
        </p>
    </section>


    {{-- PROGRESS --}}
    <section class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6 mb-6 shadow-sm">

        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <p class="text-sm font-semibold text-[#263B32]">
                    Progres pemeriksaan kondisi Anda
                </p>

                <p class="text-xs text-[#929B93] mt-1.5">
                    Langkah 1 dari 4 · Suasana Hati Harian
                </p>
            </div>

            <div class="flex flex-col items-end">
                <span class="text-lg font-semibold text-emerald-800">
                    25%
                </span>
                <span class="text-[10px] text-[#929B93]">
                    Selesai
                </span>
            </div>
        </div>

        <div class="w-full h-2 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-1/4 h-full bg-emerald-800 rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 gap-2 mt-5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-xs font-semibold text-emerald-800">
                    Suasana Hati Harian
                </p>
            </div>

            <div class="min-w-0">
                <p class="text-[10px] sm:text-xs text-[#A0A9A1]">
                    Penilaian
                </p>
            </div>

            <div class="min-w-0">
                <p class="text-[10px] sm:text-xs text-[#A0A9A1]">
                    Analisis Wajah
                </p>
            </div>

            <div class="min-w-0 text-right">
                <p class="text-[10px] sm:text-xs text-[#A0A9A1]">
                    Hasil
                </p>
            </div>
        </div>

    </section>


    {{-- MOOD SELECTION --}}
    <form action="{{ route('wellbeing.employee.checkin.store') }}" method="POST">
        @csrf

        <section class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-8 shadow-sm">

            {{-- SECTION HEADER --}}
            <div class="mb-7">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#EAF1E9] text-emerald-800 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                        <path d="M9 9h.01"></path>
                        <path d="M15 9h.01"></path>
                    </svg>
                </div>

                <h2 class="text-lg sm:text-xl font-semibold text-[#263B32]">
                    Bagaimana perasaan Anda hari ini?
                </h2>

                <p class="text-xs sm:text-sm text-[#929B93] mt-2 leading-relaxed">
                    Pilih opsi yang paling menggambarkan suasana hati Anda saat ini.
                </p>
            </div>


            {{-- MOOD OPTIONS --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">

                {{-- VERY GOOD --}}
                <label class="group relative cursor-pointer">
                    <input type="radio" name="mood" value="very_good" class="sr-only" required>

                    <div
                        class="relative min-h-[135px] flex flex-col items-center justify-center text-center
            border border-[#E5EBE4] rounded-xl p-4 transition-all duration-200
            hover:border-emerald-300 hover:bg-[#F8FAF7]
            has-[:checked]:border-emerald-700
            has-[:checked]:bg-[#EDF4EC]
            has-[:checked]:ring-1 has-[:checked]:ring-emerald-700
            peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500">

                        <span class="text-3xl mb-3 transition-transform duration-200 group-hover:scale-110">😊</span>
                        <span class="text-xs font-semibold text-[#34443A]">Sangat Baik</span>
                        <span class="text-[10px] text-[#929B93] mt-1.5">Merasa sangat baik</span>

                        <span
                            class="absolute top-2.5 right-2.5 w-4 h-4 rounded-full border border-[#DCE5DA]
                flex items-center justify-center transition-all duration-200
                group-has-[:checked]:bg-emerald-700 group-has-[:checked]:border-emerald-700">
                            <svg class="w-2.5 h-2.5 text-white opacity-0 group-has-[:checked]:opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                </label>

                {{-- GOOD --}}
                <label class="group relative cursor-pointer">
                    <input type="radio" name="mood" value="good" class="sr-only">

                    <div
                        class="relative min-h-[135px] flex flex-col items-center justify-center text-center
            border border-[#E5EBE4] rounded-xl p-4 transition-all duration-200
            hover:border-emerald-300 hover:bg-[#F8FAF7]
            has-[:checked]:border-emerald-700
            has-[:checked]:bg-[#EDF4EC]
            has-[:checked]:ring-1 has-[:checked]:ring-emerald-700">

                        <span class="text-3xl mb-3 transition-transform duration-200 group-hover:scale-110">🙂</span>
                        <span class="text-xs font-semibold text-[#34443A]">Baik</span>
                        <span class="text-[10px] text-[#929B93] mt-1.5">Merasa positif</span>

                        <span
                            class="absolute top-2.5 right-2.5 w-4 h-4 rounded-full border border-[#DCE5DA]
                flex items-center justify-center transition-all duration-200
                group-has-[:checked]:bg-emerald-700 group-has-[:checked]:border-emerald-700">
                            <svg class="w-2.5 h-2.5 text-white opacity-0 group-has-[:checked]:opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                </label>

                {{-- OKAY --}}
                <label class="group relative cursor-pointer">
                    <input type="radio" name="mood" value="okay" class="sr-only">

                    <div
                        class="relative min-h-[135px] flex flex-col items-center justify-center text-center
            border border-[#E5EBE4] rounded-xl p-4 transition-all duration-200
            hover:border-emerald-300 hover:bg-[#F8FAF7]
            has-[:checked]:border-emerald-700
            has-[:checked]:bg-[#EDF4EC]
            has-[:checked]:ring-1 has-[:checked]:ring-emerald-700">

                        <span class="text-3xl mb-3 transition-transform duration-200 group-hover:scale-110">😐</span>
                        <span class="text-xs font-semibold text-[#34443A]">Cukup Baik</span>
                        <span class="text-[10px] text-[#929B93] mt-1.5">Biasa saja</span>

                        <span
                            class="absolute top-2.5 right-2.5 w-4 h-4 rounded-full border border-[#DCE5DA]
                flex items-center justify-center transition-all duration-200
                group-has-[:checked]:bg-emerald-700 group-has-[:checked]:border-emerald-700">
                            <svg class="w-2.5 h-2.5 text-white opacity-0 group-has-[:checked]:opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                </label>

                {{-- NOT GOOD --}}
                <label class="group relative cursor-pointer">
                    <input type="radio" name="mood" value="not_good" class="sr-only">

                    <div
                        class="relative min-h-[135px] flex flex-col items-center justify-center text-center
            border border-[#E5EBE4] rounded-xl p-4 transition-all duration-200
            hover:border-emerald-300 hover:bg-[#F8FAF7]
            has-[:checked]:border-emerald-700
            has-[:checked]:bg-[#EDF4EC]
            has-[:checked]:ring-1 has-[:checked]:ring-emerald-700">

                        <span class="text-3xl mb-3 transition-transform duration-200 group-hover:scale-110">😔</span>
                        <span class="text-xs font-semibold text-[#34443A]">Kurang Baik</span>
                        <span class="text-[10px] text-[#929B93] mt-1.5">Merasa kurang bersemangat</span>

                        <span
                            class="absolute top-2.5 right-2.5 w-4 h-4 rounded-full border border-[#DCE5DA]
                flex items-center justify-center transition-all duration-200
                group-has-[:checked]:bg-emerald-700 group-has-[:checked]:border-emerald-700">
                            <svg class="w-2.5 h-2.5 text-white opacity-0 group-has-[:checked]:opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                </label>

                {{-- BAD --}}
                <label class="group relative cursor-pointer">
                    <input type="radio" name="mood" value="bad" class="sr-only">

                    <div
                        class="relative min-h-[135px] flex flex-col items-center justify-center text-center
            border border-[#E5EBE4] rounded-xl p-4 transition-all duration-200
            hover:border-emerald-300 hover:bg-[#F8FAF7]
            has-[:checked]:border-emerald-700
            has-[:checked]:bg-[#EDF4EC]
            has-[:checked]:ring-1 has-[:checked]:ring-emerald-700">

                        <span class="text-3xl mb-3 transition-transform duration-200 group-hover:scale-110">😞</span>
                        <span class="text-xs font-semibold text-[#34443A]">Buruk</span>
                        <span class="text-[10px] text-[#929B93] mt-1.5">Sedang menjalani hari yang berat</span>

                        <span
                            class="absolute top-2.5 right-2.5 w-4 h-4 rounded-full border border-[#DCE5DA]
                flex items-center justify-center transition-all duration-200
                group-has-[:checked]:bg-emerald-700 group-has-[:checked]:border-emerald-700">
                            <svg class="w-2.5 h-2.5 text-white opacity-0 group-has-[:checked]:opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                    </div>
                </label>

            </div>


            {{-- VALIDATION --}}
            @error('mood')
                <div class="flex items-center gap-2 mt-4 rounded-lg bg-red-50 border border-red-100 px-3 py-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="text-red-500 shrink-0">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>

                    <p class="text-xs text-red-600">
                        {{ $message }}
                    </p>
                </div>
            @enderror


            {{-- PRIVACY NOTE --}}
            <div class="flex items-start gap-3 bg-[#F6F8F5] border border-[#E9EDE7] rounded-xl p-4 mt-7">

                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#E8EFE6] text-emerald-800 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4"></path>
                        <path d="M12 8h.01"></path>
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#526B57]">
                        Privasi Anda penting
                    </p>

                    <p class="text-[11px] text-[#7D897F] leading-relaxed mt-1">
                        Your responses are personal and confidential.
                        Your individual mood selection will not be shown to your HR team.
                    </p>
                </div>
            </div>


            {{-- ACTIONS --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 mt-8 pt-6 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.employee.dashboard') }}"
                    class="inline-flex items-center justify-center sm:justify-start gap-2
                    text-xs font-medium text-[#89948B]
                    hover:text-emerald-800 transition py-2">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>

                    Kembali ke dasbor
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-3
                    w-full sm:w-auto
                    rounded-xl bg-emerald-800 px-7 py-3.5
                    text-xs font-semibold text-white
                    hover:bg-emerald-900
                    active:scale-[0.98]
                    transition-all duration-200
                    shadow-sm shadow-emerald-900/10">

                    Lanjutkan

                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </button>

            </div>

        </section>

    </form>

@endsection
