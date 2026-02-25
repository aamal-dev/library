<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $fillable = [
        'ISBN',
        'title',
        'price',
        'mortgage',
        'pages',
        'borrow_duration',
        'total_copies',
        'stock',
        'authorship_date',
        'cover',
        'category_id'
    ];

    //  protected $guraded = [];


    function category()
    {
        return $this->belongsTo(Category::class);
    }
    function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    public function scopeSearch($query, array $filters = [])
    {
        return $query
            ->when(
                $filters['title'] ?? null,
                fn($q, $title) =>
                $q->where('title', 'like', "%{$title}%")
            )
            ->when(
                $filters['category_id'] ?? null,
                fn($q, $categoryId) =>
                $q->where('category_id', $categoryId)
            )
            ->when(
                $filters['author_id'] ?? null,
                fn($q, $authorId) =>
                $q->whereHas(
                    'authors',
                    fn($sub) =>
                    $sub->where('id', $authorId)
                )
            );
    }

    public function rating()
    {
        return $this->belongsToMany(Customer::class, 'ratings')
            ->withPivot('rate')
            ->withTimestamps();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
