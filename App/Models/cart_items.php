<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart_items extends Model {
    protected $fillable = [
        'name',
        'trip_id',
        'tujuan_trip',
        'jadwal_trip',
        'harga_trip',
        'stock_trip',
        'quantity',
        'image',

    ];

    public function trip() {
        return $this->belongsTo(anavicatrips::class);
    }
    
}
