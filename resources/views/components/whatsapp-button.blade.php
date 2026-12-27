@props([
    'lead',
    'label' => 'WhatsApp',
    'compact' => false,
])

@if ($lead->whatsapp_url)
    <a
        href="{{ $lead->whatsapp_url }}"
        target="_blank"
        rel="noopener noreferrer"
        title="Chat WhatsApp (+{{ $lead->whatsapp_number }})"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 font-medium text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1 '
                .($compact ? 'px-2.5 py-1 text-xs' : 'px-3 py-2 text-sm'),
        ]) }}
    >
        <svg class="{{ $compact ? 'h-3.5 w-3.5' : 'h-4 w-4' }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2m5.81 14.07c-.24.68-1.42 1.31-1.97 1.39-.51.08-1.15.11-1.86-.12-.43-.14-.98-.32-1.69-.63-2.98-1.28-4.92-4.29-5.07-4.49-.15-.2-1.21-1.61-1.21-3.07s.76-2.18 1.03-2.48c.27-.3.59-.38.79-.38h.57c.18 0 .43-.07.67.51.25.59.84 2.04.91 2.19.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.31.4-.45.54-.15.15-.31.31-.13.61.18.3.8 1.31 1.71 2.13 1.18 1.05 2.17 1.38 2.47 1.53.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.08.13.08.73-.16 1.41"/>
        </svg>
        <span>{{ $label }}</span>
    </a>
@endif
