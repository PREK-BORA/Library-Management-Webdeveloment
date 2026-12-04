<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $primaryKey = 'book_id';

    protected $fillable = [
        'title', 'author', 'isbn', 'publication_year', 'available_copies', 'category', 'shelf',
    ];

    protected function casts(): array
    {
        return ['publication_year' => 'integer', 'available_copies' => 'integer'];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
