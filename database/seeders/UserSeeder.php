<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'k.l.hutton@hud.ac.uk'],
            ['name' => 'Kate Hutton', 'password' => Hash::make('password'), 'role_id' => 2]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'y.miandad@hud.ac.uk'],
            ['name' => 'Yousef Miandad', 'password' => Hash::make('letmein'), 'role_id' => 2]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 's.laxman@hud.ac.uk'],
            ['name' => 'Sunil Laxman', 'password' => Hash::make('password2'), 'role_id' => 1]
        );
    }
}
