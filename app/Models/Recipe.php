<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'description'
    ];

    //Una receta tiene muchos procedimientos 
    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }

    //Una receta tiene muchos procedimientos
    public function procedures()
    {
        return $this->hasMany(Procedure::class);
    }
}
