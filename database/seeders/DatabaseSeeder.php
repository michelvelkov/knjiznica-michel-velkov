<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $categories = [];
            foreach ([
                'pripovednistvo' => 'Pripovedništvo',
                'potopisi' => 'Potopisi',
                'bajke' => 'Bajke in pripovedke',
                'esejistika' => 'Esejistika',
            ] as $slug => $name) {
                $category = Category::withTrashed()->firstOrCreate(['slug' => $slug], ['name' => $name]);
                $categories[$slug] = $category->trashed() ? null : $category->id;
            }

            $authors = [];
            foreach ([
                ['Zofka', 'Kveder', 1878, 'Pisateljica, novinarka in urednica.'],
                ['Fran', 'Levstik', 1831, 'Pisatelj, pesnik in literarni kritik.'],
                ['Pavlina', 'Pajk', 1854, 'Pisateljica in pesnica.'],
                ['Janez', 'Trdina', 1830, 'Pisatelj in zbiralec ljudskega izročila.'],
                ['Mary', 'Shelley', 1797, 'Angleška romanopiska.'],
            ] as [$firstName, $lastName, $birthYear, $bio]) {
                $authors[$lastName] = Author::withTrashed()->firstOrCreate([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'birth_year' => $birthYear,
                ], ['bio' => $bio]);
            }

            // Številke ISBN, obseg in zaloga predstavljajo vzorčne izvode.
            foreach ([
                1 => ['Kveder', 'Misterij žene', 'pripovednistvo', 132, 3],
                2 => ['Kveder', 'Njeno življenje', 'pripovednistvo', 214, 2],
                3 => ['Kveder', 'Nada', 'pripovednistvo', 168, 1, ['is_available' => false]],
                4 => ['Levstik', 'Martin Krpan z Vrha', 'pripovednistvo', 64, 5],
                5 => ['Levstik', 'Popotovanje iz Litije do Čateža', 'potopisi', 104, 3],
                6 => ['Levstik', 'Napake slovenskega pisanja', 'esejistika', 80, 2],
                7 => ['Pajk', 'Arabela', 'pripovednistvo', 246, 2],
                8 => ['Pajk', 'Roka in srce', 'pripovednistvo', 112, 3],
                9 => ['Pajk', 'Odlomki iz ženskega dnevnika', 'pripovednistvo', 96, 1, ['is_available' => false]],
                10 => ['Trdina', 'Bajke in povesti o Gorjancih', 'bajke', 208, 4],
                11 => ['Trdina', 'Vinska modrost', 'bajke', 40, 2],
                12 => ['Trdina', 'Dolenjci', 'esejistika', 144, 2],
                13 => ['Shelley', 'Frankenstein', 'pripovednistvo', 252, 2, ['language' => 'en', 'subtitle' => 'The Modern Prometheus']],
            ] as $number => $record) {
                [$lastName, $title, $category, $pages, $copies] = $record;
                $author = $authors[$lastName];

                if (! $author->trashed()) {
                    Book::withTrashed()->firstOrCreate(['isbn' => sprintf('%013d', $number)], [
                        'author_id' => $author->id,
                        'category_id' => $categories[$category],
                        'title' => $title,
                        'pages' => $pages,
                        'copies' => $copies,
                        ...($record[5] ?? []),
                    ]);
                }
            }
        });
    }
}
