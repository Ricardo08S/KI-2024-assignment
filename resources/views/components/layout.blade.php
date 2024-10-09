<!DOCTYPE html>
<html class="h-full bg-gray-100" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css','resources/js/app.js'])
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <title>Information Security D Abisun</title>

    </head>
    <body class="flex flex-col min-h-screen">
    <x-navbar></x-navbar>
    <div class="flex-grow">
        <main>
            <div class="mx-auto max-w-full">
                {{ $slot }}
            </div>
        </main>
    </div>
    <x-footer></x-footer>
    </body>
</html>
