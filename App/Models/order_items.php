<?php

namespace App\Models;

use App\Models\ordermid;
use Illuminate\Database\Eloquent\Model;

class order_items extends Model {
    protected $fillable = [
        'order_id',
        'trip_id',
        'tujuan_trip',
        'jadwal_trip',
        'harga_trip',
        'stock_trip',
        'desc_trip',
        'quantity',
        'image',

    ];

    public function order() {
    return $this->belongsTo(ordermid::class);
    }

}
