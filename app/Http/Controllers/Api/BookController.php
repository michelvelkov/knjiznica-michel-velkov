<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request): Collection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'size:2'],
        ]);

        $search = $filters['search'] ?? '';

        return Book::with('author')
            ->when($search !== '', fn ($books) => $books->whereLike('title', '%'.$search.'%'))
            ->when($filters['language'] ?? null, fn ($books, $language) => $books->where('language', $language))
            ->orderBy('title')
            ->orderBy('id')
            ->get();
    }

    public function show(Book $book): Book
    {
        return $book->load('author');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'author_id' => ['bail', 'required', 'integer', Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'isbn' => ['bail', 'required', 'digits:13', Rule::unique('books', 'isbn')],
            'pages' => ['required', 'integer', 'between:1,2147483647'],
            'language' => ['sometimes', 'required', 'string', 'size:2'],
            'published_at' => ['nullable', 'date', 'after_or_equal:1000-01-01'],
        ]);

        $book = Book::create($data)->refresh()->load('author');

        return response()->json($book, 201);
    }
}
