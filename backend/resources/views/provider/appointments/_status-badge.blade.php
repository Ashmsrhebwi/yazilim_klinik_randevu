@php
    $classes = match($status) {
        'confirmed' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
        default => 'bg-yellow-100 text-yellow-800',
    };
@endphp

<span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $classes }}">
    {{ ucfirst($status) }}
</span>
