<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class anavicatrips extends Model
{
    use HasFactory;

    // protected $primaryKey = 'trip_id';
    // public $incrementing = false;
    // protected $keyType = 'string';

    // protected $table = 'anavicatrip';

    protected $fillable = [
        'trip_id',
        'tujuan_trip',
        'jadwal_trip',
        'harga_trip',
        'stock_trip',
        'desc_trip',
        'image',
        'nama_trip',
        'fasilitas',
        'barangBawaan',
        'destinasi',
        'rundown',
        'aturan',
        'mepo',
        'ulasan',

    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/default.jpeg'); // Fallback jika tidak ada gambar
    }

}
