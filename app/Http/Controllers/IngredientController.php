<?php 

namespace App\Http\Controllers;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IngredientController extends Controller{

    //Agregar un nuevo ingrediente a una receta
    public function store(Request $request, $recipeId)
    {
        $recipe =  Recipe::findOrFail($recipeId);

        $ingredient = $recipe->ingredients()->create($request->only([
            'name',
            'quantity',
            'unit'
        ]));

        return response()->json($ingredient, Response::HTTP_CREATED);
    }
}