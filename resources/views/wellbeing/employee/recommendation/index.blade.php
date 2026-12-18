@extends('wellbeing.layouts.employee')

@section('title', 'Recommendations')
@section('page-title', 'Recommendations')

@section('content')

    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#78947B]">
                Kesejahteraan pribadi Anda
            </p>
        </div>

        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#263B32]">
            Perhatian kecil dapat membawa perubahan besar.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            Jelajahi kegiatan sederhana yang dapat mendukung kesejahteraan harian Anda.
        </p>
    </section>


    {{-- DAILY INSIGHT --}}
    <section class="relative overflow-hidden rounded-2xl p-6 sm:p-8 mb-8"
        style="background:linear-gradient(120deg,#E8EFE7 0%,#F2F6F0 65%,#F8FAF7 100%);">

        <div class="relative z-10 max-w-xl">
            <div class="inline-flex items-center gap-2 bg-white/80 border border-white rounded-full px-3 py-1.5">
                <svg class="w-3.5 h-3.5 text-[#78947B]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z" />
                </svg>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
                    Wawasan harian Anda
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32] mt-4">
                Langkah kecil tetap berarti.
            </h2>

            <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-xl">
                Taking a moment to pause and recharge can be a meaningful
                part of your everyday wellbeing routine.
            </p>
        </div>

        {{-- DECORATIVE VISUAL --}}
        <div class="hidden sm:flex absolute right-8 top-1/2 -translate-y-1/2 items-center justify-center">
            <div class="relative w-32 h-32 lg:w-40 lg:h-40 flex items-center justify-center">
                <div class="absolute inset-0 rounded-full border border-[#78947B]/20"></div>
                <div class="absolute inset-4 rounded-full border border-[#78947B]/30"></div>
                <div class="absolute inset-8 rounded-full" style="background-color:#D5E3D3;"></div>

                <div class="relative w-16 h-16 rounded-2xl flex items-center justify-center"
                    style="background-color:#315B40;">
                    <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11Z" />
                    </svg>
                </div>
            </div>
        </div>
    </section>


    {{-- RECOMMENDATION HEADER --}}
    <section class="mb-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-[#263B32]">
                    Kegiatan yang Direkomendasikan
                </h2>

                <p class="text-xs text-[#929B93] mt-1.5">
                    Kegiatan sederhana yang dapat Anda coba sepanjang hari.
                </p>
            </div>

            @if ($recommendations->isNotEmpty())
                <span
                    class="inline-flex items-center gap-2 self-start text-[10px] font-semibold text-[#587A60] px-3 py-1.5 rounded-full"
                    style="background-color:#EDF3EC;">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                    {{ $recommendations->count() }} activities
                </span>
            @endif
        </div>
    </section>


    {{-- RECOMMENDATION CARDS --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">

        @forelse ($recommendations as $item)

            @php
                $recommendation = $item->recommendation;
                $duration = $recommendation->duration_minutes;
            @endphp

            <article
                class="bg-white border border-[#E9EDE8] rounded-2xl p-5 sm:p-6 transition duration-200 hover:border-[#C9D8CA]">

                {{-- CARD HEADER --}}
                <div class="flex items-start justify-between gap-4">

                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center"
                            style="background-color:#EDF3EC;color:#587A60;">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#78947B]">
                                {{ $recommendation->category->name ?? 'Suggested activity' }}
                            </p>

                            <h3 class="text-sm font-semibold text-[#263B32] mt-1 leading-relaxed">
                                {{ $recommendation->title }}
                            </h3>
                        </div>
                    </div>

                    <span
                        class="inline-flex items-center gap-1.5 shrink-0 text-[10px] font-medium text-[#718078] px-3 py-1.5 rounded-full border border-[#E9EDE8]"
                        style="background-color:#F8FAF7;">
                        <svg class="w-3.5 h-3.5 text-[#78947B]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>

                        {{ $duration ? $duration . ' min' : 'Flexible' }}
                    </span>
                </div>


                {{-- DESCRIPTION --}}
                <p class="text-xs text-[#89948B] mt-5 leading-relaxed">
                    {{ $recommendation->description }}
                </p>

                {{-- AI PERSONALIZED EXPLANATION --}}
                @if (!empty($item->explanation))
                    <div class="mt-4 rounded-xl bg-[#F1F5F0] border border-[#E5EDE4] p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm text-[#587A60]">✧</span>

                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
                                Mengapa aktivitas ini direkomendasikan?
                            </p>
                        </div>

                        <p class="text-xs text-[#526257] leading-relaxed">
                            {{ $item->explanation }}
                        </p>
                    </div>
                @endif

                {{-- INSTRUCTIONS --}}
                @if (!empty($recommendation->instructions))
                    <div class="mt-5 rounded-xl p-4" style="background-color:#F8FAF7;">

                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18h6" />
                                <path d="M10 22h4" />
                                <path d="M8 14a7 7 0 1 1 8 0c-1.2 1-2 2-2 4h-4c0-2-.8-3-2-4Z" />
                            </svg>

                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
                                Cara melakukannya
                            </p>
                        </div>

                        <ul class="space-y-3">
                            @foreach ($recommendation->instructions as $instruction)
                                <li class="flex items-start gap-2.5 text-[11px] text-[#718078] leading-relaxed">
                                    <span
                                        class="w-5 h-5 shrink-0 rounded-full flex items-center justify-center text-[9px] font-semibold text-[#587A60]"
                                        style="background-color:#E8EFE7;">
                                        {{ $loop->iteration }}
                                    </span>

                                    <span class="pt-0.5">
                                        {{ is_array($instruction) ? $instruction['step'] ?? json_encode($instruction) : $instruction }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- SAFETY NOTES --}}
                @if ($recommendation->safety_notes)
                    <div class="flex items-start gap-2.5 mt-4 rounded-xl p-3" style="background-color:#FBF7F2;">

                        <svg class="w-4 h-4 shrink-0 text-[#A47E68] mt-0.5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3 22 20H2L12 3Z" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                        </svg>

                        <p class="text-[10px] text-[#A47E68] leading-relaxed">
                            <span class="font-semibold">Note:</span>
                            {{ $recommendation->safety_notes }}
                        </p>
                    </div>
                @endif


                {{-- INDIVIDUAL FEEDBACK --}}
                <div class="mt-6 pt-5 border-t border-[#E9EDE8]">

                    <div class="flex items-start gap-3 mb-5">
                        <div class="w-9 h-9 shrink-0 rounded-xl flex items-center justify-center"
                            style="background-color:#F3F6F2;color:#78947B;">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l2.5-3A8.5 8.5 0 1 1 21 11.5Z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-[#263B32]">
                                Apakah kegiatan ini bermanfaat?
                            </h3>

                            <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                                Choose your feedback below. You can also leave an optional comment.
                            </p>
                        </div>
                    </div>

                    @php
                        $feedback = $item->feedback->first();
                    @endphp

                    {{-- PREVIOUS FEEDBACK --}}
                    @if ($feedback)
                        <div class="flex items-center gap-2 mb-4 px-3 py-2.5 rounded-xl border border-[#DCE8DA]"
                            style="background-color:#F3F7F1;">

                            <svg class="w-4 h-4 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6" />
                            </svg>

                            <div>
                                <p class="text-[10px] font-semibold text-[#587A60]">
                                    Umpan balik berhasil dikirim
                                </p>

                                <p class="text-[11px] text-[#718078] mt-0.5">
                                    {{ ucfirst(str_replace('_', ' ', $feedback->rating)) }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('wellbeing.employee.feedback.store', $item->id) }}" method="POST">
                        @csrf

                        {{-- RATING OPTIONS --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">

                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="helpful" required class="peer sr-only">

                                <div
                                    class="flex flex-col items-center justify-center gap-2 rounded-xl border border-[#E5EAE4] p-3 text-center transition
                    peer-checked:border-[#78947B] peer-checked:bg-[#EDF3EC] peer-checked:text-[#587A60]
                    hover:bg-[#F7F9F6]">

                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 10v10H4V10h3Z" />
                                        <path d="M7 10 12 3l2 1-1 5h6l1 2-3 9H7" />
                                    </svg>

                                    <span class="text-[11px] font-semibold">
                                        Bermanfaat
                                    </span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="partial" required class="peer sr-only">

                                <div
                                    class="flex flex-col items-center justify-center gap-2 rounded-xl border border-[#E5EAE4] p-3 text-center transition
                    peer-checked:border-[#78947B] peer-checked:bg-[#EDF3EC] peer-checked:text-[#587A60]
                    hover:bg-[#F7F9F6]">

                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                        <path d="M9 9h.01M15 9h.01" />
                                    </svg>

                                    <span class="text-[11px] font-semibold">
                                        Cukup Bermanfaat
                                    </span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="not_helpful" required class="peer sr-only">

                                <div
                                    class="flex flex-col items-center justify-center gap-2 rounded-xl border border-[#E5EAE4] p-3 text-center transition
                    peer-checked:border-[#78947B] peer-checked:bg-[#EDF3EC] peer-checked:text-[#587A60]
                    hover:bg-[#F7F9F6]">

                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 14V4H4v10h3Z" />
                                        <path d="M7 14 12 21l2-1-1-5h6l1-2-3-9H7" />
                                    </svg>

                                    <span class="text-[11px] font-semibold">
                                        Tidak Bermanfaat
                                    </span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="not_tried" required class="peer sr-only">

                                <div
                                    class="flex flex-col items-center justify-center gap-2 rounded-xl border border-[#E5EAE4] p-3 text-center transition
                    peer-checked:border-[#78947B] peer-checked:bg-[#EDF3EC] peer-checked:text-[#587A60]
                    hover:bg-[#F7F9F6]">

                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5" />
                                        <path d="M12 16h.01" />
                                    </svg>

                                    <span class="text-[11px] font-semibold">
                                        Belum Dicoba
                                    </span>
                                </div>
                            </label>

                        </div>

                        {{-- OPTIONAL COMMENT --}}
                        <div class="mt-4">
                            <label for="feedback-comment-{{ $item->id }}"
                                class="block text-[11px] font-medium text-[#526257] mb-2">
                                Komentar tambahan
                                <span class="text-[#A0A9A1] font-normal">(optional)</span>
                            </label>

                            <textarea id="feedback-comment-{{ $item->id }}" name="comment" rows="2" maxlength="1000"
                                placeholder="Anything you'd like to share?"
                                class="w-full rounded-xl border border-[#E5EAE4] px-3 py-3 text-xs text-[#263B32] placeholder-[#929B93] transition focus:outline-none focus:border-[#78947B] resize-y"
                                style="background-color:#FCFDFC;">{{ $feedback->comment ?? '' }}</textarea>
                        </div>

                        {{-- SUBMIT --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-4">

                            <p class="text-[10px] text-[#A0A9A1]">
                                Your feedback helps improve future recommendations.
                            </p>

                            <button type="submit"
                                class="inline-flex items-center bg-emerald-800 justify-center gap-2 rounded-xl px-5 py-3 text-xs font-semibold text-white transition hover:opacity-90"
                               >

                                Kirim Umpan Balik

                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m13 6 6 6-6 6" />
                                </svg>
                            </button>

                        </div>

                    </form>
                </div>
            </article>

        @empty

            {{-- EMPTY STATE --}}
            <div class="xl:col-span-2 bg-white border border-[#E9EDE8] rounded-2xl p-8 sm:p-12 text-center">

                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5"
                    style="background-color:#F3F6F2;color:#78947B;">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z" />
                    </svg>
                </div>

                <p class="text-sm font-semibold text-[#526257]">
                    Belum ada rekomendasi
                </p>

                <p class="text-xs text-[#9AA39B] mt-2 leading-relaxed max-w-sm mx-auto">
                    We could not find a suitable activity for this check-in.
                    Please try again later.
                </p>
            </div>

        @endforelse

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8]">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>
    </footer>

@endsection
