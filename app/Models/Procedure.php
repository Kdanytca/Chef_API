<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    protected $fillable = [
        'recipe_id',
        'step_number',
        'description'
    ];

    //Un procedimiento pertenece a una receta
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}