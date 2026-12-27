<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-bold text-gray-900">{{ $lead->company_name }}</h1>
                    <x-lead-status-badge :status="$lead->status" />
                </div>
                <p class="mt-0.5 text-sm text-gray-500">
                    Kontak: {{ $lead->contact_person }} · {{ $lead->city }} · PIC: {{ $lead->user?->name ?? '-' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-whatsapp-button :lead="$lead" label="Chat WhatsApp" />
                <a href="{{ route('leads.edit', $lead) }}"
                   class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    Edit
                </a>
                <form method="POST" action="{{ route('leads.destroy', $lead) }}"
                      onsubmit="return confirm('Hapus lead {{ $lead->company_name }} beserta seluruh log aktivitasnya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kolom Kiri: Info Lead --}}
        <div class="space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Quick Status</h2>
                <div class="mt-3">
                    <x-quick-status :lead="$lead" />
                </div>

                <dl class="mt-5 space-y-3 border-t border-gray-100 pt-4 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Telepon</dt>
                        <dd class="font-medium text-gray-900">{{ $lead->phone }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">WhatsApp</dt>
                        <dd class="font-medium text-gray-900">
                            @if ($lead->whatsapp_number)
                                +{{ $lead->whatsapp_number }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $lead->email ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Kota</dt>
                        <dd class="font-medium text-gray-900">{{ $lead->city }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Sumber</dt>
                        <dd class="font-medium text-gray-900">{{ $lead->source->label() }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Estimasi Nilai</dt>
                        <dd class="font-semibold text-indigo-600">{{ \App\Support\Format::rupiah($lead->estimated_value) }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Follow-up Berikutnya</dt>
                        <dd class="font-medium {{ $lead->is_overdue ? 'text-rose-600' : 'text-gray-900' }}">
                            {{ $lead->next_follow_up?->format('d M Y, H:i') ?? '-' }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">PIC Sales</dt>
                        <dd class="font-medium text-gray-900">{{ $lead->user?->name ?? '-' }}</dd>
                    </div>
                </dl>

                @if ($lead->notes)
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Catatan Awal</h3>
                        <p class="mt-1.5 whitespace-pre-line text-sm text-gray-700">{{ $lead->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Form Log Aktivitas + Timeline --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-900">Catat Aktivitas &amp; Jadwal Follow-up</h2>

                <form method="POST" action="{{ route('leads.activities.store', $lead) }}" class="mt-4 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="activity_type" class="block text-xs font-medium text-gray-700">Jenis Aktivitas</label>
                            <select id="activity_type" name="activity_type" required
                                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach (\App\Enums\ActivityType::cases() as $type)
                                    <option value="{{ $type->value }}" @selected(old('activity_type', 'whatsapp') === $type->value)>
                                        {{ $type->icon() }} {{ $type->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="next_follow_up" class="block text-xs font-medium text-gray-700">Perbarui Jadwal Follow-up (Opsional)</label>
                            <input id="next_follow_up" type="datetime-local" name="next_follow_up"
                                   value="{{ old('next_follow_up', $lead->next_follow_up?->format('Y-m-d\TH:i')) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-medium text-gray-700">Ringkasan Interaksi</label>
                        <textarea id="description" name="description" rows="3" required
                                  placeholder="Contoh: Sudah kirim penawaran paket enterprise via WA, tunggu review manajer minggu depan."
                                  class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                            Simpan Aktivitas
                        </button>
                    </div>
                </form>
            </div>

            {{-- Timeline Aktivitas --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-900">Riwayat Aktivitas ({{ $lead->activities->count() }})</h2>

                @if ($lead->activities->isEmpty())
                    <p class="mt-4 text-sm text-gray-500">Belum ada aktivitas tercatat.</p>
                @else
                    <ol class="mt-4 space-y-4">
                        @foreach ($lead->activities as $activity)
                            <li class="flex gap-3 border-l-2 border-indigo-100 pl-4">
                                <div class="mt-0.5 text-base leading-none">{{ $activity->activity_type->icon() }}</div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                                        <span>
                                            <strong class="text-gray-800">{{ $activity->activity_type->label() }}</strong>
                                            oleh {{ $activity->user?->name ?? 'Sistem' }}
                                        </span>
                                        <time datetime="{{ $activity->created_at?->toIso8601String() }}">
                                            {{ $activity->created_at?->translatedFormat('d M Y, H:i') }}
                                        </time>
                                    </div>
                                    <p class="mt-1 whitespace-pre-line text-sm text-gray-700">{{ $activity->description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
