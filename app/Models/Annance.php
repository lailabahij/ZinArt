<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annance extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'price',
        'user_id',
        'category_id'
    ];

    /**
     * L'utilisateur créateur de l'annonce
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Les utilisateurs qui ont mis cette annonce en favoris
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
