@props(['status'])
@php
    [$label, $bg, $fg, $icon] = match ($status) {
        'pending_payment' => ['Awaiting payment', '#f4eef0', '#6b6165', 'hourglass'],
        'paid' => ['Paid', '#eaf1fb', '#2f5d91', 'credit-card'],
        'preparing' => ['Preparing', '#fdf1e3', '#8f4d06', 'box-seam'],
        'ready' => ['Ready', '#efe9fb', '#5a3c99', 'bag-check'],
        'out_for_delivery' => ['Out for delivery', '#e6f4f7', '#1f6474', 'truck'],
        'delivered' => ['Delivered', '#e7f4ed', '#22603f', 'check2-circle'],
        'cancelled' => ['Cancelled', '#f8e9e7', '#97281c', 'x-circle'],
        'refunded', 'expired' => [ucfirst($status), '#f4eef0', '#6b6165', 'arrow-counterclockwise'],
        'pending' => ['Pending', '#fdf1e3', '#8f4d06', 'hourglass-split'],
        'approved' => ['Approved', '#e7f4ed', '#22603f', 'patch-check'],
        'rejected' => ['Rejected', '#f8e9e7', '#97281c', 'x-octagon'],
        'suspended' => ['Suspended', '#f8e9e7', '#97281c', 'pause-circle'],
        'flagged' => ['Flagged', '#fdf1e3', '#8f4d06', 'flag'],
        'active' => ['Active', '#e7f4ed', '#22603f', 'eye'],
        'inactive' => ['Hidden', '#f4eef0', '#6b6165', 'eye-slash'],
        'blocked' => ['Blocked', '#f8e9e7', '#97281c', 'slash-circle'],
        'funding' => ['Collecting', '#fbeff1', '#8a2539', 'people'],
        'completed' => ['Completed', '#e7f4ed', '#22603f', 'gift'],
        default => [ucfirst(str_replace('_', ' ', $status)), '#f4eef0', '#6b6165', 'circle'],
    };
@endphp
<span {{ $attributes->merge(['class' => 'status-badge']) }} style="background:{{ $bg }};color:{{ $fg }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ __($label) }}</span>
