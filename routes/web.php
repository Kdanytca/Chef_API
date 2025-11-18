<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

// PRUEBA MÍNIMA - solo esta línea
$router->get('/test', function () {
    return 'TEST WORKS';
});

$router->get('/', function () use ($router) {
    return response()->json([
        'message' => 'Chef API',
        'Vesion' => '1.0.'
    ]);
});

//Receta routes
$router->group(['prefix' => 'recipes'], function () use ($router) {
    //Get all recipes
    $router->get('/', 'RecipeController@index');

    //Crear una nueva receta
    $router->post('/', 'RecipeController@store');

    //Get a specific recipe
    $router->get('/{id}', 'RecipeController@show');

    //Update a recipe
    $router->put('/{id}', 'RecipeController@update');

    //Delete a recipe
    $router->delete('/{id}', 'RecipeController@destroy');

    //Agregar procesos a ina receta
    $router->post('/{recipeId}/procedures', 'ProcedureController@store');

    //Agregar ingredientes a una receta
    $router->post('/{recipeId}/ingredients', 'IngredientController@store');
});

//rutas opcionales para obtener todos los ingredientes y procedimientos
$router->get('/procedures', function () use ($router) {
    return response()->json(['message' => 'List all procedures']);
});

$router->get('/ingredients', function () use ($router) {
    return response()->json(['message' => 'List all ingredients']);
});
