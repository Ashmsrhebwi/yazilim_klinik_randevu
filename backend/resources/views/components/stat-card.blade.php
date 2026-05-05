@props(['label', 'value', 'iconBg' => 'bg-primary-light'])

<div {{ $attributes->merge(['class' => 'stat-card']) }}>
    <div class="stat-icon-wrapper {{ $iconBg }}">
        {{ $icon }}
    </div>
    <div class="stat-info">
        <div class="label">{{ $label }}</div>
        <div class="value">{{ $value }}</div>
    </div>
</div>
