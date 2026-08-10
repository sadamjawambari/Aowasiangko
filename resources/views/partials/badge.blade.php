@php
    $colorMap = [
        'green' => 'bg-secondary text-primary',
        'red' => 'bg-red-100 text-red-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'blue' => 'bg-blue-100 text-blue-700',
        'gray' => 'bg-gray-100 text-gray-600',
    ];
    $classes = $colorMap[$color ?? 'green'] ?? $colorMap['green'];
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classes }}">{{ $text }}</span>
