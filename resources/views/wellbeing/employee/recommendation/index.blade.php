@extends('wellbeing.layouts.employee')

@section('title', 'Recommendations')
@section('page-title', 'Recommendations')

@section('content')

    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Your personal wellbeing
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            A little care goes a long way.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            Explore small activities that may support your daily wellbeing.
        </p>
    </section>


    {{-- DAILY INSIGHT --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">
        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
            Your daily insight
        </span>

        <h2 class="text-xl font-semibold text-[#263B32] mt-3">
            Small steps matter.
        </h2>

        <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-xl">
            Taking a moment to pause and recharge can be a meaningful
            part of your everyday wellbeing routine.
        </p>
    </section>


    {{-- RECOMMENDATION HEADER --}}
    <section class="mb-5">
        <h2 class="text-base font-semibold text-[#263B32]">
            Recommended activities
        </h2>

        <p class="text-xs text-[#929B93] mt-1">
            Simple activities you can try throughout your day.
        </p>
    </section>


    {{-- RECOMMENDATION CARDS --}}

    {{-- RECOMMENDATION CARDS --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

        @forelse ($recommendations as $item)

            @php
                $recommendation = $item->recommendation;
                $duration = $recommendation->duration_minutes;
            @endphp

            <article class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-xl bg-[#EDF3EC] flex items-center justify-center">
                        <span class="text-xl text-[#587A60]">✧</span>
                    </div>

                    <span class="text-[10px] font-medium text-[#78947B] bg-[#F1F5F0] px-3 py-1.5 rounded-full">
                        {{ $duration ? $duration . ' minutes' : 'Flexible duration' }}
                    </span>
                </div>

                <h3 class="text-sm font-semibold text-[#263B32] mt-5">
                    {{ $recommendation->title }}
                </h3>

                <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                    {{ $recommendation->description }}
                </p>

                @if (!empty($recommendation->instructions))
                    <div class="mt-4">
                        <p class="text-[10px] font-semibold text-[#587A60] mb-2">
                            How to do it
                        </p>

                        <ul class="space-y-1.5">
                            @foreach ($recommendation->instructions as $instruction)
                                <li class="text-[11px] text-[#89948B] leading-relaxed">
                                    •
                                    {{ is_array($instruction) ? $instruction['step'] ?? json_encode($instruction) : $instruction }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($recommendation->safety_notes)
                    <p class="text-[10px] text-[#A47E68] mt-3 leading-relaxed">
                        Note: {{ $recommendation->safety_notes }}
                    </p>
                @endif

                <div class="mt-5 pt-4 border-t border-[#EDF0EC]">
                    <p class="text-[10px] text-[#78947B] font-medium">
                        {{ $recommendation->category->name ?? 'Suggested activity' }}
                    </p>
                </div>


                {{-- Individual Feedback --}}
                <div class="mt-5 pt-4 border-t border-[#E9EDE8]">

                    <h3 class="text-xs font-semibold text-[#263B32]">
                        How helpful was this activity?
                    </h3>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Your feedback helps us improve future recommendations.
                    </p>

                    @php
                        $feedback = $item->feedback->first();
                    @endphp

                    @if ($feedback)
                        <p class="text-[11px] text-[#587A60] mt-2">
                            Your feedback:
                            {{ ucfirst(str_replace('_', ' ', $feedback->rating)) }}
                        </p>
                    @endif

                    <form action="{{ route('wellbeing.employee.feedback.store', $item->id) }}" method="POST"
                        class="mt-4">
                        @csrf

                        <div class="flex flex-wrap gap-2">
                            <button type="submit" name="rating" value="helpful"
                                class="rounded-xl border border-[#C9D8CA] bg-[#EDF3EC] px-3 py-2 text-xs font-medium text-[#587A60] hover:bg-[#E3EDE2] transition">
                                Helpful
                            </button>

                            <button type="submit" name="rating" value="partial"
                                class="rounded-xl border border-[#E5EAE4] px-3 py-2 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                                Somewhat helpful
                            </button>

                            <button type="submit" name="rating" value="not_helpful"
                                class="rounded-xl border border-[#E5EAE4] px-3 py-2 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                                Not helpful
                            </button>

                            <button type="submit" name="rating" value="not_tried"
                                class="rounded-xl border border-[#E5EAE4] px-3 py-2 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                                Not tried yet
                            </button>
                        </div>

                        <textarea name="comment" rows="2" maxlength="1000" placeholder="Optional: Share your thoughts..."
                            class="w-full mt-3 rounded-xl border border-[#E5EAE4] px-3 py-2 text-xs text-[#263B32] placeholder-[#929B93] focus:outline-none focus:border-[#78947B]">{{ $feedback->comment ?? '' }}</textarea>

                    </form>
                </div>


            </article>

        @empty

            <div class="md:col-span-2 bg-white border border-[#E9EDE8] rounded-2xl p-8 text-center">
                <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mx-auto mb-4">
                    <span class="text-xl text-[#78947B]">✧</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    No recommendations available yet
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 leading-relaxed">
                    We could not find a suitable activity for this check-in.
                    Please try again later.
                </p>
            </div>

        @endforelse

    </section>



    {{-- FEEDBACK --}}

    {{-- <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">

        <h2 class="text-sm font-semibold text-[#263B32]">
            How helpful are these suggestions?
        </h2>

        <p class="text-[11px] text-[#929B93] mt-1">
            Your feedback helps us improve future recommendations.
        </p>

        @if (session('success'))
            <p class="text-xs text-[#587A60] mt-3">
                {{ session('success') }}
            </p>
        @endif

        @if ($recommendations->isNotEmpty())
            <form action="{{ route('wellbeing.employee.feedback.store', $recommendations->first()->id) }}" method="POST"
                class="flex flex-wrap gap-3 mt-5">
                @csrf

                <button type="submit" name="rating" value="not_helpful"
                    class="rounded-xl border border-[#E5EAE4] px-4 py-2.5 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                    Not helpful
                </button>

                <button type="submit" name="rating" value="partial"
                    class="rounded-xl border border-[#E5EAE4] px-4 py-2.5 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                    Somewhat helpful
                </button>

                <button type="submit" name="rating" value="helpful"
                    class="rounded-xl border border-[#C9D8CA] bg-[#EDF3EC] px-4 py-2.5 text-xs font-semibold text-[#587A60] hover:bg-[#E3EDE2] transition">
                    Helpful
                </button>

                <button type="submit" name="rating" value="not_tried"
                    class="rounded-xl border border-[#E5EAE4] px-4 py-2.5 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                    Not tried yet
                </button>
            </form>
        @endif

    </section> --}}



    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8]">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>
    </footer>

@endsection
