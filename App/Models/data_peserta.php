<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class data_peserta extends Model
{
    use HasFactory;
    // protected $primaryKey = 'id_peserta';
    // public $incrementing = false;
    // protected $keyType = 'integer';

    // protected $table = 'data_peserta';
    protected $table = 'data_peserta';

    protected $fillable = [
        'user_id',
        'kewarganegaraan',
        'ttl_peserta',
        'nomertp_peserta',
        'nip_peserta',
        'alamat_peserta',
        'path',

    ];

    public function getPathUrlAttribute()
    {
        return $this->path ? asset('storage/' . $this->path) : asset('path/default.jpeg'); // Fallback jika tidak ada gambar
    }

}