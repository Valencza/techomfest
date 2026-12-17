@extends('wellbeing.layouts.employee')
@section('title', 'Terima Undangan')
@section('page-title', 'Terima Undangan')
@section('content')
<div class="mx-auto max-w-xl rounded-2xl border bg-white p-7">
    <h1 class="text-xl font-semibold">Undangan organisasi</h1>
    <p class="mt-3 text-sm text-gray-600">Kamu diundang bergabung ke <strong>{{ $invitation->organization->name }}</strong> sebagai <strong>{{ ucfirst($invitation->role) }}</strong>.</p>
    <p class="mt-2 text-xs text-gray-500">Pastikan kamu login menggunakan {{ $invitation->email }}.</p>
    <form method="POST" action="{{ route('wellbeing.invitation.accept.submit', $token) }}" class="mt-6">@csrf<button class="rounded-lg bg-[#426B53] px-5 py-3 text-sm text-white">Terima undangan</button></form>
</div>
@endsection