@csrf

<div>
    <label class="block text-xs font-semibold text-[#526257] mb-2">Organization name <span class="text-red-500">*</span></label>
    <input type="text" name="name" value="{{ old('name', $organization->name ?? '') }}" required maxlength="255"
        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#263B32] focus:outline-none focus:ring-2 focus:ring-[#78947B]/30">
    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-xs font-semibold text-[#526257] mb-2">Organization code / slug <span class="text-red-500">*</span></label>
    <input type="text" name="slug" value="{{ old('slug', $organization->slug ?? '') }}" maxlength="255"
        placeholder="e.g. techomfest-demo" required
        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#263B32] focus:outline-none focus:ring-2 focus:ring-[#78947B]/30">
    <p class="text-[11px] text-[#929B93] mt-1">Use letters, numbers, hyphens, or underscores. Must be unique.</p>
    @error('slug') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-xs font-semibold text-[#526257] mb-2">Organization email <span class="text-red-500">*</span></label>
    <input type="email" name="email" value="{{ old('email', $organization->email ?? '') }}" required maxlength="255"
        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#263B32] focus:outline-none focus:ring-2 focus:ring-[#78947B]/30">
    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-xs font-semibold text-[#526257] mb-2">Status <span class="text-red-500">*</span></label>
    <select name="status" required class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#263B32]">
        <option value="active" {{ old('status', $organization->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $organization->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
    @error('status') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>
