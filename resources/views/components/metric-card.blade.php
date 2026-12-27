@props([
    'label',
    'value',
    'hint' => null,
    'accent' => 'text-gray-900',
])

<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-bold {{ $accent }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>
