{{-- Keeps the current filters when a POST form is submitted. Needs: $filters --}}
@foreach (['faculty', 'department', 'year', 'class'] as $key)
    @if (! empty($filters[$key]))
        <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
    @endif
@endforeach
