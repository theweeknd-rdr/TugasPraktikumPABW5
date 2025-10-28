<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void {
    Schema::disableForeignKeyConstraints();

    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('ticket_id');
        $table->integer('jumlah_tiket');
        $table->integer('total_harga');
        $table->dateTime('tanggal_pemesanan');
        $table->string('status')->default('Dipesan');
        $table->timestamps();
    });

    Schema::enableForeignKeyConstraints();
}

};
