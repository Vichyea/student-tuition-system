@props(['status' => null, 'tone' => 'neutral', 'label' => null])

@php
    $map = [
        'eligible' => ['positive', 'Eligible'],
        'payment_required' => ['warning', 'Payment required'],
        'not_eligible' => ['critical', 'Not eligible'],
        'pending' => ['neutral', 'Result pending'],
    ];

    if ($status !== null && isset($map[$status])) {
        [$tone, $label] = $map[$status];
    }
@endphp

<span class="status-badge status-badge--{{ $tone }}">{{ $label }}</span>
