<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
      public function run(): void
    {
          DB::table('users')->truncate();
          
        for ($i = 1; $i <= 10; $i++) {
            DB::table('users')->insert([
                'nama' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'password' => '123456',
                'no_telepon' => '08123' . rand(1000000, 9999999),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
 }
