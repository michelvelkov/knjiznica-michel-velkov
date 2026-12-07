@extends('layouts.app')

@section('title', 'Avtorji')

@section('content')
    <div class="page-heading">
        <h1>Avtorji</h1>
        <a href="{{ route('authors.create') }}" role="button">Nov avtor</a>
    </div>

    <div class="panel table-panel">
        <div class="catalog-summary"><span>Avtorjev v katalogu <strong>{{ $authors->count() }}</strong></span></div>
        <table class="catalog-table" aria-label="Seznam avtorjev">
            <thead>
                <tr>
                    <th scope="col">Avtor</th>
                    <th scope="col" class="wide-column">Letnica rojstva</th>
                    <th scope="col" class="number">Knjige</th>
                    <th scope="col">Aktiven</th>
                    <th scope="col"><span class="sr-only">Dejanja</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse($authors as $author)
                    <tr>
                        <th scope="row"><a href="{{ route('authors.show', $author) }}">{{ $author->first_name }} {{ $author->last_name }}</a></th>
                        <td class="wide-column">{{ $author->birth_year ?? '—' }}</td>
                        <td class="number">{{ $author->books_count }}</td>
                        <td><span @class(['status', 'available' => $author->is_active])>{{ $author->is_active ? 'Da' : 'Ne' }}</span></td>
                        <td class="row-action"><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">V katalogu še ni avtorjev.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
