<?php

namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProcedureController extends Controller
{
    //Agregar un nuevo producto con sus pasos a receta
    public function store(Request $request, $recipeId)
    {
        $recipe = Recipe::findOrFail($recipeId);

        $procedure = $recipe->procedures()->create($request->only([
            'step_number',
            'description'
        ]));
        return response()->json($procedure, Response::HTTP_CREATED);
    }
}

