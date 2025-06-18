@props([
    'value' => null,
])

@if ($value instanceof \Illuminate\Support\Carbon)
  <span>{{ $value->format('d M Y - H:i') }}</span>
@else
  <span>{{ $value }}</span>
@endif
