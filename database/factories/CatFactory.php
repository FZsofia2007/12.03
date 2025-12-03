<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cat>
 */
class CatFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $breeds = array(
      "Perzsa",
      "Sziámi",
      "Cirmos",
      "Maine Coon",
      "Narancs",
      "Bengáli",
      "Fekete",
      "Calico",
      "Oroszlán",
      "Tigris",
      "Párduc",
      "Kocka",
      "Popcat",
      "Nerd Macska"
    );
    return [
      "name" => fake()->name(),
      "age" => fake()->numberBetween(0, 30),
      "breed" => fake()->randomElement($breeds),
      "color" => fake()->colorName(),
      "isFemale" => fake()->boolean(50),
    ];
  }
}
