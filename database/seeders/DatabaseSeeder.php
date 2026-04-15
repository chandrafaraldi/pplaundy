<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    DB::table('level')->insert([
        ['id_level' => 1, 'level_name' => 'Administrator'],
        ['id_level' => 2, 'level_name' => 'Operator'],
        ['id_level' => 3, 'level_name' => 'Pimpinan'],
    ]);

    DB::table('users')->insert([
        ['name' => 'Admin', 'username' => 'admin', 'password' => bcrypt('password'), 'id_level' => 1],
        ['name' => 'Operator', 'username' => 'operator', 'password' => bcrypt('password'), 'id_level' => 2],
        ['name' => 'Pimpinan', 'username' => 'pimpinan', 'password' => bcrypt('password'), 'id_level' => 3],
    ]);

    DB::table('type_of_service')->insert([
        ['service_name' => 'Cuci dan Gosok', 'price' => 5000],
        ['service_name' => 'Hanya Cuci', 'price' => 4500],
        ['service_name' => 'Hanya Gosok', 'price' => 5000],
        ['service_name' => 'Layanan Besar', 'price' => 7000],
    ]);
}
}
