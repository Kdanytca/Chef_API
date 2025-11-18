<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecipeController extends Controller
{
    //Obtiene todas las recetas con sus procedimientos e ingredientes
    public function index()
    {
        $recipes = Recipe::with(['procedures', 'ingredients'])->get();
        return response()->json($recipes);
    }

    //crear una nueva receta
    public function store(Request $request)
    {
        $recipe = Recipe::create($request->only([
            'title',
            'description'
        ]));

        return response()->json($recipe, Response::HTTP_CREATED);
    }

    //obtener una receta especifica
    public function show($id)
    {
        $recipe = Recipe::with(['procedures', 'ingredients'])->findOrFail($id);
        return response()->json($recipe);
    }

    //actualizar una receta
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->update($request->only([
            'title',
            'description'
        ]));
        return response()->json($recipe);
    }

    //Eliminar una recete
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();

        return response()->json([
            'message' => 'Receta eliminada correctamente'
        ]);
    }
}
