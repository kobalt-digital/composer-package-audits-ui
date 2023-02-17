@props([
    'value' => null,
])

@if ($value instanceof \Illuminate\Support\Carbon)
  <span>{{ $value->diffForHumans() }}</span>
@else
  <span>{{ $value }}</span>
@endif
