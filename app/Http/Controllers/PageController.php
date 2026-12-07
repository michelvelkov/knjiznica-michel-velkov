<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about(): string
    {
        return 'Knjižnica – katalog avtorjev in knjig za izposojo.';
    }

    public function greet(string $ime): string
    {
        return 'Pozdravljen, '.e($ime).'!';
    }

    public function info(): array
    {
        return [
            'aplikacija' => 'Knjižnica',
            'laravel' => app()->version(),
            'cas' => now()->toDateTimeString(),
        ];
    }
}
