<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <title>{{ $title ?? 'Page Title' }}</title>
    </head>
    <body class="bg-gray-100 flex flex-col min-h-screen">
        <header>
            {{-- <livewire:topBar /> --}}
            <x-topMenu />
        </header>
        <div class="flex flex-1">
            <side>
                <x-sideMenu />
            </side>
            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
