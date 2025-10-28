<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservationSeeder extends Seeder
{
      public function run(): void
    {
       
        DB::table('reservations')->truncate();

        
        for ($i = 1; $i <= 10; $i++) {
            DB::table('reservations')->insert([
                'user_id' => $i,
                'ticket_id' => rand(1, 5), 
                'jumlah_tiket' => rand(1, 3),
                'total_harga' => rand(100000, 500000),
                'tanggal_pemesanan' => now(),
                'status' => 'Dipesan',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
