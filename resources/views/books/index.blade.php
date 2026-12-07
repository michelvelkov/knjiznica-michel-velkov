@extends('layouts.app')

@section('title', 'Knjige')

@section('content')
    <div class="page-heading">
        <h1>Knjige</h1>
        <a href="{{ route('books.create') }}" role="button">Nova knjiga</a>
    </div>

    <div class="catalog-layout">
        <aside class="panel catalog-filters" aria-labelledby="book-filters">
            <h2 id="book-filters">Filtri</h2>
            <form class="catalog-search" method="get" action="{{ route('books.index') }}" aria-label="Iskanje knjig">
                <div class="search-input">
                    <label for="search">Iskanje po naslovu</label>
                    <input id="search" type="search" name="search" value="{{ $search }}">
                </div>
                <label class="catalog-available">
                    <input type="checkbox" name="na_voljo" value="1" @checked($availableOnly)>
                    Samo na voljo
                </label>
                <div class="filter-actions">
                    <button type="submit">Poišči</button>
                    @if($filters !== [])
                        <a href="{{ route('books.index') }}">Počisti</a>
                    @endif
                </div>
            </form>
        </aside>

        <div class="panel table-panel">
            <div class="catalog-summary">
                <span>{{ $filters === [] ? 'Knjig v katalogu' : 'Zadetkov' }} <strong>{{ $books->total() }}</strong></span>
                @if($books->hasPages() && $books->count() > 0)
                    <span>Prikaz {{ $books->firstItem() }}–{{ $books->lastItem() }}</span>
                @endif
            </div>

            <table class="catalog-table" aria-label="Seznam knjig">
                <thead>
                    <tr>
                        <th scope="col">Naslov</th>
                        <th scope="col" class="wide-column">Avtor</th>
                        <th scope="col" class="wide-column">Jezik</th>
                        <th scope="col" class="wide-column number">Strani</th>
                        <th scope="col" class="wide-column number">Izvodi</th>
                        <th scope="col">Na voljo</th>
                        <th scope="col"><span class="sr-only">Dejanja</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        @php($authorName = $book->author ? $book->author->first_name.' '.$book->author->last_name : 'Avtor izbrisan')
                        <tr>
                            <th scope="row">
                                <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                                <small class="mobile-author">{{ $authorName }}</small>
                            </th>
                            <td class="wide-column">{{ $authorName }}</td>
                            <td class="wide-column">{{ ucfirst($book->languageName()) }}</td>
                            <td class="wide-column number">{{ $book->pages }}</td>
                            <td class="wide-column number">{{ $book->copies }}</td>
                            <td>
                                <span @class(['status', 'available' => $book->is_available])>{{ $book->is_available ? 'Da' : 'Ne' }}</span>
                            </td>
                            <td class="row-action"><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                {{ $filters === [] ? 'V katalogu še ni knjig.' : 'Nobena knjiga ne ustreza izbranim filtrom.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($books->hasPages())
                <nav class="catalog-pages" aria-label="Strani kataloga">
                    <span>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</span>
                    <div>
                        @if($books->previousPageUrl())
                            <a href="{{ $books->previousPageUrl() }}" rel="prev">Prejšnja</a>
                        @endif
                        @if($books->nextPageUrl())
                            <a href="{{ $books->nextPageUrl() }}" rel="next">Naslednja</a>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </div>
@endsection
