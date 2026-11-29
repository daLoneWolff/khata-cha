<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Account Management System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script>try { if (localStorage.getItem('khata-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}</script>
</head>
<body class="h-full">
    <div class="min-h-full bg-bg flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo.webp') }}" alt="Account Management System logo" class="h-14 w-auto mx-auto rounded-xl">
                <h2 class="mt-3 text-lg font-semibold text-text-primary">{{ config('app.name', 'Account Management System') }}</h2>
            </div>
            {{ $slot }}
        </div>
    </div>

    @livewireScriptConfig
</body>
</html>
