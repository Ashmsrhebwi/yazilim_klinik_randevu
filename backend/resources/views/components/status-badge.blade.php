@props(['status'])

<span {{ $attributes->merge(['class' => 'status-badge status-' . $status]) }}>
    {{ ucfirst(__($status)) }}
</span>
