<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount('books')->orderBy('last_name')->orderBy('first_name')->get();

        return view('authors.index', compact('authors'));
    }

    public function create(): View
    {
        $author = new Author(['is_active' => true]);

        return view('authors.create', compact('author'));
    }

    public function store(AuthorRequest $request): RedirectResponse
    {
        $author = Author::create($request->validated());

        return redirect()->route('authors.show', $author)->with('success', 'Avtor je dodan.');
    }

    public function show(Author $author): View
    {
        $author->load(['books' => fn ($books) => $books->orderBy('title')]);

        return view('authors.show', compact('author'));
    }

    public function edit(Author $author): View
    {
        return view('authors.edit', compact('author'));
    }

    public function update(AuthorRequest $request, Author $author): RedirectResponse
    {
        $author->update($request->validated());

        return redirect()->route('authors.show', $author)->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Author $author): RedirectResponse
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Avtor je izbrisan.');
    }
}
