<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stagiare extends Model
{
    protected $fillable=['titre','date','description'];
    //1-one to one:hasOne -belongsTo
    //1-Model user
    // use app/Models/Profile
    //profile->belongsTo->user
    public function profile(){
        $this->belongsTo(Profile::class);
    }
//Model Profile
// use app/Mo
//user->hasOne->profile
public function user(){
    $this->hasOne(User::class);
}
    //2-one to Many:hasMany - belongsTo
//story->hasMany->comentaire
//comentaire->belongsTo->story
    //3- Many to Many:belongsToMany - belongsToMany
    //table pivot
    
}
