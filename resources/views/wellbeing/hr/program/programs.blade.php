@extends('wellbeing.layouts.hr')

@section('title', 'Wellbeing Programs')
@section('page-title', 'Wellbeing Programs')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Employee Wellbeing
        </p>
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Wellbeing Programs
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Create and manage initiatives that support a healthier workplace.
                </p>
            </div>
            <button type="button" onclick="openProgramModal()"
                class="group inline-flex items-center gap-3 px-5 py-3
                bg-[#426B50] hover:bg-[#34563F] text-white
                text-sm font-semibold rounded-xl
                shadow-[0_4px_14px_rgba(66,107,80,0.16)]
                hover:shadow-[0_6px_20px_rgba(66,107,80,0.22)]
                transition-all duration-300 active:scale-[0.98]">
                <span
                    class="w-7 h-7 rounded-lg bg-white/15
                    flex items-center justify-center
                    group-hover:bg-white/25 transition">

                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14" />
                    </svg>

                </span>

                <span>Create New Program</span>
            </button>
        </div>
    </section>
    {{-- INTRO BANNER --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">

            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Workplace initiatives
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Small initiatives. Healthier workplaces.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Organize meaningful wellbeing activities that encourage
                employees to build healthier habits and maintain a better
                work-life balance.
            </p>
        </div>
        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
    </section>
    {{-- PROGRAM OVERVIEW --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Program overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Summary of organization wellbeing initiatives.
            </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- TOTAL PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total programs
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▦</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalPrograms }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    All registered programs
                </p>
            </div>
            {{-- ACTIVE PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active programs
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>
                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $activePrograms }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Currently available programs
                </p>
            </div>
            {{-- UPCOMING PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Upcoming programs
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $upcomingPrograms }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Scheduled initiatives
                </p>
            </div>

            {{-- COMPLETED PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Completed programs
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $completedPrograms }}
                </p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Finished initiatives
                </p>
            </div>
        </div>
    </section>
    {{-- PROGRAM CATEGORIES --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Program categories
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Areas that can be supported through wellbeing initiatives.
            </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- MENTAL WELLBEING --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60] mb-4">
                    <span class="text-xl">♡</span>
                </div>

                <h3 class="text-sm font-semibold text-[#34443A]">
                    Mental Wellbeing
                </h3>

                <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                    Activities that encourage emotional awareness,
                    stress management, and mental wellbeing.
                </p>
            </div>

            {{-- PHYSICAL HEALTH --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967] mb-4">
                    <span class="text-xl">♧</span>
                </div>

                <h3 class="text-sm font-semibold text-[#34443A]">
                    Physical Health
                </h3>

                <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                    Initiatives that promote physical activity,
                    healthy habits, and general fitness.
                </p>
            </div>

            {{-- WORK-LIFE BALANCE --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A] mb-4">
                    <span class="text-xl">⌂</span>
                </div>

                <h3 class="text-sm font-semibold text-[#34443A]">
                    Work-Life Balance
                </h3>

                <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                    Programs that support healthy boundaries
                    between professional and personal life.
                </p>
            </div>

            {{-- EMPLOYEE ENGAGEMENT --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68] mb-4">
                    <span class="text-xl">◎</span>
                </div>

                <h3 class="text-sm font-semibold text-[#34443A]">
                    Employee Engagement
                </h3>

                <p class="text-[11px] text-[#929B93] mt-2 leading-relaxed">
                    Activities that strengthen workplace relationships,
                    collaboration, and social connection.
                </p>
            </div>
        </div>
    </section>
    {{-- PROGRAM LIST --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    All programs
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Manage your organization's wellbeing initiatives.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <select disabled
                    class="rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-3 py-2 text-[11px] text-[#929B93] opacity-60">
                    <option>All categories</option>
                </select>

                <select disabled
                    class="rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-3 py-2 text-[11px] text-[#929B93] opacity-60">
                    <option>All statuses</option>
                </select>
            </div>
        </div>

        @if ($programs->isEmpty())
            <div class="min-h-[230px] flex flex-col items-center justify-center text-center px-4">
                <div class="w-14 h-14 rounded-2xl bg-[#F3F6F2] flex items-center justify-center mb-4">
                    <span class="text-2xl text-[#78947B]">▦</span>
                </div>

                <p class="text-sm font-semibold text-[#526257]">
                    No wellbeing programs yet
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-sm leading-relaxed">
                    Your organization's wellbeing initiatives will appear here
                    after programs have been created.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left">
                    <thead>
                        <tr class="border-b border-[#EDF0EC]">
                            <th class="py-3 text-[10px] uppercase text-[#929B93]">Program</th>
                            <th class="py-3 text-[10px] uppercase text-[#929B93]">Start Date</th>
                            <th class="py-3 text-[10px] uppercase text-[#929B93]">End Date</th>
                            <th class="py-3 text-[10px] uppercase text-[#929B93]">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E9EDE8]">
                        @foreach ($programs as $program)
                            <tr class="hover:bg-[#F8FAF7]">
                                <td class="py-4">
                                    <p class="text-xs font-semibold text-[#526257]">
                                        {{ $program->title }}
                                    </p>
                                    <p class="text-[11px] text-[#929B93] mt-1">
                                        {{ $program->description }}
                                    </p>
                                </td>

                                <td class="py-4 text-xs text-[#7D897F]">
                                    {{ $program->start_date ? \Carbon\Carbon::parse($program->start_date)->format('d M Y') : '—' }}
                                </td>

                                <td class="py-4 text-xs text-[#7D897F]">
                                    {{ $program->end_date ? \Carbon\Carbon::parse($program->end_date)->format('d M Y') : '—' }}
                                </td>

                                <td class="py-4">
                                    <span
                                        class="inline-flex px-3 py-1 rounded-full text-[10px] font-semibold bg-[#E8F2E6] text-[#5E805B]">
                                        {{ ucfirst($program->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- PROGRAM MANAGEMENT GUIDELINE --}}
    <section class="bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>
        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Meaningful and inclusive wellbeing programs
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Wellbeing initiatives should be voluntary, inclusive,
                and designed to support employees without exposing
                their individual self-assessment or personal wellbeing records.
            </p>
        </div>

    </section>
    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Supporting a healthier workplace, together.
        </p>
    </footer>


    {{-- CREATE PROGRAM MODAL --}}
    <div id="programModal"
        class="fixed inset-0 z-[99999] hidden items-center justify-center
    bg-[#17251D]/50 backdrop-blur-md p-4 sm:p-6
    opacity-0 transition-opacity duration-300"
        onclick="if(event.target === this) closeProgramModal()">

        <div id="programModalPanel"
            class="relative w-full max-w-xl bg-white
        rounded-[24px] shadow-2xl overflow-hidden
        opacity-0 translate-y-5 scale-[0.98]
        transition-all duration-300">

            {{-- HEADER --}}
            <div class="relative px-6 sm:px-8 pt-7 pb-6
            bg-[#F1F6EF] border-b border-[#E4EDE1]">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex items-start gap-4">

                        <div
                            class="w-12 h-12 shrink-0 rounded-2xl
                        bg-[#426B50] flex items-center justify-center
                        text-white shadow-sm">

                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M9 12l2 2 4-4" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>

                        </div>

                        <div>
                            <p
                                class="text-[10px] font-semibold
                            uppercase tracking-[0.16em]
                            text-[#78947B] mb-2">
                                Employee Wellbeing
                            </p>

                            <h2 class="text-xl font-semibold
                            tracking-tight text-[#263B32]">
                                Create New Program
                            </h2>

                            <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                                Create an initiative to support a healthier
                                and happier workplace.
                            </p>
                        </div>

                    </div>

                    {{-- CLOSE BUTTON --}}
                    <button type="button" onclick="closeProgramModal()"
                        class="w-9 h-9 shrink-0 rounded-xl
                    flex items-center justify-center
                    text-[#7D897F] hover:text-[#263B32]
                    hover:bg-white transition-colors">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>

                    </button>

                </div>

            </div>

            {{-- FORM --}}
            <form action="#" method="POST" class="px-6 sm:px-8 py-7">

                @csrf

                <div class="space-y-5">

                    {{-- PROGRAM NAME --}}
                    <div>
                        <label for="programTitle"
                            class="block text-xs font-semibold
                        text-[#526257] mb-2">
                            Program Name
                            <span class="text-red-400">*</span>
                        </label>

                        <input type="text" id="programTitle" name="title" required
                            placeholder="e.g. Mental Health Awareness"
                            class="w-full px-4 py-3 rounded-xl
                        border border-[#E3EAE1]
                        bg-[#FAFBF9] text-sm text-[#34443A]
                        placeholder:text-[#A5ADA5]
                        focus:bg-white focus:border-[#78947B]
                        focus:ring-4 focus:ring-[#78947B]/10
                        outline-none transition-all">
                    </div>

                    {{-- DESCRIPTION --}}
                    <div>
                        <label for="programDescription"
                            class="block text-xs font-semibold
                        text-[#526257] mb-2">
                            Description
                            <span class="text-red-400">*</span>
                        </label>

                        <textarea id="programDescription" name="description" required rows="3"
                            placeholder="Describe the purpose and activities of this program..."
                            class="w-full px-4 py-3 rounded-xl
                        border border-[#E3EAE1]
                        bg-[#FAFBF9] text-sm text-[#34443A]
                        placeholder:text-[#A5ADA5]
                        focus:bg-white focus:border-[#78947B]
                        focus:ring-4 focus:ring-[#78947B]/10
                        outline-none transition-all resize-none"></textarea>
                    </div>

                    {{-- DATE --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="programStartDate"
                                class="block text-xs font-semibold
                            text-[#526257] mb-2">
                                Start Date
                                <span class="text-red-400">*</span>
                            </label>

                            <input type="date" id="programStartDate" name="start_date" required
                                class="w-full px-4 py-3 rounded-xl
                            border border-[#E3EAE1]
                            bg-[#FAFBF9] text-sm text-[#526257]
                            focus:bg-white focus:border-[#78947B]
                            focus:ring-4 focus:ring-[#78947B]/10
                            outline-none transition-all">
                        </div>

                        <div>
                            <label for="programEndDate"
                                class="block text-xs font-semibold
                            text-[#526257] mb-2">
                                End Date
                                <span class="text-red-400">*</span>
                            </label>

                            <input type="date" id="programEndDate" name="end_date" required
                                class="w-full px-4 py-3 rounded-xl
                            border border-[#E3EAE1]
                            bg-[#FAFBF9] text-sm text-[#526257]
                            focus:bg-white focus:border-[#78947B]
                            focus:ring-4 focus:ring-[#78947B]/10
                            outline-none transition-all">
                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div
                    class="flex flex-col-reverse sm:flex-row
                sm:items-center sm:justify-between gap-3
                mt-8 pt-5 border-t border-[#EDF0EC]">

                    <p class="text-[10px] text-[#929B93]">
                        <span class="text-red-400">*</span>
                        Required fields
                    </p>

                    <div class="flex items-center gap-3">

                        <button type="button" onclick="closeProgramModal()"
                            class="px-5 py-3 rounded-xl
                        text-xs font-semibold text-[#718078]
                        border border-[#E3EAE1]
                        hover:bg-[#F7F9F6]
                        transition-all">
                            Cancel
                        </button>

                        <button type="submit"
                            class="inline-flex items-center justify-center
                        gap-2 px-5 py-3 rounded-xl
                        bg-[#426B50] hover:bg-[#34563F]
                        text-white text-xs font-semibold
                        shadow-sm hover:shadow-md
                        transition-all active:scale-[0.98]">

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>

                            Create Program
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <script>
        function openProgramModal() {
            const modal = document.getElementById('programModal');
            const panel = document.getElementById('programModalPanel');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');

                panel.classList.remove(
                    'opacity-0',
                    'translate-y-5',
                    'scale-[0.98]'
                );
            });
        }
        
        function closeProgramModal() {
            const modal = document.getElementById('programModal');
            const panel = document.getElementById('programModalPanel');

            modal.classList.add('opacity-0');

            panel.classList.add(
                'opacity-0',
                'translate-y-5',
                'scale-[0.98]'
            );

            document.body.style.overflow = '';

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Close with Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeProgramModal();
            }
        });
    </script>
@endsection
