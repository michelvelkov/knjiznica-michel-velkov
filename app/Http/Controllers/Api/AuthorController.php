<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Database\Eloquent\Collection;

class AuthorController extends Controller
{
    public function index(): Collection
    {
        return Author::withCount('books')->orderBy('last_name')->orderBy('first_name')->get();
    }

    public function show(Author $author): Author
    {
        return $author->load('books');
    }

    public function books(Author $author): Collection
    {
        return $author->books()->orderBy('title')->get();
    }
}
