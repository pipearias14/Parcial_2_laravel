<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Computer>
 */
class ComputerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Listas de marcas y series reales para dar realismo
        $brands = ['Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Apple', 'MSI', 'Razer', 'Samsung'];
        $models = ['Inspiron', 'Pavilion', 'ThinkPad', 'ZenBook', 'Aspire', 'MacBook Pro', 'Titan', 'Blade', 'Galaxy Book'];

        return [
            // Selecciona una marca al azar de nuestra lista
            'computer_brand' => $this->faker->randomElement($brands),
            
            // Genera un modelo combinando una serie real con un número aleatorio (ej: "ThinkPad 4500")
            'computer_model' => $this->faker->randomElement($models) . ' ' . $this->faker->numberBetween(1000, 9000),
            
            // Precio en pesos (COP), entre 1.5 millones y 15 millones
            'computer_price' => $this->faker->randomFloat(2, 1500000, 15000000),
            
            // Tamaños de RAM comunes en GB
            'computer_ram_size' => $this->faker->randomElement([8, 16, 32, 64]),
            
            // Booleano para saber si es portátil
            'computer_is_laptop' => $this->faker->boolean(),
            
            // Asigna el ID de una categoría existente al azar. 
            // Si no hay categorías creadas, crea una nueva usando el CategoryFactory.
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            
            // Genera un código de barras único tipo EAN-13
            'barcode' => $this->faker->unique()->ean13(),
        ];
    }
}