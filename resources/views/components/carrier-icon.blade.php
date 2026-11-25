@props([
    'type' => 'SEA',
    'class' => 'h-4 w-4'
])

@php
    $typeStr = is_object($type) && isset($type->value) ? $type->value : (string) $type;
    $typeStr = strtoupper($typeStr);
@endphp

@if($typeStr === 'SEA')
    {{-- Ocean Cargo Vessel SVG --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1" />
        <path d="M4 18L2.5 13h19l-1.5 5H4z" />
        <path d="M6 13V8h12v5" />
        <path d="M9 8V5h6v3" />
        <line x1="12" y1="2" x2="12" y2="5" />
    </svg>
@elseif($typeStr === 'AIR')
    {{-- Air Cargo Jet SVG --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
    </svg>
@elseif($typeStr === 'LAND')
    {{-- Overland Freight Truck SVG --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M10 17h4V5H2v12h3" />
        <path d="M14 8h4.5l3.5 4.5V17h-2" />
        <circle cx="7" cy="17" r="2" />
        <circle cx="18" cy="17" r="2" />
    </svg>
@else
    {{-- General Freight Container SVG --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 7.5V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7.5" />
        <path d="m3 7.5 9-4 9 4-9 4-9-4z" />
        <path d="M12 11.5V21" />
    </svg>
@endif
