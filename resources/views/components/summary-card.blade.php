@props(['tone' => 'lavender', 'icon' => 'mortarboard', 'label' => '', 'value' => '', 'detail' => ''])

<div class="summary-card summary-card--{{ $tone }}">
    <div class="metric-heading">
        <span class="metric-icon"><i class="bi bi-{{ $icon }}"></i></span>
        <span class="metric-label">{{ $label }}</span>
    </div>
    <div class="metric-value">{{ $value }}</div>
    <div class="metric-detail">{{ $detail }}</div>
</div>
