<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('ordermid', function (Blueprint $table) {
        $table->engine = 'InnoDB';
        $table->id();
        $table->unsignedBigInteger('name')->nullable(false);
        $table->string('order_number')->unique(); // mis. ORD-20251130-0001
        $table->integer('gross_amount'); // total harga
        $table->string('payment_type')->nullable(); // e.g. credit_card, gopay
        $table->string('transaction_status')->default('pending'); // pending, settlement, expire, cancel
        $table->string('midtrans_order_id')->nullable(); // id internal midtrans jika perlu
        $table->string('snap_token')->nullable(); // token Snap (opsional simpan)
        $table->text('raw_response')->nullable(); // simpan response dari midtrans
        $table->timestamp('expiry_time')->nullable();
        $table->timestamp('expired_at')->nullable();
        $table->timestamps();

        $table->foreign('name')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordermid');
    }
};
