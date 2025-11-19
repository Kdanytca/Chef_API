<?php

namespace Tests;

use App\Models\Recipe;

class RecipeApiTest extends TestCase
{
    /** @test */
    public function puede_crear_una_receta()
    {
        $response = $this->json('POST', '/recipes', [
            'title' => 'Tarta de Limón',
            'description' => 'Receta fácil y rápida'
        ]);

        $response->assertResponseStatus(201);
        $response->seeJson(['title' => 'Tarta de Limón']);
    }

    /** @test */
    public function puede_obtener_recetas()
    {
        Recipe::create([
            'title' => 'Receta 1',
            'description' => 'Desc 1'
        ]);

        $response = $this->json('GET', '/recipes');

        $response->assertResponseStatus(200);
        $response->seeJson(['title' => 'Receta 1']);
    }
}
