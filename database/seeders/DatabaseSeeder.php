<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
public function run(): void {
        DB::table('users')->insert([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
        ]);

        DB::table('tbl_hospital')->insert([
            ['name' => 'RS A', 'address' => 'Jl. Merdeka 1', 'email' => 'rsa@mail.com', 'phone' => '021111'],
            ['name' => 'RS B', 'address' => 'Jl. Sudirman 2', 'email' => 'rsb@mail.com', 'phone' => '021222'],
        ]);

        DB::table('tbl_patient')->insert([
            ['name' => 'Budi', 'address' => 'Jl. Melati 3', 'phone' => '081111', 'hospital_id' => 1],
            ['name' => 'Siti', 'address' => 'Jl. Mawar 4', 'phone' => '082222', 'hospital_id' => 2],
        ]);
    }
}
