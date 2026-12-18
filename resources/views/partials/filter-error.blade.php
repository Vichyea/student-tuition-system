{{-- Shown when the chosen department does not belong to the chosen faculty. --}}
@if (! empty($filterError ?? null))
    <div class="flash flash--error">
        <i class="bi bi-exclamation-triangle"></i>
        {{ $filterError }}
        <a class="action-link" href="{{ url()->current() }}">Clear filters</a>
    </div>
@endif
