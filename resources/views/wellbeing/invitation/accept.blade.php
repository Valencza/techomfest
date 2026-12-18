@extends('wellbeing.layouts.employee')

@section('title', 'Terima Undangan')
@section('page-title', 'Terima Undangan')

@section('content')

    <div class="mx-auto max-w-2xl px-4 py-8 sm:py-12">

        <div class="overflow-hidden rounded-2xl border border-[#E7ECE5] bg-white shadow-sm">

            {{-- HEADER --}}
            <div class="border-b border-[#EDF0EC] px-6 py-6 sm:px-8">
                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7]">
                        <svg class="h-6 w-6 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 8v6M23 11h-6" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#89948B]">
                            Organization Invitation
                        </p>

                        <h1 class="mt-1 text-lg font-semibold text-[#35443B]">
                            You're invited to join
                        </h1>

                        <p class="mt-1 text-xs text-[#929D93]">
                            Review your invitation details before accepting.
                        </p>
                    </div>
                </div>
            </div>

            {{-- INVITATION DETAILS --}}
            <div class="space-y-5 px-6 py-7 sm:px-8">

                <div class="rounded-xl border border-[#E5EDE2] bg-[#F8FAF7] p-5">

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7]">
                            <svg class="h-5 w-5 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18" />
                                <path d="M5 21V7l7-4 7 4v14" />
                                <path d="M9 10h1M14 10h1M9 14h1M14 14h1" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#89948B]">
                                Organization
                            </p>
                            <p class="mt-1 text-base font-semibold text-[#35483B]">
                                {{ $invitation->organization->name }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 border-t border-[#E5EDE2] pt-5 sm:grid-cols-2">

                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#89948B]">
                                Invited as
                            </p>

                            <div
                                class="mt-2 inline-flex items-center rounded-lg bg-[#E8EFE7] px-3 py-1.5 text-xs font-semibold text-[#587A60]">
                                {{ ucfirst($invitation->role) }}
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#89948B]">
                                Invitation Email
                            </p>

                            <p class="mt-2 break-all text-sm font-medium text-[#35483B]">
                                {{ $invitation->email }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- NOTICE --}}
                <div class="flex items-start gap-3 rounded-xl border border-[#EDF0EC] bg-white p-4">

                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#78947B]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4M12 8h.01" />
                    </svg>

                    <p class="text-xs leading-5 text-[#89948B]">
                        Pastikan kamu login menggunakan akun
                        <span class="font-semibold text-[#526257]">{{ $invitation->email }}</span>
                        agar undangan dapat diterima dengan benar.
                    </p>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="border-t border-[#EDF0EC] bg-[#FCFCFB] px-6 py-5 sm:px-8">

                <form method="POST" action="{{ route('wellbeing.invitation.accept.submit', $token) }}">
                    @csrf

                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#426B53] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#345640] focus:outline-none focus:ring-4 focus:ring-[#426B53]/15">

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                        Terima Undangan
                    </button>
                </form>

                <p class="mt-3 text-center text-[10px] text-[#929D93]">
                    Dengan menerima undangan, kamu akan bergabung ke organisasi ini.
                </p>

            </div>

        </div>

    </div>

@endsection
