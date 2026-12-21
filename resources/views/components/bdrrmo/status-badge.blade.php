@props(['status' => 'unknown'])

@php
    $status = strtolower(trim((string) $status));

    $statusMap = [
        'awaiting_review' => [
            'label' => 'Awaiting Review',
            'class' => 'fi-badge-blue',
        ],
        'pending' => [
            'label' => 'Pending',
            'class' => 'fi-badge-blue',
        ],
        'accepted' => [
            'label' => 'Accepted',
            'class' => 'fi-badge-green',
        ],
        'approved' => [
            'label' => 'Approved',
            'class' => 'fi-badge-green',
        ],
        'needs_correction' => [
            'label' => 'Needs Correction',
            'class' => 'fi-badge-yellow',
        ],
        'needs_revision' => [
            'label' => 'Needs Revision',
            'class' => 'fi-badge-yellow',
        ],
        'rejected' => [
            'label' => 'Rejected',
            'class' => 'fi-badge-red',
        ],
        'submitted' => [
            'label' => 'Submitted',
            'class' => 'fi-badge-blue',
        ],
    ];

    $badge = $statusMap[$status] ?? [
        'label' => $status !== ''
            ? ucfirst(str_replace('_', ' ', $status))
            : 'Unknown',
        'class' => 'fi-badge-gray',
    ];
@endphp

<span class="fi-badge {{ $badge['class'] }}">
    {{ $badge['label'] }}
</span>
