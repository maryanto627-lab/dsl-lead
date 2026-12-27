@php
    $lead = $lead ?? null;
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <label for="company_name" class="block text-xs font-medium text-gray-700">Nama Perusahaan *</label>
        <input id="company_name" type="text" name="company_name" required
               value="{{ old('company_name', $lead?->company_name) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="contact_person" class="block text-xs font-medium text-gray-700">Nama Kontak *</label>
        <input id="contact_person" type="text" name="contact_person" required
               value="{{ old('contact_person', $lead?->contact_person) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="phone" class="block text-xs font-medium text-gray-700">Nomor HP / WhatsApp *</label>
        <input id="phone" type="text" name="phone" required placeholder="081234567890"
               value="{{ old('phone', $lead?->phone) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <p class="mt-1 text-[11px] text-gray-400">Otomatis dinormalisasi ke 628... untuk tombol WhatsApp.</p>
    </div>

    <div>
        <label for="email" class="block text-xs font-medium text-gray-700">Email</label>
        <input id="email" type="email" name="email"
               value="{{ old('email', $lead?->email) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="city" class="block text-xs font-medium text-gray-700">Kota / Cabang *</label>
        <input id="city" type="text" name="city" required
               value="{{ old('city', $lead?->city ?? auth()->user()->city_branch) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="source" class="block text-xs font-medium text-gray-700">Sumber Lead *</label>
        <select id="source" name="source" required
                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach (\App\Enums\LeadSource::cases() as $source)
                <option value="{{ $source->value }}" @selected(old('source', $lead?->source?->value ?? 'website') === $source->value)>
                    {{ $source->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-medium text-gray-700">Status Pipeline *</label>
        <select id="status" name="status" required
                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach (\App\Enums\LeadStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(old('status', $lead?->status?->value ?? 'new') === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="estimated_value" class="block text-xs font-medium text-gray-700">Estimasi Nilai (Rp) *</label>
        <input id="estimated_value" type="number" name="estimated_value" min="0" step="1000" required
               value="{{ old('estimated_value', $lead ? (int) $lead->estimated_value : 0) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="next_follow_up" class="block text-xs font-medium text-gray-700">Jadwal Follow-up Berikutnya</label>
        <input id="next_follow_up" type="datetime-local" name="next_follow_up"
               value="{{ old('next_follow_up', $lead?->next_follow_up?->format('Y-m-d\TH:i')) }}"
               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    @can('admin')
        <div>
            <label for="user_id" class="block text-xs font-medium text-gray-700">PIC Sales</label>
            <select id="user_id" name="user_id"
                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">-- Pilih PIC (default: diri sendiri) --</option>
                @foreach ($salesUsers as $sales)
                    <option value="{{ $sales->id }}" @selected((string) old('user_id', $lead?->user_id) === (string) $sales->id)>
                        {{ $sales->name }}{{ $sales->city_branch ? " ({$sales->city_branch})" : '' }}
                    </option>
                @endforeach
            </select>
        </div>
    @endcan

    <div class="sm:col-span-2">
        <label for="notes" class="block text-xs font-medium text-gray-700">Catatan</label>
        <textarea id="notes" name="notes" rows="3"
                  class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $lead?->notes) }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
    <a href="{{ $lead ? route('leads.show', $lead) : route('leads.index') }}"
       class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
        Batal
    </a>
    <button type="submit"
            class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        {{ $submitLabel }}
    </button>
</div>
