{{-- The shift description above the tables. Needs: $shiftSummary --}}
@if (! empty($shiftSummary))
    <div class="shift-summary">
        @foreach ($shiftSummary as $shift)
            <div class="shift-chip shift-chip--{{ $shift['code'] }}">
                <strong>{{ $shift['label'] }} shift ({{ $shift['code'] }})</strong>
                <span>Classes: {{ implode(', ', $shift['classes']) }}</span>
                <span>{{ $shift['count'] }} {{ $shift['count'] === 1 ? 'student' : 'students' }}</span>
            </div>
        @endforeach
    </div>
@endif
