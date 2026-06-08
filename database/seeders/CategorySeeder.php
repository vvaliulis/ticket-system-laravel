<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('categories')->insert([
        ['name' => 'Technine iranga'],
        ['name' => 'Programine iranga'],
        ['name' => 'Tinklas'],
        ['name' => 'Prieiga'],
    ]);
}
}
