<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('anavicatrips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->string('tujuan_trip');
            $table->date('jadwal_trip');
            $table->integer('harga_trip');
            $table->integer('stock_trip');
            $table->string('desc_trip');
            $table->string('image');
            $table->string('nama_trip');
            $table->longText('fasilitas');
            $table->longText('barangBawaan');
            $table->longText('destinasi');
            $table->longText('rundown');
            $table->longText('aturan');
            $table->string('mepo');
            $table->string('ulasan');

            $table->timestamps();
            // $table->foreign('trip_id')->references('trip_id')->on('anavicatrips');
        });
    }


    


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anavicatrips');
    }
};

    Schema::connection('mysql')->create('anavicatrips', function (Blueprint $table) {
    $table->id();
});