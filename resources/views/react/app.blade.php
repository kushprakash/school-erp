<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $initialSite['settings']['meta_title'] ?? 'Enexa ERP — Complete Cloud School ERP Software' }}</title>
    <meta name="description" content="{{ $initialSite['settings']['meta_description'] ?? '' }}">
    <meta name="keywords" content="{{ $initialSite['settings']['meta_keywords'] ?? '' }}">
    @if(!empty($initialSite['settings']['favicon_url']))
        <link rel="icon" href="{{ $initialSite['settings']['favicon_url'] }}">
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin-modern.css') }}?v={{ filemtime(public_path('assets/css/admin-modern.css')) }}" rel="stylesheet">
    <script>
        window.__INITIAL_SITE__ = @json($initialSite ?? null);
    </script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="react-root"></div>
</body>
</html>
