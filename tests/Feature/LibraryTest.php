<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    }

    public function test_the_original_routes_still_work(): void
    {
        $this->get('/')->assertRedirect('/books');
        $this->get('/pozdrav')->assertOk()->assertSee('Pozdrav');
        $this->get('/pozdrav/Michel')->assertOk()->assertSee('Pozdravljen, Michel!');
        $this->get('/ime')->assertOk()->assertSee('Michel Velkov');
        $this->get('/fakulteta')->assertOk()->assertSee('Alma Mater Europaea');
        $this->get('/predmet')->assertOk()->assertSee('Spletne tehnologije');
        $this->get('/leto')->assertOk()->assertSee((string) now()->year);
        $this->get('/sestej/3/4')->assertOk()->assertSee('3 + 4 = 7');
        $this->get('/o-nas')->assertOk()->assertSee('Knjižnica');
        $this->get('/info')->assertOk()->assertJsonPath('aplikacija', 'Knjižnica');
    }

    public function test_seed_data_can_be_queried_twice_without_duplicates_and_categories_can_be_removed(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('authors', 5);
        $this->assertDatabaseCount('books', 13);
        $this->assertDatabaseCount('categories', 4);

        $book = Book::where('title', 'Vinska modrost')->firstOrFail();
        $category = $book->category;
        $this->assertTrue($category->books->contains($book));
        $this->assertSame('Trdina', $book->author->last_name);
        $category->forceDelete();
        $this->assertNull($book->refresh()->category_id);
    }

    public function test_the_api_exposes_filters_relations_and_validated_creation(): void
    {
        $this->seed();
        $author = Author::where('last_name', 'Levstik')->firstOrFail();

        $this->getJson('/api/books')->assertOk()->assertJsonCount(13)->assertJsonStructure([['author']]);
        $this->getJson('/api/books?search=Krpan&language=sl')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.author.last_name', 'Levstik');
        $this->getJson('/api/books?language=en')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.title', 'Frankenstein');
        $this->getJson('/api/authors')->assertOk()->assertJsonCount(5);
        $this->getJson("/api/authors/{$author->id}")->assertOk()->assertJsonCount(3, 'books');
        $this->getJson("/api/authors/{$author->id}/books")->assertOk()->assertJsonCount(3);
        $this->get('/api/books/999')->assertNotFound()->assertJsonStructure(['message']);
        $this->getJson('/api/user')->assertUnauthorized();

        $this->postJson('/api/books', ['author_id' => 999, 'title' => '', 'isbn' => '123', 'pages' => 0])
            ->assertUnprocessable()->assertJsonValidationErrors(['author_id', 'title', 'isbn', 'pages']);

        $data = [
            'author_id' => $author->id,
            'title' => 'Tonine pesmi',
            'subtitle' => 'Izbor',
            'isbn' => '0000000000101',
            'pages' => 72,
            'published_at' => '2025-11-18 09:30',
        ];

        $id = $this->postJson('/api/books', $data)
            ->assertCreated()->assertJsonPath('language', 'sl')->assertJsonPath('copies', 1)
            ->assertJsonPath('subtitle', 'Izbor')->assertJsonPath('author.id', $author->id)->json('id');
        $this->assertSame('2025-11-18 09:30', Book::findOrFail($id)->published_at->format('Y-m-d H:i'));
        $this->getJson("/api/books/{$id}")->assertOk()->assertJsonPath('title', 'Tonine pesmi');
        $this->postJson('/api/books', $data)->assertUnprocessable()->assertJsonValidationErrors(['isbn']);
    }

    public function test_an_author_can_be_added_changed_and_archived_from_web_pages(): void
    {
        $this->get(route('authors.create'))->assertOk();

        $data = [
            'first_name' => 'Vzorčna',
            'last_name' => 'Avtorica',
            'email' => 'avtorica@knjiznica.test',
            'birth_year' => 1984,
            'bio' => 'Zapis za katalog: <em>kratke zgodbe</em>.',
            'is_active' => '1',
        ];

        $this->from(route('authors.create'))->post(route('authors.store'), [])
            ->assertRedirect(route('authors.create'))->assertSessionHasErrors(['first_name', 'last_name']);
        $this->post(route('authors.store'), $data)->assertSessionHas('success', 'Avtor je dodan.');

        $author = Author::sole();
        $this->get(route('authors.show', $author))->assertOk()->assertSee($data['bio'])
            ->assertDontSee('<em>kratke zgodbe</em>', false);
        $this->get(route('authors.edit', $author))->assertOk();
        $this->put(route('authors.update', $author), array_replace($data, ['is_active' => '0']))
            ->assertRedirect(route('authors.show', $author));
        $this->assertFalse($author->refresh()->is_active);
        $this->delete(route('authors.destroy', $author))->assertRedirect(route('authors.index'));
        $this->assertSoftDeleted($author);
    }

    public function test_book_pages_paginate_search_validate_and_archive(): void
    {
        $this->seed();

        $this->get(route('books.index'))->assertOk()->assertSee('Stran 1 od 2')->assertSee('Naslednja');
        $this->get(route('books.index', ['page' => 2]))->assertOk()->assertSee('Stran 2 od 2')->assertSee('Prejšnja');
        $this->get(route('books.index', ['search' => 'Krpan']))->assertOk()->assertSee('Martin Krpan')->assertDontSee('Arabela');

        $create = route('books.create');
        $this->get($create)->assertOk();
        $this->from($create)->post(route('books.store'), [])->assertRedirect($create)
            ->assertSessionHasErrors(['author_id', 'title', 'isbn', 'pages']);
        $this->from($create)->post(route('books.store'), ['title' => 'Izbor', 'isbn' => '000000000001', 'pages' => 0, 'copies' => 300])
            ->assertRedirect($create)->assertSessionHasErrors(['isbn' => 'ISBN mora imeti natanko 13 števk.', 'pages', 'copies'])
            ->assertSessionHasInput('title', 'Izbor');

        $author = Author::firstOrFail();
        $data = [
            'author_id' => $author->id,
            'category_id' => Category::firstOrFail()->id,
            'title' => 'Izbor pripovedi',
            'isbn' => '0000000000001',
            'language' => 'sl',
            'pages' => 96,
            'copies' => 3,
            'is_available' => '1',
        ];

        $this->from($create)->post(route('books.store'), $data)->assertRedirect($create)->assertSessionHasErrors('isbn');
        $data['isbn'] = '0000000000201';

        $this->post(route('books.store'), $data)->assertSessionHas('success', 'Knjiga je dodana.');
        $book = Book::where('isbn', $data['isbn'])->firstOrFail();
        $this->get(route('books.edit', $book))->assertOk();
        $this->put(route('books.update', $book), array_replace($data, ['is_available' => '0']))
            ->assertRedirect(route('books.show', $book));
        $this->assertFalse($book->refresh()->is_available);
        $this->get(route('books.show', $book))->assertOk()->assertSee('Izbor pripovedi');
        $this->delete(route('books.destroy', $book))->assertRedirect(route('books.index'));
        $this->assertSoftDeleted($book);
        $this->get(route('books.show', $book))->assertNotFound();
    }

    public function test_availability_filter_combines_with_search_and_stays_on_the_next_page(): void
    {
        $this->seed();

        $this->get(route('books.index', ['na_voljo' => 1]))
            ->assertOk()
            ->assertViewHas('books', function ($books): bool {
                parse_str(parse_url($books->nextPageUrl() ?? '', PHP_URL_QUERY) ?? '', $filters);

                return $books->total() === 11
                    && $books->getCollection()->every(fn (Book $book) => $book->is_available)
                    && ($filters['na_voljo'] ?? null) === '1'
                    && ($filters['page'] ?? null) === '2';
            });

        $this->get(route('books.index', ['na_voljo' => 1, 'page' => 2]))
            ->assertOk()
            ->assertSee('Stran 2 od 2')
            ->assertViewHas('books', fn ($books) => $books->count() === 1 && $books->first()->is_available);

        $this->get(route('books.index', ['search' => 'Nada', 'na_voljo' => 1]))
            ->assertOk()
            ->assertSee('Nobena knjiga ne ustreza izbranim filtrom.')
            ->assertDontSee('>Nada</a>', false);

        $this->get(route('books.index', ['search' => 'Nada']))
            ->assertOk()->assertSee('>Nada</a>', false);
    }

    public function test_editing_a_book_preserves_its_archived_category(): void
    {
        $category = Category::create(['name' => 'Zbirka', 'slug' => 'zbirka']);
        $author = Author::create(['first_name' => 'Vzorčna', 'last_name' => 'Avtorica']);
        $data = [
            'author_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Vzorčna knjiga',
            'isbn' => '0000000000333',
            'language' => 'sl',
            'pages' => 80,
            'copies' => 1,
            'is_available' => true,
        ];
        $book = Book::create($data);
        $category->delete();

        $this->get(route('books.edit', $book))->assertOk()->assertSee('Zbirka (trenutna)');
        $this->put(route('books.update', $book), array_replace($data, ['copies' => 2]))
            ->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('books', ['id' => $book->id, 'category_id' => $category->id, 'copies' => 2]);

        $this->from(route('books.create'))
            ->post(route('books.store'), array_replace($data, ['isbn' => '0000000000444']))
            ->assertSessionHasErrors('category_id');
    }
}
