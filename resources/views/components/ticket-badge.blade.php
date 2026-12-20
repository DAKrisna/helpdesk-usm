{{-- Badge pill untuk status/prioritas tiket. type: 'status' | 'priority' --}}
@props(['type', 'value'])

@php
    $labels = [
        'open' => 'Terbuka',
        'in_progress' => 'Diproses',
        'closed' => 'Selesai',
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
    ];
    $styles = [
        'priority' => [
            'high' => 'bg-red-50 text-red-700 ring-red-200',
            'medium' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'low' => 'bg-slate-100 text-slate-600 ring-slate-200',
        ],
        'status' => [
            'open' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'closed' => 'bg-slate-100 text-slate-600 ring-slate-200',
        ],
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset',
    $styles[$type][$value] ?? 'bg-slate-100 text-slate-600 ring-slate-200',
]) }}>
    {{ $labels[$value] ?? $value }}
</span>
