@props(['class' => 'size-6'])

<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
    <ellipse cx="16" cy="17.5" rx="11.5" ry="4.5" transform="rotate(-24 16 17.5)" stroke="currentColor" stroke-width="1.5" stroke-opacity="0.45"/>
    <path d="M12.5 5H19.5M13.5 5V10.8L7.3 21.8C6.4 23.4 7.6 25.5 9.5 25.5H22.5C24.4 25.5 25.6 23.4 24.7 21.8L18.5 10.8V5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M9.6 19.6C11.7 18.6 13.8 20.6 16 19.6C18.2 18.6 20.3 20.6 22.4 19.6L23.5 21.7C24 22.6 23.3 23.7 22.3 23.7H9.7C8.7 23.7 8 22.6 8.5 21.7L9.6 19.6Z" fill="currentColor" fill-opacity="0.28"/>
    <circle cx="14.2" cy="16.4" r="1.15" fill="currentColor"/>
    <circle cx="18" cy="14.2" r="0.95" fill="currentColor"/>
    <circle cx="25.8" cy="13.2" r="1.4" fill="currentColor"/>
</svg>
