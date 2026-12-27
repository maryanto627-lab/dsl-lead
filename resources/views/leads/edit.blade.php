<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">Edit Lead: {{ $lead->company_name }}</h1>
            <a href="{{ route('leads.show', $lead) }}" class="text-sm text-gray-600 hover:text-gray-900">← Kembali</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('leads.update', $lead) }}">
            @csrf
            @method('PUT')
            @include('leads.partials.form', ['lead' => $lead, 'submitLabel' => 'Perbarui Lead'])
        </form>
    </div>
</x-app-layout>
