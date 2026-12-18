{{-- ORGANIZATION NAME --}}
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    <div>
        <label for="organization-name" class="mb-2 block text-xs font-semibold text-[#526257]">
            Organization name
            <span class="ml-0.5 text-[#B96D58]">*</span>
        </label>

        <input id="organization-name" type="text" name="name" value="{{ old('name', $organization->name ?? '') }}"
            required maxlength="255" placeholder="Enter organization name"
            class="w-full rounded-xl border {{ $errors->has('name') ? 'border-[#D9A99A] bg-[#FFFAF8] focus:border-[#B96D58] focus:ring-[#B96D58]/10' : 'border-[#E3EAE1] bg-[#FAFBF9] focus:border-[#78947B] focus:ring-[#78947B]/10' }} px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A0A9A1] transition focus:outline-none focus:ring-4">

        @error('name')
            <p class="mt-2 flex items-start gap-1.5 text-[11px] text-[#B96D58]">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- ORGANIZATION CODE / SLUG --}}
    <div>
        <label for="organization-slug" class="mb-2 block text-xs font-semibold text-[#526257]">
            Organization code / slug
            <span class="ml-0.5 text-[#B96D58]">*</span>
        </label>

        <input id="organization-slug" type="text" name="slug" value="{{ old('slug', $organization->slug ?? '') }}"
            maxlength="255" placeholder="e.g. techomfest-demo" required
            class="w-full rounded-xl border {{ $errors->has('slug') ? 'border-[#D9A99A] bg-[#FFFAF8] focus:border-[#B96D58] focus:ring-[#B96D58]/10' : 'border-[#E3EAE1] bg-[#FAFBF9] focus:border-[#78947B] focus:ring-[#78947B]/10' }} px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A0A9A1] transition focus:outline-none focus:ring-4">

        <p class="mt-2 flex items-start gap-1.5 text-[10px] leading-relaxed text-[#929B93]">
            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#78947B]" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5m0-8h.01" />
            </svg>
            Use letters, numbers, hyphens, or underscores. This code must be unique.
        </p>

        @error('slug')
            <p class="mt-2 flex items-start gap-1.5 text-[11px] text-[#B96D58]">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- ORGANIZATION EMAIL --}}
    <div>
        <label for="organization-email" class="mb-2 block text-xs font-semibold text-[#526257]">
            Organization email
            <span class="ml-0.5 text-[#B96D58]">*</span>
        </label>

        <input id="organization-email" type="email" name="email"
            value="{{ old('email', $organization->email ?? '') }}" required maxlength="255"
            placeholder="e.g. admin@organization.com"
            class="w-full rounded-xl border {{ $errors->has('email') ? 'border-[#D9A99A] bg-[#FFFAF8] focus:border-[#B96D58] focus:ring-[#B96D58]/10' : 'border-[#E3EAE1] bg-[#FAFBF9] focus:border-[#78947B] focus:ring-[#78947B]/10' }} px-4 py-3 text-sm text-[#263B32] placeholder:text-[#A0A9A1] transition focus:outline-none focus:ring-4">

        @error('email')
            <p class="mt-2 flex items-start gap-1.5 text-[11px] text-[#B96D58]">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- ORGANIZATION STATUS --}}
    <div>
        <label for="organization-status" class="mb-2 block text-xs font-semibold text-[#526257]">
            Organization status
            <span class="ml-0.5 text-[#B96D58]">*</span>
        </label>

        <div class="relative">
            <select id="organization-status" name="status" required
                class="w-full appearance-none rounded-xl border {{ $errors->has('status') ? 'border-[#D9A99A] bg-[#FFFAF8] focus:border-[#B96D58] focus:ring-[#B96D58]/10' : 'border-[#E3EAE1] bg-[#FAFBF9] focus:border-[#78947B] focus:ring-[#78947B]/10' }} px-4 py-3 pr-10 text-sm text-[#263B32] transition focus:outline-none focus:ring-4">
                <option value="active"
                    {{ old('status', $organization->status ?? 'active') === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive"
                    {{ old('status', $organization->status ?? 'active') === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#89948B]"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </div>

        <p class="mt-2 text-[10px] leading-relaxed text-[#929B93]">
            Choose whether this organization is currently active in the system.
        </p>

        @error('status')
            <p class="mt-2 flex items-start gap-1.5 text-[11px] text-[#B96D58]">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

</div>
