<?php

$status = $record->status ?? 'pending';
$badgeColors = [
    'pending' => 'warning',
    'waiting_payment' => 'info',
    'paid' => 'success',
    'confirmed' => 'success',
];
$color = $badgeColors[$status] ?? 'gray';

$statusLabels = [
    'pending' => 'Pendiente',
    'waiting_payment' => 'Esperando pago',
    'paid' => 'Pagado',
    'confirmed' => 'Confirmado',
];
$statusLabel = $statusLabels[$status] ?? ucfirst($status);
?>

<div class="fi-badge flex items-center gap-2">
    <span class="text-gray-950 dark:text-white">{{ $record->name }}</span>
    @if($record->status)
        <span class="fi-badge {{ match($color) {
            'warning' => 'fi-badge-warning',
            'success' => 'fi-badge-success',
            'danger' => 'fi-badge-danger',
            'info' => 'fi-badge-info',
            default => 'fi-badge-gray'
        } }} inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium">
            {{ $statusLabel }}
        </span>
    @endif
</div>
