<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Khata-cha') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script>
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                Livewire.dispatch('open-global-search');
            }
        });
    </script>
</head>
<body class="h-full flex flex-col">
    <script>try{document.title += ' · JS-ON';}catch(e){}</script>
    <livewire:layout.app-layout>{{ $slot }}</livewire:layout.app-layout>
    @livewireScriptConfig
</body>
</html>