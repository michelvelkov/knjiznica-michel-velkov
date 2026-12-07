<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->query('search');
        $search = is_string($query) ? mb_substr(trim($query), 0, 255) : '';
        $availableOnly = $request->boolean('na_voljo');
        $filters = $search !== '' ? ['search' => $search] : [];
        if ($availableOnly) {
            $filters['na_voljo'] = 1;
        }

        // Avtorje knjig na trenutni strani naložimo z eno skupno poizvedbo.
        $books = Book::with('author')
            ->when($search !== '', fn ($books) => $books->whereLike('title', '%'.$search.'%'))
            ->when($availableOnly, fn ($books) => $books->where('is_available', true))
            ->orderBy('title')
            ->orderBy('id')
            ->paginate(10)
            ->appends($filters);

        return view('books.index', compact('books', 'search', 'availableOnly', 'filters'));
    }

    public function create(): View
    {
        return $this->form('books.create', new Book([
            'language' => 'sl',
            'copies' => 1,
            'is_available' => true,
        ]));
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $book = Book::create($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Knjiga je dodana.');
    }

    public function show(Book $book): View
    {
        $book->load(['author', 'category']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        return $this->form('books.edit', $book);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Knjiga je izbrisana.');
    }

    private function form(string $view, Book $book): View
    {
        $authors = Author::orderBy('last_name')->orderBy('first_name')->get();
        $categories = Category::withTrashed()
            ->where('is_visible', true)
            ->whereNull('deleted_at')
            ->orWhere('id', $book->category_id)
            ->orderBy('name')
            ->get();

        $languages = Book::LANGUAGES;
        if ($book->exists && ! isset($languages[$book->language])) {
            $languages[$book->language] = $book->language;
        }

        return view($view, compact('book', 'authors', 'categories', 'languages'));
    }
}
