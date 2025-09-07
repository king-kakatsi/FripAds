<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'price',
        'description',
        'color',
        'location',
        'category_id',
        'picture',
        'rate',
        'author_id'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'picture' => 'array'
        ];
    }


    /*

    // Filter by author
    public function ScopeAuthor($query, $categoryId){
        if (!empty($categoryId)){
            return $query->where('author_id', Auth::user()->id);
        }
        return $query;
    }

    // Filter by category
    public function ScopeCategory($query, $categoryId){
        if (!empty($categoryId)){
            return $query->where('category_id', $categoryId);
        }
        return $query;
    }


    // Filter by min price
    public function ScopePriceMin($query, $min){
        if (!empty($min)){
            return $query->where('price', '>=', $min);
        }
        return $query;
    }


    // Filter by max price
    public function ScopePriceMax($query, $max){
        if (!empty($max)){
            return $query->where('price', '<=', $max);
        }
        return $query;
    }


    // Filter by location
    public function ScopeLocation($query, $location){
        if (!empty($location)){
            return $query->where('location', $location);
        }
        return $query;
    }

    */


    public function category()
    {
        return $this->belongsTo(Category::class);
    }



    public function author()
    {
        return $this->belongsTo(User::class);
    }
}

