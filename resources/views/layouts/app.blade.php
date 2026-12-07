<!doctype html>
<html lang="sl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica') · Knjižnica</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('knjiznica.css') }}">
</head>
<body>
    <a class="skip-link" href="#vsebina">Preskoči na vsebino</a>
    <header class="site-header">
        <nav class="site-nav" aria-label="Glavna navigacija">
            <a class="brand" href="{{ route('books.index') }}">
                <span class="brand-mark" aria-hidden="true"></span>
                Knjižnica
            </a>
            <ul>
                <li><a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="true" @endif>Knjige</a></li>
                <li><a href="{{ route('authors.index') }}" @if(request()->routeIs('authors.*')) aria-current="true" @endif>Avtorji</a></li>
            </ul>
        </nav>
    </header>
    <main id="vsebina" class="page" tabindex="-1">
        @if(session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
