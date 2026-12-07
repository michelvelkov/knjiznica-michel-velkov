<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    public const LANGUAGES = [
        'sl' => 'slovenščina',
        'hr' => 'hrvaščina',
        'en' => 'angleščina',
        'de' => 'nemščina',
        'it' => 'italijanščina',
    ];

    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'subtitle',
        'isbn',
        'language',
        'pages',
        'copies',
        'is_available',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'pages' => 'integer',
            'copies' => 'integer',
            'is_available' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function languageName(): string
    {
        return self::LANGUAGES[$this->language] ?? $this->language;
    }
}
