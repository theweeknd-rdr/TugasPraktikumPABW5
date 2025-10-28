<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketSeeder extends Seeder
{
    public function run(): void {
        DB::table('tickets')->truncate();

        // isi data contoh otomatis
        $dataTiket = [
            [
                'kode_tiket' => 'TRP001',
                'asal' => 'Jakarta',
                'tujuan' => 'Bandung',
                'tanggal_keberangkatan' => '2025-11-01',
                'jam_keberangkatan' => '08:00:00',
                'harga' => 150000,
                'jumlah_kursi' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP002',
                'asal' => 'Jakarta',
                'tujuan' => 'Yogyakarta',
                'tanggal_keberangkatan' => '2025-11-02',
                'jam_keberangkatan' => '09:00:00',
                'harga' => 300000,
                'jumlah_kursi' => 45,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP003',
                'asal' => 'Bandung',
                'tujuan' => 'Surabaya',
                'tanggal_keberangkatan' => '2025-11-03',
                'jam_keberangkatan' => '07:30:00',
                'harga' => 400000,
                'jumlah_kursi' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP004',
                'asal' => 'Yogyakarta',
                'tujuan' => 'Bali',
                'tanggal_keberangkatan' => '2025-11-04',
                'jam_keberangkatan' => '06:45:00',
                'harga' => 500000,
                'jumlah_kursi' => 60,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP005',
                'asal' => 'Surabaya',
                'tujuan' => 'Malang',
                'tanggal_keberangkatan' => '2025-11-05',
                'jam_keberangkatan' => '10:15:00',
                'harga' => 100000,
                'jumlah_kursi' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP006',
                'asal' => 'Jakarta',
                'tujuan' => 'Semarang',
                'tanggal_keberangkatan' => '2025-11-06',
                'jam_keberangkatan' => '11:30:00',
                'harga' => 250000,
                'jumlah_kursi' => 55,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP007',
                'asal' => 'Bandung',
                'tujuan' => 'Jakarta',
                'tanggal_keberangkatan' => '2025-11-07',
                'jam_keberangkatan' => '12:00:00',
                'harga' => 150000,
                'jumlah_kursi' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP008',
                'asal' => 'Malang',
                'tujuan' => 'Surabaya',
                'tanggal_keberangkatan' => '2025-11-08',
                'jam_keberangkatan' => '13:15:00',
                'harga' => 100000,
                'jumlah_kursi' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP009',
                'asal' => 'Semarang',
                'tujuan' => 'Jakarta',
                'tanggal_keberangkatan' => '2025-11-09',
                'jam_keberangkatan' => '14:45:00',
                'harga' => 250000,
                'jumlah_kursi' => 55,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tiket' => 'TRP010',
                'asal' => 'Yogyakarta',
                'tujuan' => 'Bandung',
                'tanggal_keberangkatan' => '2025-11-10',
                'jam_keberangkatan' => '15:30:00',
                'harga' => 350000,
                'jumlah_kursi' => 45,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('tickets')->insert($dataTiket);
    }

 }
