@props([
    'attribute' => null,
    'value' => null,
    'link' => null,
    'new' => false,
])

@php
    $component = 'audits-ui::attribute.' . str()->of($attribute->phpType)->kebab();
@endphp

@if (!$attribute->hidden)
    <span
        @class([
            'whitespace-nowrap text-sm text-gray-500',
            'text-green-500' => $new,
        ])
    >
        @if ($link)
            <a class="text-blue-500" href="{{ $link }}">
        @endif

            @if ($attribute->phpType)
                <x-dynamic-component :component="$component" :value="$value" />
            @else
                @if (is_string($value))
                    <span class="break-words">{{ $value }}</span>
                @else
                    <span>?</span>
                @endif
            @endif

        @if ($link)
            </a>
        @endif
    </span>
@else
    <small class="italic">{{ __('(hidden)') }}</small>
@endif
