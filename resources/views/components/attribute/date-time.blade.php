@props([
    'value' => null,
])

@if ($value instanceof \Illuminate\Support\Carbon || $value instanceof \Carbon\CarbonInterface)
    <span>{{ $value->format('d M Y - H:i') }}</span>
@else
    <span>{{ $value }}</span>
@endif
