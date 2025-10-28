<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Reservation extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_id',
        'jumlah_tiket',
        'total_harga',
        'tanggal_pemesanan',
        'status',
    ];

    // Relasi ke User (many to one)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Ticket (many to one)
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
