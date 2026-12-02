<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Enjoy Safety | LIMS Metrología — Folio {{ $initialData['order']['folio'] ?? '' }}</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/workbench.jsx'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div id="lims-workbench-root"></div>
    <script>
        window.__LIMS_INITIAL_DATA__ = @json($initialData);
        window.__LIMS_INITIAL_TAB__ = @json($initialTab);
    </script>
</body>
</html>
