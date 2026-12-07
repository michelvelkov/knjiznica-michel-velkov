@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')
    <a class="back-link" href="{{ route('authors.index') }}">← Vsi avtorji</a>
    <h1>Nov avtor</h1>
    <form class="panel form-panel detail-panel" method="post" action="{{ route('authors.store') }}" novalidate>
        @csrf
        @include('authors._form')
        <div class="page-actions form-actions">
            <button type="submit">Dodaj avtorja</button>
            <a href="{{ route('authors.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
