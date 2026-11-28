@props(['subject' => 'physics', 'class' => 'size-4'])

@php
    $normalized = match (strtolower((string) $subject)) {
        'fisika', 'physics' => 'physics',
        'kimia', 'chemistry' => 'chemistry',
        'biologi', 'biology' => 'biology',
        'listrik', 'electrical' => 'electrical',
        default => 'physics',
    };
@endphp

@if ($normalized === 'physics')
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
        <ellipse cx="12" cy="12" rx="9" ry="3.8" transform="rotate(32 12 12)" stroke="currentColor" stroke-width="1.8"/>
        <ellipse cx="12" cy="12" rx="9" ry="3.8" transform="rotate(-32 12 12)" stroke="currentColor" stroke-width="1.8"/>
        <ellipse cx="12" cy="12" rx="9" ry="3.8" transform="rotate(90 12 12)" stroke="currentColor" stroke-width="1.8" stroke-opacity="0.65"/>
        <circle cx="12" cy="12" r="2.1" fill="currentColor"/>
    </svg>
@elseif ($normalized === 'chemistry')
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
        <path d="M9 3.5H15M10 3.5V8.4L5.2 16.8C4.4 18.2 5.4 20 7.1 20H16.9C18.6 20 19.6 18.2 18.8 16.8L14 8.4V3.5" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M7.3 15.2H16.7L17.6 16.8C18 17.5 17.5 18.4 16.7 18.4H7.3C6.5 18.4 6 17.5 6.4 16.8L7.3 15.2Z" fill="currentColor" fill-opacity="0.24"/>
        <circle cx="10.5" cy="12.5" r="1" fill="currentColor"/>
        <circle cx="13.8" cy="11" r="0.85" fill="currentColor"/>
    </svg>
@elseif ($normalized === 'biology')
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
        <path d="M7 3.5C7 8.5 17 8.5 17 12C17 15.5 7 15.5 7 20.5" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"/>
        <path d="M17 3.5C17 8.5 7 8.5 7 12C7 15.5 17 15.5 17 20.5" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"/>
        <path d="M8.5 6.2H15.5M9.2 12H14.8M8.5 17.8H15.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-opacity="0.75"/>
    </svg>
@else
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
        <path d="M13.2 2.5L6.5 13H12L10.8 21.5L17.5 11H12L13.2 2.5Z" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" fill="currentColor" fill-opacity="0.16"/>
    </svg>
@endif
