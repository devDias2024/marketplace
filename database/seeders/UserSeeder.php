<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Manoel Dias',
                'username' => 'admin',
                'email' => 'dev.mdsj@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
                'status' => 'active'
            ],
            [
                'name' => 'Vendedor Teste',
                'username' => 'vendor',
                'email' => 'vendor@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'vendor',
                'status' => 'active'
            ],
            [
                'name' => 'Cliente Teste',
                'username' => 'user',
                'email' => 'cliente@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'user',
                'status' => 'active'
            ]
        ]);
    }
}
