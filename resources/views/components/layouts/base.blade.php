<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- @vite('resources/css/audit.css') --}}

    <style>
        table tr th {
            white-space: nowrap;
        }
    </style>

    @livewireStyles
</head>

<body class="bg-gray-100 antialiased">
    <div class="container mx-auto">
        <header class="py-4 border-b border-gray-300 mb-4">
            <a href="{{ route('audits-ui.index') }}">
                <h1 class="text-3xl">{{ __('Laravel Audits') }} {{ __('-') }} {{ config('app.name', 'Laravel') }}</h1>
            </a>
        </header>

        <div class="grid grid-cols-6 gap-8">
            <div class="col-span-1">
                <ul class="space-y-2">
                    @foreach ($models as $model)
                        <li
                            @class([
                                'hover:bg-gray-300 transition rounded-xl',
                                'bg-gray-100' => optional($current)->slug === $model->slug,
                            ])
                        >
                            <a class="block w-full px-3 py-2" href="{{ route('audits-ui.model.index', $model->slug) }}">
                                {{ $model->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-span-5">
                {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>