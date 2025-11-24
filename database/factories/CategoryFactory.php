<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Lista de categorías realistas para computadores y tecnología
        $categories = [
            'Portátiles Gaming',
            'Ultrabooks',
            'Portatiles Empresariales',
            'Portatiles 2 en 1',
            'Periféricos',
            'Componentes de PC',
            'Almacenamiento'
        ];

        return [
            // randomElement elige uno al azar de nuestra lista
            // unique() asegura que no se repitan nombres de categorías si creas pocas
            'name' => $this->faker->unique()->randomElement($categories),
            'description' => $this->faker->sentence(10), // Una frase corta como descripción
            'discount_percentage' => $this->faker->randomFloat(2, 0, 25), // Descuento entre 0% y 25%
            'is_active' => $this->faker->boolean(80), // 80% de probabilidad de estar activa
        ];
    }
}