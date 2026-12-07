<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $book = $this->route('book');
        $languages = array_keys(Book::LANGUAGES);

        if ($book !== null) {
            $languages[] = $book->language;
        }

        return [
            'author_id' => ['bail', 'required', 'integer', Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'category_id' => [
                'bail', 'nullable', 'integer',
                // Ob urejanju lahko ohranimo že dodeljeno arhivirano kategorijo.
                Rule::when(
                    $book?->category_id === null || $this->integer('category_id') !== (int) $book->category_id,
                    [Rule::exists('categories', 'id')->whereNull('deleted_at')->where('is_visible', true)],
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'isbn' => ['bail', 'required', 'digits:13', Rule::unique('books', 'isbn')->ignore($book)],
            'language' => ['required', Rule::in($languages)],
            'pages' => ['required', 'integer', 'between:1,2147483647'],
            'copies' => ['required', 'integer', 'between:1,255'],
            'is_available' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date', 'after_or_equal:1000-01-01'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_id.exists' => 'Izberi avtorja, ki je še v katalogu.',
            'category_id.exists' => 'Izberi vidno kategorijo.',
            'isbn.unique' => 'Knjiga s tem ISBN-jem že obstaja.',
            'isbn.digits' => 'ISBN mora imeti natanko 13 števk.',
        ];
    }

    public function attributes(): array
    {
        return [
            'author_id' => 'avtor',
            'category_id' => 'kategorija',
            'title' => 'naslov',
            'subtitle' => 'podnaslov',
            'isbn' => 'ISBN',
            'language' => 'jezik',
            'pages' => 'število strani',
            'copies' => 'število izvodov',
            'is_available' => 'na voljo za izposojo',
            'published_at' => 'datum in čas izida',
        ];
    }
}
