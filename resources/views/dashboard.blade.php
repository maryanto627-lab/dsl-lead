<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Dashboard CRM</h1>
                <p class="text-sm text-gray-500">
                    Ringkasan pipeline dan jadwal follow-up
                    @if (! auth()->user()->isAdmin())
                        untuk {{ auth()->user()->name }}
                    @endif
                </p>
            </div>

            <a href="{{ route('leads.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                + Tambah Lead
            </a>
        </div>
    </x-slot>

    {{-- Filter Dashboard --}}
    <form method="GET" action="{{ route('dashboard') }}" class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-[180px] flex-1 sm:flex-initial">
                <label for="filter-city" class="block text-xs font-medium text-gray-600">Cabang / Kota</label>
                <select id="filter-city" name="city" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Kota</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            @can('admin')
                <div class="min-w-[200px] flex-1 sm:flex-initial">
                    <label for="filter-user" class="block text-xs font-medium text-gray-600">Sales PIC</label>
                    <select id="filter-user" name="user_id" class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Sales</option>
                        @foreach ($salesUsers as $sales)
                            <option value="{{ $sales->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $sales->id)>
                                {{ $sales->name }}{{ $sales->city_branch ? " ({$sales->city_branch})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endcan

            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                    Terapkan
                </button>
                @if (! empty($filters))
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Kartu Metrik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-metric-card
            label="Total Leads"
            :value="\App\Support\Format::number($totalLeads)"
            :hint="$wonCount.' won'"
        />
        <x-metric-card
            label="Nilai Pipeline Aktif"
            :value="\App\Support\Format::rupiah($pipelineValue)"
            hint="Status selain Won & Lost"
            accent="text-indigo-600"
        />
        <x-metric-card
            label="Conversion Rate"
            :value="$conversionRate.'%'"
            :hint="'Nilai Won: '.\App\Support\Format::rupiah($wonValue)"
            accent="text-emerald-600"
        />
        <x-metric-card
            label="Follow-up Hari Ini"
            :value="\App\Support\Format::number($followUpsToday->count())"
            :hint="$overdueFollowUps->count().' terlambat'"
            :accent="$overdueFollowUps->isNotEmpty() ? 'text-rose-600' : 'text-gray-900'"
        />
    </div>

    {{-- Follow-up Hari Ini & Pipeline --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Daftar Follow-up Hari Ini --}}
        <div class="rounded-xl border border-gray-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Follow-up Hari Ini</h2>
                <span class="text-xs text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            @if ($followUpsToday->isEmpty())
                <div class="p-8 text-center text-sm text-gray-500">
                    Tidak ada jadwal follow-up hari ini.
                </div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($followUpsToday as $lead)
                        <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('leads.show', $lead) }}" class="truncate font-semibold text-gray-900 hover:text-indigo-600">
                                        {{ $lead->company_name }}
                                    </a>
                                    <x-lead-status-badge :status="$lead->status" />
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    {{ $lead->contact_person }} · {{ $lead->city }} ·
                                    <span class="font-medium text-gray-700">{{ $lead->next_follow_up?->format('H:i') }} WIB</span>
                                    @can('admin')
                                        · PIC: {{ $lead->user?->name ?? '-' }}
                                    @endcan
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <x-whatsapp-button :lead="$lead" compact label="WA" />
                                <a href="{{ route('leads.show', $lead) }}" class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    Detail
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($overdueFollowUps->isNotEmpty())
                <div class="border-t border-rose-200 bg-rose-50/50 px-5 py-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-rose-700">
                        Follow-up Terlambat ({{ $overdueFollowUps->count() }})
                    </h3>
                    <ul class="mt-2 space-y-2">
                        @foreach ($overdueFollowUps as $lead)
                            <li class="flex items-center justify-between text-xs">
                                <a href="{{ route('leads.show', $lead) }}" class="font-medium text-rose-900 hover:underline">
                                    {{ $lead->company_name }} ({{ $lead->contact_person }})
                                </a>
                                <span class="text-rose-700">
                                    {{ $lead->next_follow_up?->diffForHumans() }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Breakdown Pipeline --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Sebaran Pipeline</h2>
            <p class="mt-0.5 text-xs text-gray-500">Klik status untuk melihat daftarnya</p>

            <div class="mt-4 space-y-3.5">
                @foreach ($pipelineBreakdown as $row)
                    <a href="{{ route('leads.index', array_merge($filters, ['status' => $row['status']->value])) }}"
                       class="block rounded-lg p-1.5 transition hover:bg-gray-50">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-gray-700">{{ $row['status']->label() }}</span>
                            <span class="text-gray-500">
                                <strong class="text-gray-900">{{ $row['count'] }}</strong> · {{ \App\Support\Format::rupiah($row['value']) }}
                            </span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full {{ $row['status']->barClass() }}" style="width: {{ $row['percent'] }}%"></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
