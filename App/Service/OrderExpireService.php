<?php

namespace App\Services;

use App\Models\ordermid;
use Carbon\Carbon;

class OrderExpireService
{
    public function cancelExpiredOrders()
    {
        $expired = ordermid::where('transaction_status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subMinutes(15))
            ->get();

        foreach ($expired as $order) {
            $order->update(['transaction_status' => 'expired']);
        }

        return count($expired);
    }
}
