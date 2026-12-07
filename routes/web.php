<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books');

Route::get('/pozdrav', function () {
    return 'Pozdrav iz moje Laravel aplikacije!';
});

Route::get('/pozdrav/{ime}', [PageController::class, 'greet']);
Route::get('/o-nas', [PageController::class, 'about']);
Route::get('/info', [PageController::class, 'info']);

Route::get('/ime', function () {
    return 'Michel Velkov';
});

Route::get('/fakulteta', function () {
    return 'Alma Mater Europaea';
});

Route::get('/predmet', function () {
    return 'Spletne tehnologije';
});

Route::get('/leto', function () {
    return (string) now()->year;
});

Route::get('/sestej/{a}/{b}', function (string $a, string $b) {
    $prvo = (int) $a;
    $drugo = (int) $b;

    return "$prvo + $drugo = " . ($prvo + $drugo);
})->where(['a' => '-?[0-9]+', 'b' => '-?[0-9]+']);

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
