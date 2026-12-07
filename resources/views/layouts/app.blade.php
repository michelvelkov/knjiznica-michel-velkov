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
    <header class="site-header">
        <nav class="container site-nav" aria-label="Glavna navigacija">
            <a class="brand" href="{{ route('books.index') }}">Knjižnica</a>
            <ul>
                <li><a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="true" @endif>Knjige</a></li>
                <li><a href="{{ route('authors.index') }}" @if(request()->routeIs('authors.*')) aria-current="true" @endif>Avtorji</a></li>
            </ul>
        </nav>
    </header>
    <main class="container page">
        @if(session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
