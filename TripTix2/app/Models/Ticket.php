<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
     use HasFactory;

    protected $fillable = [
        'kode_tiket',
        'asal',
        'tujuan',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'harga',
        'jumlah_kursi',
    ];

    // Relasi: satu tiket bisa dipesan di banyak reservasi
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
