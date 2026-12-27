<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Daftar Leads</h1>
                <p class="text-sm text-gray-500">Menampilkan {{ $leads->total() }} lead sesuai filter aktif.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('leads.export', $filters) }}"
                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    Export CSV
                </a>
                <a href="{{ route('leads.create') }}"
                   class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Tambah Lead
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Pencarian & Filter --}}
    <form method="GET" action="{{ route('leads.index') }}" class="mb-5 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label for="search" class="block text-xs font-medium text-gray-600">Cari Perusahaan / Kontak / No. HP</label>
                <input id="search" type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Contoh: PT Maju atau 0812..."
                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-gray-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    @foreach (\App\Enums\LeadStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="source" class="block text-xs font-medium text-gray-600">Sumber</label>
                <select id="source" name="source" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Sumber</option>
                    @foreach (\App\Enums\LeadSource::cases() as $source)
                        <option value="{{ $source->value }}" @selected(($filters['source'] ?? '') === $source->value)>
                            {{ $source->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="city" class="block text-xs font-medium text-gray-600">Kota</label>
                <select id="city" name="city" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Kota</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            @can('admin')
                <div>
                    <label for="user_id" class="block text-xs font-medium text-gray-600">PIC Sales</label>
                    <select id="user_id" name="user_id" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Sales</option>
                        @foreach ($salesUsers as $sales)
                            <option value="{{ $sales->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $sales->id)>
                                {{ $sales->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endcan
        </div>

        <div class="mt-3 flex items-center gap-2">
            <button type="submit" class="rounded-lg bg-gray-900 px-4 py-1.5 text-sm font-medium text-white hover:bg-gray-800">
                Filter
            </button>
            @if (! empty($filters))
                <a href="{{ route('leads.index') }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tabel Leads --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Perusahaan &amp; Kontak</th>
                        <th class="px-4 py-3">Kota &amp; Sumber</th>
                        <th class="px-4 py-3">Status (Quick Update)</th>
                        <th class="px-4 py-3 text-right">Estimasi Nilai</th>
                        <th class="px-4 py-3">Follow-up</th>
                        @can('admin')
                            <th class="px-4 py-3">PIC</th>
                        @endcan
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-gray-50/70">
                            <td class="px-4 py-3.5">
                                <a href="{{ route('leads.show', $lead) }}" class="font-semibold text-gray-900 hover:text-indigo-600">
                                    {{ $lead->company_name }}
                                </a>
                                <div class="text-xs text-gray-500">
                                    {{ $lead->contact_person }} · {{ $lead->phone }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-gray-600">
                                <div class="font-medium text-gray-800">{{ $lead->city }}</div>
                                <div>{{ $lead->source->label() }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-quick-status :lead="$lead" />
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right font-medium text-gray-900">
                                {{ \App\Support\Format::rupiah($lead->estimated_value) }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-xs">
                                @if ($lead->next_follow_up)
                                    <span class="{{ $lead->is_overdue ? 'font-semibold text-rose-600' : 'text-gray-700' }}">
                                        {{ $lead->next_follow_up->format('d M Y, H:i') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            @can('admin')
                                <td class="whitespace-nowrap px-4 py-3.5 text-xs text-gray-700">
                                    {{ $lead->user?->name ?? '-' }}
                                </td>
                            @endcan
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <x-whatsapp-button :lead="$lead" compact label="WA" />
                                    <a href="{{ route('leads.show', $lead) }}"
                                       class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                        Detail
                                    </a>
                                    <a href="{{ route('leads.edit', $lead) }}"
                                       class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-4 py-10 text-center text-sm text-gray-500">
                                Belum ada data lead yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leads->hasPages())
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
