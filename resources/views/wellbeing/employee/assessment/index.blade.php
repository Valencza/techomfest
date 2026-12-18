
@extends('wellbeing.layouts.employee')

@section('title', 'Self Assessment')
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
            Mari pahami kondisi diri Anda.
        </h1>

        <p class="text-sm text-[#89948B] mt-3 leading-relaxed max-w-2xl">
            Reflect on your stress, energy, and sleep. Answer based on how
            you have been feeling recently.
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
                    Langkah 2 dari 4 · Penilaian
                </p>
            </div>

            <div class="flex flex-col items-end">
                <span class="text-lg font-semibold text-emerald-800">
                    50%
                </span>

                <span class="text-[10px] text-[#929B93]">
                    Selesai
                </span>
            </div>
        </div>

        <div class="w-full h-2 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-1/2 h-full bg-emerald-800 rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 gap-2 mt-5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-xs text-emerald-800">
                    Suasana Hati Harian
                </p>
            </div>

            <div class="min-w-0">
                <p class="text-[10px] sm:text-xs font-semibold text-emerald-800">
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


    {{-- ASSESSMENT FORM --}}
    <form action="{{ route('wellbeing.employee.assessment.store') }}" method="POST">
        @csrf

        <section class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-8 shadow-sm">

            {{-- FORM HEADER --}}
            <div class="mb-8">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#EAF1E9] text-emerald-800 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v3"></path>
                        <path d="M12 18v3"></path>
                        <path d="M3 12h3"></path>
                        <path d="M18 12h3"></path>
                        <circle cx="12" cy="12" r="6"></circle>
                        <path d="M9.5 12h5"></path>
                    </svg>
                </div>

                <h2 class="text-lg sm:text-xl font-semibold text-[#263B32]">
                    Penilaian Kesejahteraan Anda
                </h2>

                <p class="text-xs sm:text-sm text-[#929B93] mt-2 leading-relaxed">
                    Rate each area based on your recent experience.
                    Select one answer for every section.
                </p>
            </div>


            {{-- STRESS LEVEL --}}
            <div class="pb-8 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-rose-800">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M10 3h4"></path>
                            <path d="M12 3v4"></path>
                            <circle cx="12" cy="14" r="7"></circle>
                            <path d="M12 11v3l2 2"></path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Tingkat Stres
                        </h2>

                        <p class="text-xs text-[#929B93] mt-1.5 leading-relaxed">
                            Seberapa tinggi tingkat stres yang Anda rasakan akhir-akhir ini?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
        ] as $value => $label)
                        <label class="cursor-pointer group">
                            <input type="radio" name="stress_level" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[76px] sm:min-h-[88px]
                                flex flex-col items-center justify-center gap-1.5
                                rounded-xl border border-[#E5EBE4]
                                bg-white text-center px-1.5 sm:px-3
                                transition-all duration-200
                                hover:border-emerald-300 hover:bg-[#F8FAF7]
                                peer-checked:border-emerald-700
                                peer-checked:bg-[#EDF4EC]
                                peer-checked:ring-1 peer-checked:ring-emerald-700
                                peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500">

                                <span class="text-base sm:text-lg font-semibold text-[#34443A]">
                                    {{ $value }}
                                </span>

                                <span
                                    class="text-[8px] sm:text-[10px] leading-tight text-[#929B93]
                                    peer-checked:text-emerald-800">
                                    {{ $label }}
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] sm:text-[11px] text-[#929B93]">
                    <span>Stres sangat rendah</span>
                    <span>Stres sangat tinggi</span>
                </div>

                @error('stress_level')
                    <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                @enderror

            </div>


            {{-- ENERGY LEVEL --}}
            <div class="py-8 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div
                        class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-emerald-800">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m13 2-3 8h7l-6 12 1-9H5l8-11Z"></path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Tingkat Energi
                        </h2>

                        <p class="text-xs text-[#929B93] mt-1.5 leading-relaxed">
                            Bagaimana Anda menggambarkan tingkat energi hari ini?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
        ] as $value => $label)
                        <label class="cursor-pointer group">
                            <input type="radio" name="energy_level" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[76px] sm:min-h-[88px]
                                flex flex-col items-center justify-center gap-1.5
                                rounded-xl border border-[#E5EBE4]
                                bg-white text-center px-1.5 sm:px-3
                                transition-all duration-200
                                hover:border-emerald-300 hover:bg-[#F8FAF7]
                                peer-checked:border-emerald-700
                                peer-checked:bg-[#EDF4EC]
                                peer-checked:ring-1 peer-checked:ring-emerald-700
                                peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500">

                                <span class="text-base sm:text-lg font-semibold text-[#34443A]">
                                    {{ $value }}
                                </span>

                                <span class="text-[8px] sm:text-[10px] leading-tight text-[#929B93]">
                                    {{ $label }}
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] sm:text-[11px] text-[#929B93]">
                    <span>Energi sangat rendah</span>
                    <span>Energi sangat tinggi</span>
                </div>

                @error('energy_level')
                    <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                @enderror

            </div>


            {{-- SLEEP QUALITY --}}
            <div class="py-8 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div
                        class="w-11 h-11 shrink-0 rounded-xl bg-[#F0EEF5] flex items-center justify-center text-violet-800">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"></path>
                            <path d="M16 3v4"></path>
                            <path d="M14 5h4"></path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Kualitas Tidur
                        </h2>

                        <p class="text-xs text-[#929B93] mt-1.5 leading-relaxed">
                            Seberapa nyenyak tidur Anda tadi malam?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Poor',
            2 => 'Poor',
            3 => 'Fair',
            4 => 'Good',
            5 => 'Excellent',
        ] as $value => $label)
                        <label class="cursor-pointer group">
                            <input type="radio" name="sleep_quality" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[76px] sm:min-h-[88px]
                                flex flex-col items-center justify-center gap-1.5
                                rounded-xl border border-[#E5EBE4]
                                bg-white text-center px-1.5 sm:px-3
                                transition-all duration-200
                                hover:border-emerald-300 hover:bg-[#F8FAF7]
                                peer-checked:border-emerald-700
                                peer-checked:bg-[#EDF4EC]
                                peer-checked:ring-1 peer-checked:ring-emerald-700
                                peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500">

                                <span class="text-base sm:text-lg font-semibold text-[#34443A]">
                                    {{ $value }}
                                </span>

                                <span class="text-[8px] sm:text-[10px] leading-tight text-[#929B93]">
                                    {{ $label }}
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] sm:text-[11px] text-[#929B93]">
                    <span>Kualitas tidur sangat buruk</span>
                    <span>Kualitas tidur sangat baik</span>
                </div>

                @error('sleep_quality')
                    <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                @enderror

            </div>


            {{-- PERSONAL NOTE --}}
            <div class="pt-8">

                <div class="flex items-start gap-3 mb-4">
                    <div
                        class="w-11 h-11 shrink-0 rounded-xl bg-[#F5F1E9] flex items-center justify-center text-[#8A7653]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Catatan Pribadi
                            <span class="text-[10px] font-normal text-[#A0A9A1]">
                                (Opsional)
                            </span>
                        </h2>

                        <p class="text-xs text-[#929B93] mt-1.5 leading-relaxed">
                            Apakah ada hal lain yang ingin Anda sampaikan?
                        </p>
                    </div>
                </div>

                <textarea name="personal_note" rows="4" maxlength="1000"
                    placeholder="Write down anything that might be affecting how you feel today..."
                    class="w-full resize-none rounded-xl border border-[#E5EAE4]
                    bg-[#FCFDFC] px-4 py-3.5 text-sm text-[#34443A]
                    placeholder:text-[#AAB2AA]
                    focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/10
                    outline-none transition">{{ old('personal_note') }}</textarea>

                <div class="flex items-center justify-between mt-2">
                    <p class="text-[10px] text-[#929B93]">
                        Anda boleh mengisi bagian ini jika berkenan.
                    </p>

                    <p class="text-[10px] text-[#929B93]">
                        Maksimal 1.000 karakter
                    </p>
                </div>

                @error('personal_note')
                    <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                @enderror

            </div>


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
                        Your assessment is private and intended to support
                        your personal wellbeing reflection. Individual responses
                        are not visible to your HR team.
                    </p>
                </div>
            </div>


            {{-- ACTIONS --}}
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 mt-8 pt-6 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.employee.checkin') }}"
                    class="inline-flex items-center justify-center sm:justify-start gap-2
                    text-xs font-medium text-[#89948B]
                    hover:text-emerald-800 transition py-2">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>

                    Kembali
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

