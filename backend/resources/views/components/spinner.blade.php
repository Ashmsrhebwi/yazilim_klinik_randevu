@props(['size' => 'md', 'color' => 'indigo'])

@php
    $sizeClasses = [
        'sm' => 'h-4 w-4 border-2',
        'md' => 'h-8 w-8 border-3',
        'lg' => 'h-12 w-12 border-4',
    ][$size] ?? 'h-8 w-8 border-3';

    $colorClasses = [
        'indigo' => 'border-indigo-600/20 border-t-indigo-600',
        'white'  => 'border-white/20 border-t-white',
        'slate'  => 'border-slate-200 border-t-slate-600',
    ][$color] ?? 'border-indigo-600/20 border-t-indigo-600';
@endphp

<div {{ $attributes->merge(['class' => "animate-spin rounded-full $sizeClasses $colorClasses"]) }}></div>
