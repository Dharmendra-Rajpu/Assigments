<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'author',
        'cover_image',
        'price',
        'published_date',
        '_deleted',
    ];


    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = ['_deleted'];

    /**
     * Scope: only non-deleted books.
     */
    public function scopeActive($query)
    {
        return $query->where('_deleted', 0);
    }

    /**
     * Scope: search by title or author.
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                  ->orWhere('author', 'LIKE', "%{$keyword}%");
            });
        }

        return $query;
    }
}
