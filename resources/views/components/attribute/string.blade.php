@props([
    'value' => null,
])

<span>
    @if (!is_array($value))
        {{ Str::limit($value, $limit = 50, $end = ' ...') }}
    @endif
</span>
