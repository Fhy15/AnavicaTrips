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
        Schema::create('triplengkap', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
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
            $table->foreign('trip_id')->references('id')->on('anavicatrips');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triplengkap');
    }
};
