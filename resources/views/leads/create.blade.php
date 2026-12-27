<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">Tambah Lead Baru</h1>
            <a href="{{ route('leads.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Kembali</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('leads.store') }}">
            @csrf
            @include('leads.partials.form', ['submitLabel' => 'Simpan Lead'])
        </form>
    </div>
</x-app-layout>
