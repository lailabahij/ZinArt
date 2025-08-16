<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    protected $fillable = ['title', 'image'];

    public function products()
{
    return $this->hasMany(Product::class);
}

    public function annances()
    {
        return $this->hasMany(Annance::class);
    }
}

