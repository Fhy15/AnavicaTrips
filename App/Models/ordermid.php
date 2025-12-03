<?php

namespace App\Models;

use App\Models\order_items;
use Illuminate\Database\Eloquent\Model;

class ordermid extends Model
{
    protected $table = 'ordermid';

    protected $fillable = [
        'name','order_number','gross_amount','payment_type',
        'transaction_status','midtrans_order_id','snap_token','raw_response',
    ];

    public function items() {
        return $this->hasMany(order_items::class, 'order_id');
    }
}