@extends('layouts.app')

@section('title', 'Uredi knjigo')

@section('content')
    <a class="back-link" href="{{ route('books.index') }}">← Vse knjige</a>
    <h1>Uredi knjigo</h1>
    <form class="panel form-panel detail-panel" method="post" action="{{ route('books.update', $book) }}" novalidate>
        @csrf
        @method('PUT')
        @include('books._form')
        <div class="page-actions form-actions">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('books.show', $book) }}">Prekliči</a>
        </div>
    </form>
@endsection
