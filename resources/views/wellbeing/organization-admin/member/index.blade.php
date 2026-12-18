@extends('wellbeing.layouts.organization-admin')

@section('title', 'Members')
@section('page-title', 'Members')

@section('content')

    <div class="space-y-8">

        {{-- BREADCRUMB --}}
        <nav class="flex items-center gap-2 text-xs">
            <span class="text-[#89948B]">Pengelolaan Organisasi</span>
            <svg class="w-3.5 h-3.5 text-[#B5BDB5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
            <span class="font-semibold text-[#35483B]">Anggota</span>
        </nav>

        {{-- PAGE HEADER --}}
        <section class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B]">
                    Pengelolaan Organisasi
                </p>

                <h1 class="mt-2 text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Anggota
                </h1>

                <p class="mt-2 text-sm text-[#89948B]">
                    Kelola anggota organisasi, peran, dan penempatan departemen.
                </p>
            </div>

            <button type="button" onclick="openMemberModal()"
                class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-900 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">

                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="10" cy="7" r="4" />
                    <path d="M20 8v6M23 11h-6" />
                </svg>

                Tambah Anggota
            </button>
        </section>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="w-4 h-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">Berhasil</p>
                    <p class="mt-1 text-xs text-emerald-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- WARNING MESSAGE --}}
        @if (session('warning'))
            <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4">
                <p class="text-sm font-semibold text-amber-800">Pemberitahuan</p>
                <p class="mt-1 text-xs text-amber-700">{{ session('warning') }}</p>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-100 bg-red-50 p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-red-800">Silakan periksa hal berikut</p>
                        <ul class="mt-2 space-y-1 text-xs text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">

            {{-- TOTAL --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#89948B]">Total Anggota</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#E8EFE7]">
                        <svg class="w-4 h-4 text-[#587A60]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 8v6M23 11h-6" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-[#263B32]">{{ $totalMembers }}</p>
                <p class="mt-1 text-[11px] text-[#929D93]">Seluruh anggota terdaftar</p>
            </div>

            {{-- ACTIVE --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#89948B]">Anggota Aktif</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50">
                        <svg class="w-4 h-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m8 12 3 3 5-6" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-[#263B32]">{{ $activeMembers }}</p>
                <p class="mt-1 text-[11px] text-[#929D93]">Sedang aktif</p>
            </div>

            {{-- PENDING --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#89948B]">Anggota Menunggu</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50">
                        <svg class="w-4 h-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-[#263B32]">{{ $pendingMembers }}</p>
                <p class="mt-1 text-[11px] text-[#929D93]">Menunggu aktivasi</p>
            </div>

            {{-- DEPARTMENTS --}}
            <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#89948B]">Departemen yang Memiliki Anggota</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50">
                        <svg class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-[#263B32]">{{ $assignedDepartments }}</p>
                <p class="mt-1 text-[11px] text-[#929D93]">Departemen yang memiliki anggota</p>
            </div>

        </div>

        {{-- INVITATION HISTORY --}}
        <section class="overflow-hidden rounded-2xl border border-[#E9EDE8] bg-white shadow-sm">

            <div
                class="flex flex-col gap-3 border-b border-[#EDF0EC] px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">Riwayat Undangan</h2>
                    <p class="mt-1 text-xs text-[#929D93]">Pantau dan kelola undangan yang dikirim kepada anggota baru.</p>
                </div>

                <button type="button" onclick="openMemberModal('invite')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#DDE7DC] bg-[#F7FAF6] px-4 py-2.5 text-xs font-semibold text-[#426B50] hover:bg-[#EDF3EC] transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 2 11 13" />
                        <path d="m22 2-7 20-4-9-9-4Z" />
                    </svg>
                    Undang melalui Surel
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-[#FAFBF9] text-[10px] uppercase tracking-wider text-[#929D93]">
                            <th class="px-6 py-4 font-semibold">Surel</th>
                            <th class="px-6 py-4 font-semibold">Peran</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Kedaluwarsa</th>
                            <th class="px-6 py-4 font-semibold text-right">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($invitations as $invitation)
                            <tr class="border-t border-[#EDF0EC] hover:bg-[#FAFBF9] transition">
                                <td class="px-6 py-4 font-medium text-[#35483B]">
                                    {{ $invitation->email }}
                                </td>

                                <td class="px-6 py-4 text-[#647267]">
                                    {{ ucfirst($invitation->role) }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($invitation->status === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu
                                        </span>
                                    @elseif($invitation->status === 'accepted')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Diterima
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600">
                                            {{ ucfirst($invitation->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-[#89948B]">
                                    {{ $invitation->expires_at->format('d M Y H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        @if ($invitation->status === 'pending')
                                            <form method="POST"
                                                action="{{ route('wellbeing.admin.invitations.resend', $invitation->id) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="text-[11px] font-semibold text-[#426B50] hover:text-emerald-900 transition">
                                                    Kirim Ulang
                                                </button>
                                            </form>

                                            <form method="POST"
                                                action="{{ route('wellbeing.admin.invitations.cancel', $invitation->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Cancel this invitation?')"
                                                    class="text-[11px] font-semibold text-red-500 hover:text-red-700 transition">
                                                    Batal
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[#B0B8B0]">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F0F4EF]">
                                        <svg class="w-5 h-5 text-[#78947B]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M22 2 11 13" />
                                            <path d="m22 2-7 20-4-9-9-4Z" />
                                        </svg>
                                    </div>
                                    <p class="mt-3 text-sm font-semibold text-[#526257]">Belum ada undangan</p>
                                    <p class="mt-1 text-xs text-[#929D93]">Undangan yang dikirim kepada anggota akan ditampilkan di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- MEMBERS DIRECTORY --}}
        <section class="overflow-hidden rounded-2xl border border-[#E9EDE8] bg-white shadow-sm">

            <div class="border-b border-[#EDF0EC] px-5 py-5 sm:px-6">
                <h2 class="text-sm font-semibold text-[#263B32]">Daftar Anggota</h2>
                <p class="mt-1 text-xs text-[#929D93]">Kelola peran, departemen, dan akses anggota.</p>
            </div>

            {{-- FILTER --}}
            <form method="GET"
                class="grid gap-3 border-b border-[#EDF0EC] bg-[#FAFBF9] p-5 sm:grid-cols-2 xl:grid-cols-4 sm:px-6">

                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#929D93]" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>

                    <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau surel"
                        class="w-full rounded-xl border border-[#E3EAE1] bg-white py-2.5 pl-10 pr-3 text-xs text-[#35483B] placeholder:text-[#AAB3AA] focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                </div>

                <select name="department_id"
                    class="w-full rounded-xl border border-[#E3EAE1] bg-white px-3 py-2.5 text-xs text-[#526257] focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                    <option value="">Semua Departemen</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                <select name="role"
                    class="w-full rounded-xl border border-[#E3EAE1] bg-white px-3 py-2.5 text-xs text-[#526257] focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                    <option value="">Semua Peran</option>
                    @foreach (['employee', 'hr', 'admin'] as $role)
                        <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <select name="status"
                        class="min-w-0 flex-1 rounded-xl border border-[#E3EAE1] bg-white px-3 py-2.5 text-xs text-[#526257] focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">
                        <option value="">Semua Status</option>
                        @foreach (['active', 'pending', 'inactive'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="rounded-xl bg-emerald-800 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-900 transition">
                        Saring
                    </button>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-white text-[10px] uppercase tracking-wider text-[#929D93]">
                            <th class="px-5 py-4 font-semibold sm:px-6">Anggota</th>
                            <th class="px-5 py-4 font-semibold">Peran</th>
                            <th class="px-5 py-4 font-semibold">Departemen</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($members as $member)
                            <tr class="border-t border-[#EDF0EC] align-top hover:bg-[#FAFBF9] transition">

                                {{-- MEMBER --}}
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7] text-xs font-bold text-[#587A60]">
                                            {{ strtoupper(substr($member->user->name ?? 'U', 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold text-[#35483B]">
                                                {{ $member->user->name ?? 'User deleted' }}
                                            </p>
                                            <p class="mt-1 text-[11px] text-[#929D93]">
                                                {{ $member->user->email ?? '—' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- ROLE --}}
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-lg bg-[#F0F4EF] px-2.5 py-1 text-[10px] font-semibold text-[#587A60]">
                                        {{ ucfirst($member->role) }}
                                    </span>
                                </td>

                                {{-- DEPARTMENT --}}
                                <td class="px-5 py-4 text-xs text-[#647267]">
                                    {{ $member->department->name ?? '—' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4">
                                    @if ($member->status === 'active')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @elseif($member->status === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTIONS --}}

                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">

                                        {{-- EDIT MEMBER --}}
                                        <button type="button" onclick="openMemberModal('{{ $member->id }}')"
                                            title="Ubah Anggota"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#E3EAE1] bg-white text-[#587A60] transition hover:border-[#C9D8C8] hover:bg-[#F3F7F1]">

                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                            </svg>
                                        </button>

                                        {{-- DELETE MEMBER --}}
                                        <form method="POST"
                                            action="{{ route('wellbeing.admin.members.destroy', $member) }}"
                                            onsubmit="return confirm('Are you sure you want to remove {{ addslashes($member->user->name ?? $member->user->email) }} from this organization?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" title="Hapus Anggota"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#F0DFDF] bg-white text-[#B66B6B] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M8 6V4h8v2" />
                                                    <path d="m19 6-1 14H6L5 6" />
                                                    <path d="M10 11v5M14 11v5" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                                <div id="member-modal-{{ $member->id }}"
                                    class="member-modal fixed inset-0 z-[100] hidden items-center justify-center bg-[#17251C]/40 p-4 backdrop-blur-sm">

                                    <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl"
                                        style="animation: modalEnter .22s ease-out;">

                                        {{-- MODAL HEADER --}}
                                        <div
                                            class="flex items-start justify-between border-b border-[#EDF0EC] px-6 py-6 sm:px-7">

                                            <div class="flex items-start gap-3.5">
                                                <div
                                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7]">
                                                    <svg class="h-5 w-5 text-[#587A60]" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.7"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="8" r="4" />
                                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                                        <path d="M19 8h4M21 6v4" />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <p
                                                        class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#89948B]">
                                                        Anggota Organisasi
                                                    </p>

                                                    <h3 class="mt-1 text-lg font-semibold text-[#35443B]">
                                                        Kelola Anggota
                                                    </h3>

                                                    <p class="mt-1 text-xs text-[#929D93]">
                                                        Perbarui akses anggota dan detail organisasi.
                                                    </p>
                                                </div>
                                            </div>

                                            <button type="button" onclick="closeMemberModal('{{ $member->id }}')"
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E7ECE5] text-[#89948B] transition hover:bg-[#F5F7F4] hover:text-[#35483B]"
                                                aria-label="Close modal">

                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="m18 6-12 12M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        {{-- MEMBER INFO --}}
                                        <div class="border-b border-[#EDF0EC] px-6 py-5 sm:px-7">
                                            <div class="flex items-center gap-3.5">

                                                <div
                                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EFE7] text-sm font-semibold text-[#587A60]">
                                                    {{ strtoupper(substr($member->user->name ?? $member->user->email, 0, 1)) }}
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-semibold text-[#35483B]">
                                                        {{ $member->user->name ?? 'Member' }}
                                                    </p>

                                                    <p class="mt-1 truncate text-xs text-[#929D93]">
                                                        {{ $member->user->email }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- EDIT FORM --}}
                                        <form method="POST"
                                            action="{{ route('wellbeing.admin.members.update', $member) }}">

                                            @csrf
                                            @method('PUT')

                                            <div class="space-y-5 px-6 py-6 sm:px-7">

                                                {{-- ROLE --}}
                                                <div>
                                                    <label class="mb-2 block text-xs font-semibold text-[#526257]">
                                                        Peran Anggota <span class="text-red-400">*</span>
                                                    </label>

                                                    <select name="role" required
                                                        class="w-full rounded-xl border border-[#E3EAE1] bg-white px-4 py-3 text-sm text-[#35483B] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">

                                                        @foreach (['employee', 'hr', 'admin'] as $role)
                                                            <option value="{{ $role }}"
                                                                {{ $member->role === $role ? 'selected' : '' }}>
                                                                {{ ucfirst($role) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- DEPARTMENT --}}
                                                <div>
                                                    <label class="mb-2 block text-xs font-semibold text-[#526257]">
                                                        Departemen
                                                    </label>

                                                    <select name="department_id"
                                                        class="w-full rounded-xl border border-[#E3EAE1] bg-white px-4 py-3 text-sm text-[#35483B] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">

                                                        <option value="">Belum ada departemen yang ditetapkan</option>

                                                        @foreach ($departments as $department)
                                                            <option value="{{ $department->id }}"
                                                                {{ $member->department_id == $department->id ? 'selected' : '' }}>
                                                                {{ $department->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- STATUS --}}
                                                <div>
                                                    <label class="mb-2 block text-xs font-semibold text-[#526257]">
                                                        Status Keanggotaan <span class="text-red-400">*</span>
                                                    </label>

                                                    <select name="status" required
                                                        class="w-full rounded-xl border border-[#E3EAE1] bg-white px-4 py-3 text-sm text-[#35483B] transition focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10">

                                                        @foreach (['active', 'pending', 'inactive'] as $status)
                                                            <option value="{{ $status }}"
                                                                {{ $member->status === $status ? 'selected' : '' }}>
                                                                {{ ucfirst($status) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- NOTE --}}
                                                <div class="rounded-xl border border-[#EDF0EC] bg-[#F8FAF7] px-4 py-3">
                                                    <p class="text-[10px] leading-5 text-[#89948B]">
                                                        Update the member's role, department and account status as
                                                        needed.
                                                    </p>
                                                </div>

                                            </div>

                                            {{-- MODAL FOOTER --}}
                                            <div
                                                class="flex items-center justify-end gap-3 border-t border-[#EDF0EC] px-6 py-5 sm:px-7">

                                                <button type="button" onclick="closeMemberModal('{{ $member->id }}')"
                                                    class="rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#526257] transition hover:bg-[#F5F7F4]">
                                                    Batal
                                                </button>

                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15">

                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="m5 12 4 4L19 6" />
                                                    </svg>

                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F0F4EF]">
                                        <svg class="w-5 h-5 text-[#78947B]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.35-4.35" />
                                        </svg>
                                    </div>

                                    <p class="mt-3 text-sm font-semibold text-[#526257]">
                                        Anggota tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-xs text-[#929D93]">
                                        Coba sesuaikan penyaring atau tambahkan anggota baru.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-[#EDF0EC] px-5 py-4 sm:px-6">
                {{ $members->links() }}
            </div>

        </section>

    </div>

    {{-- ========================================================= --}}
    {{-- ADD MEMBER MODAL --}}
    {{-- ========================================================= --}}

    <div id="memberModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#17251C]/50 p-4 backdrop-blur-sm"
        onclick="if(event.target === this) closeMemberModal()">

        <div id="memberModalPanel" class="relative w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-2xl"
            style="animation: memberModalEnter .22s ease-out;">

            {{-- MODAL HEADER --}}
            <div class="relative overflow-hidden bg-[#263B32] px-6 py-6 sm:px-8">
                <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full border border-white/10"></div>
                <div class="absolute -right-2 -top-8 h-32 w-32 rounded-full border border-white/10"></div>

                <div class="relative flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/15">
                            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="10" cy="7" r="4" />
                                <path d="M20 8v6M23 11h-6" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#B8CEB8]">
                                Anggota Organisasi
                            </p>
                            <h2 class="mt-1 text-lg font-semibold text-white">
                                Tambahkan anggota baru
                            </h2>
                            <p class="mt-1.5 text-xs text-white/65">
                                Tambahkan akun yang sudah ada atau undang anggota baru.
                            </p>
                        </div>
                    </div>

                    <button type="button" onclick="closeMemberModal()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white/70 hover:bg-white/10 hover:text-white transition"
                        aria-label="Close modal">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- MODAL BODY --}}
            <div class="p-6 sm:p-8">

                {{-- MODE SELECTOR --}}
                <div class="grid grid-cols-2 gap-3 rounded-2xl bg-[#F5F7F4] p-1.5">

                    <button type="button" id="existingTab" onclick="switchMemberMode('existing')"
                        class="flex items-center justify-center gap-2 rounded-xl bg-white px-3 py-3 text-xs font-semibold text-[#263B32] shadow-sm ring-1 ring-[#E7ECE5] transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>

                        Akun yang Sudah Ada
                    </button>

                    <button type="button" id="inviteTab" onclick="switchMemberMode('invite')"
                        class="flex items-center justify-center gap-2 rounded-xl px-3 py-3 text-xs font-semibold text-[#89948B] transition">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>

                        Undang melalui Surel
                    </button>

                </div>

                {{-- EXISTING ACCOUNT FORM --}}
                <div id="existingMemberForm" class="mt-6">

                    <div class="mb-5 rounded-xl border border-[#E5EDE2] bg-[#F8FAF7] p-4">
                        <div class="flex gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E8EFE7]">
                                <svg class="w-4 h-4 text-[#587A60]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4M12 8h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#35483B]">Sudah terdaftar?</p>
                                <p class="mt-1 text-[11px] leading-5 text-[#89948B]">
                                    Tambahkan akun pengguna yang sudah ada ke organisasi menggunakan alamat surel terdaftarnya.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('wellbeing.admin.members.store') }}">
                        @csrf

                        <div class="space-y-4">

                            <div>
                                <label for="member_email" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Surel Akun <span class="text-red-400">*</span>
                                </label>

                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#929D93]"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m3 7 9 6 9-6" />
                                    </svg>

                                    <input id="member_email" type="email" name="email" value="{{ old('email') }}"
                                        required placeholder="nama@perusahaan.com"
                                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] py-3.5 pl-11 pr-4 text-sm text-[#35483B] placeholder:text-[#B2BBB2] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                </div>
                            </div>

                            <div>
                                <label for="member_role" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Peran Anggota <span class="text-red-400">*</span>
                                </label>

                                <select id="member_role" name="role" required
                                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-sm text-[#35483B] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                    <option value="employee">Karyawan</option>
                                    <option value="hr">HR</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>

                            <div>
                                <label for="member_department" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Departemen
                                </label>

                                <select id="member_department" name="department_id"
                                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-sm text-[#35483B] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                    <option value="">Belum ditetapkan</option>

                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        {{-- MODAL FOOTER --}}
                        <div class="mt-7 flex items-center justify-end gap-3 border-t border-[#EDF0EC] pt-5">
                            <button type="button" onclick="closeMemberModal()"
                                class="rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                                Batal
                            </button>

                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="10" cy="7" r="4" />
                                    <path d="M20 8v6M23 11h-6" />
                                </svg>
                                Tambah Anggota
                            </button>
                        </div>

                    </form>
                </div>

                {{-- INVITATION FORM --}}
                <div id="inviteMemberForm" class="mt-6 hidden">

                    <div class="mb-5 rounded-xl border border-[#E5EDE2] bg-[#F8FAF7] p-4">
                        <div class="flex gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E8EFE7]">
                                <svg class="w-4 h-4 text-[#587A60]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 2 11 13" />
                                    <path d="m22 2-7 20-4-9-9-4Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#35483B]">Undang Anggota Baru</p>
                                <p class="mt-1 text-[11px] leading-5 text-[#89948B]">
                                    Kirim undangan ke alamat surel agar penerima dapat bergabung dengan organisasi Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('wellbeing.admin.invitations.store') }}">
                        @csrf

                        <div class="space-y-4">

                            <div>
                                <label for="invite_email" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Alamat Surel <span class="text-red-400">*</span>
                                </label>

                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#929D93]"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m3 7 9 6 9-6" />
                                    </svg>

                                    <input id="invite_email" type="email" name="email" required
                                        placeholder="nama@perusahaan.com"
                                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] py-3.5 pl-11 pr-4 text-sm text-[#35483B] placeholder:text-[#B2BBB2] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                </div>
                            </div>

                            <div>
                                <label for="invite_role" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Peran <span class="text-red-400">*</span>
                                </label>

                                <select id="invite_role" name="role" required
                                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-sm text-[#35483B] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                    <option value="employee">Karyawan</option>
                                    <option value="hr">HR</option>
                                </select>
                            </div>

                            <div>
                                <label for="invite_department" class="mb-2 block text-xs font-semibold text-[#526257]">
                                    Departemen
                                </label>

                                <select id="invite_department" name="department_id"
                                    class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3.5 text-sm text-[#35483B] focus:bg-white focus:border-[#78947B] focus:outline-none focus:ring-4 focus:ring-[#78947B]/10 transition">
                                    <option value="">Tidak ada departemen</option>

                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        {{-- MODAL FOOTER --}}
                        <div class="mt-7 flex items-center justify-end gap-3 border-t border-[#EDF0EC] pt-5">
                            <button type="button" onclick="closeMemberModal()"
                                class="rounded-xl border border-[#E3EAE1] bg-white px-5 py-3 text-xs font-semibold text-[#587A60] hover:bg-[#EDF3EC] transition">
                                Batal
                            </button>

                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white shadow-sm hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-800/15 transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 2 11 13" />
                                    <path d="m22 2-7 20-4-9-9-4Z" />
                                </svg>
                                Kirim Undangan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL SCRIPT --}}
    <style>
        @keyframes memberModalEnter {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    <script>
        /**
         * Unified modal controller:
         * - openMemberModal() / openMemberModal('existing') opens Add Member
         * - openMemberModal('invite') opens Invite by Email
         * - openMemberModal(memberId) opens Manage Member
         */
        function openMemberModal(target = 'existing') {
            const addModal = document.getElementById('memberModal');

            if (target === 'existing' || target === 'invite') {
                if (!addModal) return;

                addModal.classList.remove('hidden');
                addModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                switchMemberMode(target);
                return;
            }

            const editModal = document.getElementById('member-modal-' + target);

            if (editModal) {
                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeMemberModal(target = null) {
            if (target === null || target === 'existing' || target === 'invite') {
                const addModal = document.getElementById('memberModal');

                if (addModal) {
                    addModal.classList.add('hidden');
                    addModal.classList.remove('flex');
                }
            } else {
                const editModal = document.getElementById('member-modal-' + target);

                if (editModal) {
                    editModal.classList.add('hidden');
                    editModal.classList.remove('flex');
                }
            }

            const anyModalOpen = document.querySelector(
                '#memberModal:not(.hidden), .member-modal:not(.hidden)'
            );

            if (!anyModalOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function switchMemberMode(mode) {
            const existingForm = document.getElementById('existingMemberForm');
            const inviteForm = document.getElementById('inviteMemberForm');
            const existingTab = document.getElementById('existingTab');
            const inviteTab = document.getElementById('inviteTab');

            if (!existingForm || !inviteForm || !existingTab || !inviteTab) return;

            const activeTabClass =
                'flex items-center justify-center gap-2 rounded-xl bg-white px-3 py-3 text-xs font-semibold text-[#263B32] shadow-sm ring-1 ring-[#E7ECE5] transition';
            const inactiveTabClass =
                'flex items-center justify-center gap-2 rounded-xl px-3 py-3 text-xs font-semibold text-[#89948B] transition';

            if (mode === 'invite') {
                existingForm.classList.add('hidden');
                inviteForm.classList.remove('hidden');
                existingTab.className = inactiveTabClass;
                inviteTab.className = activeTabClass;
            } else {
                inviteForm.classList.add('hidden');
                existingForm.classList.remove('hidden');
                inviteTab.className = inactiveTabClass;
                existingTab.className = activeTabClass;
            }
        }

        // Close modal when clicking its backdrop.
        document.getElementById('memberModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeMemberModal();
            }
        });

        document.querySelectorAll('.member-modal').forEach(function(modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeMemberModal(modal.id.replace('member-modal-', ''));
                }
            });
        });

        // Escape closes all currently open modals.
        document.addEventListener('keydown', function(event) {
            if (event.key !== 'Escape') return;

            document.getElementById('memberModal')?.classList.add('hidden');
            document.getElementById('memberModal')?.classList.remove('flex');

            document.querySelectorAll('.member-modal').forEach(function(modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });

            document.body.classList.remove('overflow-hidden');
        });

        // Reopen Add Member modal if validation failed on the existing-account form.
        @if ($errors->any())
            openMemberModal('existing');
        @endif
    </script>
@endsection
