@extends('wellbeing.layouts.organization-admin')
@section('title', 'Members')
@section('page-title', 'Members')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#78947B]">Organization Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#263B32]">Members</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola akun yang sudah terdaftar dalam organisasi ini.</p>
        </div>
        <a href="#add-member" class="rounded-xl bg-[#263B32] px-5 py-3 text-sm font-semibold text-white">＋ Add Member</a>
    </div>
    @if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>@endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Total members',$totalMembers],['Active members',$activeMembers],['Pending members',$pendingMembers],['Assigned departments',$assignedDepartments]] as [$label,$value])
        <div class="rounded-2xl border border-[#E9EDE8] bg-white p-5">
            <p class="text-xs text-gray-500">{{ $label }}</p>
            <p class="mt-3 text-2xl font-semibold text-[#263B32]">{{ $value }}</p>
        </div>
        @endforeach
    </div>
    <section id="add-member" class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <h2 class="font-semibold text-[#263B32]">Add existing account</h2>
        <p class="mt-1 text-xs text-gray-500">Tambahkan akun yang sudah terdaftar atau undang email untuk bergabung.</p>
        <form method="POST" action="{{ route('wellbeing.admin.members.store') }}" class="mt-4 grid gap-4 md:grid-cols-4">@csrf
            <div class="md:col-span-1"><label class="mb-1 block text-xs font-medium">Email akun</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-200 text-sm" placeholder="nama@email.com"></div>
            <div><label class="mb-1 block text-xs font-medium">Role</label><select name="role" required class="w-full rounded-xl border-gray-200 text-sm">
                    <option value="employee">Employee</option>
                    <option value="hr">HR</option>
                    <option value="admin">Admin</option>
                </select></div>
            <div><label class="mb-1 block text-xs font-medium">Department</label><select name="department_id" class="w-full rounded-xl border-gray-200 text-sm">
                    <option value="">Belum ditentukan</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach
                </select></div>
            <div class="flex items-end"><button class="w-full rounded-xl bg-[#426B50] px-4 py-2.5 text-sm font-semibold text-white">Add member</button></div>
        </form>
    </section>
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <h2 class="font-semibold text-[#263B32]">Invite by email</h2>
        <form method="POST" action="{{ route('wellbeing.admin.invitations.store') }}" class="mt-4 grid gap-4 md:grid-cols-4">@csrf
            <input type="email" name="email" required placeholder="nama@email.com" class="rounded-xl border-gray-200 text-sm">
            <select name="role" class="rounded-xl border-gray-200 text-sm">
                <option value="employee">Employee</option>
                <option value="hr">HR</option>
            </select>
            <select name="department_id" class="rounded-xl border-gray-200 text-sm">
                <option value="">Tanpa department</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach
            </select>
            <button class="rounded-xl bg-[#426B50] px-4 py-2.5 text-sm font-semibold text-white">Send invitation</button>
        </form>
        @if(session('warning'))<p class="mt-3 text-sm text-amber-700">{{ session('warning') }}</p>@endif
        <h3 class="mt-6 font-semibold text-sm">Invitation history</h3>
        <div class="mt-3 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b text-gray-500">
                        <th class="py-2">Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Expires</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invitations as $invitation)<tr class="border-b">
                        <td class="py-3">{{ $invitation->email }}</td>
                        <td>{{ ucfirst($invitation->role) }}</td>
                        <td>{{ ucfirst($invitation->status) }}</td>
                        <td>{{ $invitation->expires_at->format('d M Y H:i') }}</td>
                        <td class="flex gap-2 py-2">@if($invitation->status==='pending')<form method="POST" action="{{ route('wellbeing.admin.invitations.resend',$invitation->id) }}">@csrf<button class="text-[#426B50]">Resend</button></form>
                            <form method="POST" action="{{ route('wellbeing.admin.invitations.cancel',$invitation->id) }}">@csrf @method('DELETE')<button class="text-red-600">Cancel</button></form>@endif
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="5" class="py-4 text-gray-500">Belum ada undangan.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="rounded-2xl border border-[#E9EDE8] bg-white p-6">
        <form method="GET" class="mb-5 grid gap-3 md:grid-cols-4"><input name="search" value="{{ request('search') }}" placeholder="Cari nama atau email" class="rounded-xl border-gray-200 text-sm"><select name="department_id" class="rounded-xl border-gray-200 text-sm">
                <option value="">Semua department</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(request('department_id')==$department->id)>{{ $department->name }}</option>@endforeach
            </select><select name="role" class="rounded-xl border-gray-200 text-sm">
                <option value="">Semua role</option>@foreach(['employee','hr','admin'] as $role)<option value="{{ $role }}" @selected(request('role')===$role)>{{ ucfirst($role) }}</option>@endforeach
            </select>
            <div class="flex gap-2"><select name="status" class="min-w-0 flex-1 rounded-xl border-gray-200 text-sm">
                    <option value="">Semua status</option>@foreach(['active','pending','inactive'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach
                </select><button class="rounded-xl bg-[#263B32] px-4 text-sm text-white">Filter</button></div>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b text-xs uppercase text-gray-400">
                        <th class="p-3">Member</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Department</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)<tr class="border-b border-gray-100 align-top">
                        <td class="p-3">
                            <p class="font-medium text-gray-800">{{ $member->user->name ?? 'User deleted' }}</p>
                            <p class="text-xs text-gray-500">{{ $member->user->email ?? '—' }}</p>
                        </td>
                        <td class="p-3">{{ ucfirst($member->role) }}</td>
                        <td class="p-3">{{ $member->department->name ?? '—' }}</td>
                        <td class="p-3">{{ ucfirst($member->status) }}</td>
                        <td class="min-w-[290px] p-3">
                            <form method="POST" action="{{ route('wellbeing.admin.members.update',$member) }}" class="flex flex-wrap gap-2">@csrf @method('PUT')<select name="role" class="rounded-lg border-gray-200 text-xs">@foreach(['employee','hr','admin'] as $role)<option value="{{ $role }}" @selected($member->role===$role)>{{ ucfirst($role) }}</option>@endforeach</select><select name="department_id" class="rounded-lg border-gray-200 text-xs">
                                    <option value="">No department</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected($member->department_id==$department->id)>{{ $department->name }}</option>@endforeach
                                </select><select name="status" class="rounded-lg border-gray-200 text-xs">@foreach(['active','pending','inactive'] as $status)<option value="{{ $status }}" @selected($member->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="rounded-lg bg-[#426B50] px-3 py-2 text-xs text-white">Save</button></form>
                            <form method="POST" action="{{ route('wellbeing.admin.members.destroy',$member) }}" class="mt-2" onsubmit="return confirm('Keluarkan member dari organisasi?')">@csrf @method('DELETE')<button class="text-xs text-red-600">Remove member</button></form>
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="5" class="p-10 text-center text-sm text-gray-500">Belum ada anggota yang cocok.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $members->links() }}</div>
    </section>
</div>
@endsection