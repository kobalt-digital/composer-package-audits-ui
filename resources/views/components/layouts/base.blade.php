<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap">

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- @vite('resources/css/audit.css') --}}

    <style>
        html,
        body {
            font-family: 'Open Sans', sans-serif;
        }

        .container {
            max-width: 1280px !important;
        }

        table tr th {
            white-space: nowrap;
        }
    </style>
</head>

<body class="bg-[#f7fafc] antialiased">
    <header class="py-4 mb-4 border-b">
        <div class="container px-4 mx-auto">
            <a href="{{ route('audits-ui.index') }}">
                <h1 class="text-3xl text-gray-400">{{ __('Audits') }} {{ __('-') }} {{ config('app.name', 'Laravel') }}</h1>
            </a>
        </div>
    </header>

    <div class="container px-4 mx-auto">
        <div class="grid grid-cols-6 gap-8">
            <div class="col-span-1">
                <ul>
                    @foreach ($models as $model)
                        <li>
                            <a href="{{ route('audits-ui.model.index', $model->slug) }}"    
                                @class([
                                    'block w-full py-2 font-semibold text-gray-500 hover:text-gray-800',
                                    '!text-[#f24725]' => optional($current)->slug == $model->slug,
                                ])
                            >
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
</body>
</html>