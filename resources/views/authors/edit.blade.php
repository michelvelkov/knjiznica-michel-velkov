@extends('layouts.app')

@section('title', 'Uredi avtorja')

@section('content')
    <a class="back-link" href="{{ route('authors.index') }}">← Vsi avtorji</a>
    <h1>Uredi avtorja</h1>
    <form class="panel form-panel detail-panel" method="post" action="{{ route('authors.update', $author) }}" novalidate>
        @csrf
        @method('PUT')
        @include('authors._form')
        <div class="page-actions form-actions">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('authors.show', $author) }}">Prekliči</a>
        </div>
    </form>
@endsection
