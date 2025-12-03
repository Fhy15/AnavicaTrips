<?php

namespace App\Models;

use Illuminate\Foundation\Auth\orders;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = [
        'trip_id',
        'tujuan_trip',
        'jadwal_trip',
        'harga_trip',
        'stock_trip',
        'desc_trip',
        'image',
        'total',

    ];

    public function items() {
        return $this->hasMany(order_items::class);
    }
}
