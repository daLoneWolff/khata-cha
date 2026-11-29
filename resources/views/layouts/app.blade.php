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

    <script>
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                const input = document.getElementById('global-search-input');
                if (input) input.focus();
            }
        });

        function downloadTableCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            if (!table) return;
            const rows = Array.from(table.querySelectorAll('tr'));
            const csv = rows.map((row) =>
                Array.from(row.querySelectorAll('th, td'))
                    .map((cell) => '"' + cell.innerText.replace(/"/g, '""') + '"')
                    .join(',')
            ).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename + '.csv';
            link.click();
            URL.revokeObjectURL(link.href);
        }
    </script>
</head>
<body class="h-full flex flex-col">
    <script>try{document.title += ' · JS-ON';}catch(e){}</script>
    <livewire:layout.app-layout>{{ $slot }}</livewire:layout.app-layout>
    @livewireScriptConfig
</body>
</html>
