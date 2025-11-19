<?php

namespace Tests;

use App\Models\Recipe;
use App\Models\Ingredient;
use App\Models\Procedure;

class RecipeTest extends TestCase
{
    /** @test */
    public function puede_tener_ingredientes()
    {
        $recipe = Recipe::create([
            'title' => 'Receta de prueba',
            'description' => 'Descripción de prueba'
        ]);

        $ingredient = $recipe->ingredients()->create([
            'name' => 'Sal',
            'quantity' => '1',
            'unit' => 'cucharada'
        ]);

        $this->assertCount(1, $recipe->ingredients);
        $this->assertEquals('Sal', $recipe->ingredients->first()->name);
    }

    /** @test */
    public function puede_tener_procedimientos()
    {
        $recipe = Recipe::create([
            'title' => 'Receta de prueba',
            'description' => 'Descripción de prueba'
        ]);

        $procedure = $recipe->procedures()->create([
            'step_number' => 1,
            'description' => 'Mezclar todo'
        ]);

        $this->assertCount(1, $recipe->procedures);
        $this->assertEquals('Mezclar todo', $recipe->procedures->first()->description);
    }
}
