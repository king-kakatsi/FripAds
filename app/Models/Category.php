<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    protected $fillable = [
        'name',
        'description',
        // 'child_id'
    ];


    public function products()
    {
        return $this->hasMany(Product::class);
    }


    // public function child(){
    //     return $this->hasMany(Category::class, 'parent_id');
    // }
}
