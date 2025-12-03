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

        Schema::create('Orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->string('tujuan_trip');
            $table->date('jadwal_trip');
            $table->integer('harga_trip');
            $table->integer('stock_trip');
            $table->integer('quantity');
            $table->string('image');
            $table->integer('total');
            $table->string('status')->default('pending');

            $table->timestamps();
            $table->foreign('trip_id')->references('id')->on('cart_items');
        });
    
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
