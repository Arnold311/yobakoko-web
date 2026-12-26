<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'YOBAKOKO') — Patrimoine Culturel Ndab</title>
    <meta name="description" content="@yield('description', 'Explorez et preservez le patrimoine culturel Ndab du departement du Nde, Ouest Cameroun. Decouvrez les noms de gratitude, les lignees et les traditions Medumba.')">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%231B3A5C'/><text x='16' y='23' font-family='serif' font-size='22' font-weight='bold' fill='%23C8A951' text-anchor='middle'>Y</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">

    @stack('head')
</head>
<body class="min-h-screen bg-surface text-on-surface antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-100 focus:px-4 focus:py-2 focus:bg-primary focus:text-on-primary focus:rounded-xl focus:text-sm focus:font-semibold">Aller au contenu principal</a>
    @hasSection('raw')
        @yield('raw')
    @else
        <header>
            @include('components.navbar')
        </header>

        <main id="main-content">
            @yield('content')
        </main>

        @hasSection('no-footer')
        @else
            <footer>
                @include('components.footer')
            </footer>
        @endif
    @endif

    @stack('scripts')
</body>
</html>
