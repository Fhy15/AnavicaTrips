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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('name');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('trip_id');
            $table->string('tujuan_trip');
            $table->date('jadwal_trip')->nullable();
            $table->integer('harga_trip');
            $table->integer('stock_trip');
            $table->integer('quantity')->default(1);
            $table->string('image');


            $table->timestamps();
            $table->foreign('trip_id')->references('id')->on('anavicatrips');
            $table->foreign('name')->references('id')->on('users');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
