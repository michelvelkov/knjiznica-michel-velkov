@extends('layouts.app')

@section('title', $author->first_name.' '.$author->last_name)

@section('content')
    <a class="back-link" href="{{ route('authors.index') }}">← Vsi avtorji</a>
    <div class="page-heading">
        <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>
        <div class="page-actions">
            <a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a>
            <form method="post" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Izbrišem avtorja iz kataloga?')">
                @csrf
                @method('DELETE')
                <button class="outline danger" type="submit">Izbriši</button>
            </form>
        </div>
    </div>

    <div class="details-grid">
        <section class="panel detail-panel" aria-labelledby="author-details">
            <h2 id="author-details">Podatki o avtorju</h2>
            <dl class="facts">
                <dt>Letnica rojstva</dt><dd>{{ $author->birth_year ?? '—' }}</dd>
                <dt>E-naslov</dt><dd>{{ $author->email ?? '—' }}</dd>
                <dt>Aktiven v katalogu</dt><dd>{{ $author->is_active ? 'Da' : 'Ne' }}</dd>
            </dl>
            @if($author->bio)
                <hr>
                <h2>Življenjepis</h2>
                <p class="biography">{{ $author->bio }}</p>
            @endif
        </section>

        <section class="panel detail-panel" aria-labelledby="author-books">
            <h2 id="author-books">Knjige avtorja</h2>
            <ul class="plain-list">
                @forelse($author->books as $book)
                    <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
                @empty
                    <li>Za tega avtorja še ni knjig.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
