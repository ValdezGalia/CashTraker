@props(['type' => 'success', 'message' => ''])

@php
    $colors = [
        'success' => 'border-green-700 bg-green-100 text-green-700',
        'error' => 'border-red-700 bg-red-100 text-red-700'
    ];

    $class = $colors[$type] ?? $colors['success'];  
@endphp

@if ($message)
    <p class="my-5 text-center border-l-4 py-3 px-5 text-sm font-bold uppercase {{ $class }}">{{ $message }}</p>
@endif