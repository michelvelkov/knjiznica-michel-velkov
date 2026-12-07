@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <a class="back-link" href="{{ route('books.index') }}">← Vse knjige</a>
    <div class="page-heading">
        <div>
            <h1>{{ $book->title }}</h1>
            @if($book->subtitle)
                <p class="subtitle">{{ $book->subtitle }}</p>
            @endif
        </div>
        <div class="page-actions">
            <a href="{{ route('books.edit', $book) }}" role="button">Uredi</a>
            <form method="post" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Izbrišem knjigo iz kataloga?')">
                @csrf
                @method('DELETE')
                <button class="outline danger" type="submit">Izbriši</button>
            </form>
        </div>
    </div>

    <div class="details-grid book-details-grid">
        <section class="panel detail-panel" aria-labelledby="book-details">
            <h2 id="book-details">Podatki o knjigi</h2>
            <dl class="facts">
                <dt>Avtor</dt>
                <dd>
                    @if($book->author)
                        <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
                    @else
                        Avtor izbrisan
                    @endif
                </dd>
                <dt>Kategorija</dt><dd>{{ $book->category?->name ?? '—' }}</dd>
                <dt>ISBN</dt><dd>{{ $book->isbn }}</dd>
                <dt>Jezik</dt><dd>{{ ucfirst($book->languageName()) }}</dd>
                <dt>Število strani</dt><dd>{{ $book->pages }}</dd>
                <dt>Datum izida</dt><dd>{{ $book->published_at?->format('j. n. Y \\o\\b H:i') ?? '—' }}</dd>
            </dl>
        </section>
        <section class="panel detail-panel" aria-labelledby="loan-details">
            <h2 id="loan-details">Izposoja</h2>
            <dl class="facts">
                <dt>Število izvodov</dt><dd>{{ $book->copies }}</dd>
                <dt>Na voljo</dt>
                <dd><span @class(['status', 'available' => $book->is_available])>{{ $book->is_available ? 'Da' : 'Ne' }}</span></dd>
            </dl>
        </section>
    </div>
@endsection
