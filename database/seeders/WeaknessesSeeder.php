<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WeaknessesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('weaknesses')->insert([
            ['name' => 'Fire'],
            ['name' => 'Frostbite'],
            ['name' => 'Lightning'],
            ['name' => 'Poison/Toxic'],
            ['name' => 'Bleed'],
            ['name' => 'Strike'],
            ['name' => 'Dark'],
            ['name' => 'Slash'],
            ['name' => 'Thrust'],
            ['name' => 'Magic'],

        ]);
        //
    }
}
