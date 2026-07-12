<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder { public function run(): void { foreach(['Abarrotes','Frutas y verduras','Panadería','Lácteos','Comidas preparadas','Bebidas','Otros'] as $name) Category::firstOrCreate(['name'=>$name],['description'=>'Categoría de alimentos '.$name,'active'=>true]); } }
