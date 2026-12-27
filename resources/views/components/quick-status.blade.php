@props(['lead'])

<div
    x-data="quickStatus({
        url: '{{ route('leads.status', $lead) }}',
        initialStatus: '{{ $lead->status->value }}',
        badgeMap: @js(\App\Enums\LeadStatus::badgeMap()),
    })"
    class="inline-flex items-center gap-1.5"
>
    <select
        x-model="status"
        @change="update($event.target.value)"
        :disabled="saving"
        :class="badgeClass"
        aria-label="Ubah status {{ $lead->company_name }}"
        class="cursor-pointer rounded-full border-0 py-1 pl-2.5 pr-7 text-xs font-medium ring-1 ring-inset focus:ring-2 focus:ring-indigo-500 disabled:opacity-60"
    >
        @foreach (\App\Enums\LeadStatus::cases() as $option)
            <option value="{{ $option->value }}" class="bg-white text-gray-900">
                {{ $option->label() }}
            </option>
        @endforeach
    </select>

    <span x-show="saving" x-cloak class="text-[11px] text-gray-400">...</span>
    <span x-show="saved" x-cloak class="text-[11px] font-medium text-emerald-600">✓</span>
    <span x-show="error" x-cloak class="text-[11px] font-medium text-rose-600">Gagal</span>
</div>
