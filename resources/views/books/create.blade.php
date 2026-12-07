@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <a class="back-link" href="{{ route('books.index') }}">← Vse knjige</a>
    <h1>Nova knjiga</h1>
    <form class="panel form-panel detail-panel" method="post" action="{{ route('books.store') }}" novalidate>
        @csrf
        @include('books._form')
        <div class="page-actions form-actions">
            <button type="submit">Dodaj knjigo</button>
            <a href="{{ route('books.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
