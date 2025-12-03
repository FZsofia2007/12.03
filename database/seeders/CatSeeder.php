<?php

namespace Database\Seeders;

use App\Models\Cat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    Cat::created([
      "name" => "Mozart",
      "breed" => "Perzsa",
      "age" => 15,
      "color" => "Fekete",
      "isFemale" => false
    ]);
    //sok véletlen macsek létrehozása
    Cat::factory(50)->create();
  }
}
