@props(['status'])

@php
    $enum = $status instanceof \App\Enums\LeadStatus
        ? $status
        : \App\Enums\LeadStatus::from((string) $status);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.$enum->badgeClasses(),
]) }}>
    {{ $enum->label() }}
</span>
