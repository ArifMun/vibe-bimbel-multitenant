@props(['status' => 'Active'])

@php
    $map = [
        'Active' => ['class' => 'success', 'label' => 'Active'],
        'Pending' => ['class' => 'warning', 'label' => 'Pending'],
        'Inactive' => ['class' => 'secondary', 'label' => 'Inactive'],
        'Draft' => ['class' => 'secondary', 'label' => 'Draft'],
    ];
    $current = $map[$status] ?? ['class' => 'secondary', 'label' => $status];
@endphp

<span class="badge text-bg-{{ $current['class'] }}">{{ $current['label'] }}</span>
