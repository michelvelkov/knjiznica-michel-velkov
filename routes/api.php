<?php

use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('books', BookController::class)
    ->only(['index', 'show', 'store'])
    ->names('api.books');

Route::apiResource('authors', AuthorController::class)
    ->only(['index', 'show'])
    ->names('api.authors');

Route::get('/authors/{author}/books', [AuthorController::class, 'books'])->name('api.authors.books');
