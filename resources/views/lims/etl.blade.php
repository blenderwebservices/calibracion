<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Asistente ETL BD1 & BD2 — Enjoy Safety LIMS</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/etl.jsx'])
</head>
<body class="bg-slate-950 text-slate-100 antialiased">
    <div id="lims-etl-root"></div>
    <script>
        window.__ETL_DB_STATS__ = @json($dbStats);
        window.__ETL_REAL_CATALOGS__ = @json($realExcelCatalogs ?? null);
        window.__ETL_REAL_FILENAME__ = @json($realExcelName ?? null);
    </script>
</body>
</html>
