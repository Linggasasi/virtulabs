@props(['subject' => 'physics', 'class' => 'size-4'])

@php
    $normalized = match (strtolower((string) $subject)) {
        'fisika', 'physics' => 'physics',
        'kimia', 'chemistry' => 'chemistry',
        'biologi', 'biology' => 'biology',
        'listrik', 'electrical' => 'electrical',
        default => 'physics',
    };

    $iconClass = match ($normalized) {
        'physics' => 'icon-[hugeicons--atom-01]',
        'chemistry' => 'icon-[hugeicons--flask-conical]',
        'biology' => 'icon-[hugeicons--dna-01]',
        default => 'icon-[hugeicons--flash]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-block {$class} {$iconClass}"]) }} aria-hidden="true"></span>
