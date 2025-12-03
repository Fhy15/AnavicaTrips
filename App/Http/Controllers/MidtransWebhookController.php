<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Notification;
use App\Models\ordermid;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $notif = new Notification();

        $orderId = $notif->order_id;
        $transaction = $notif->transaction_status;
        $fraud = $notif->fraud_status;

        $order = ordermid::where('order_number', $orderId)->first();

        if (!$order) {
            Log::error("Order tidak ditemukan: " . $orderId);
            return response()->json(['message' => 'order not found'], 404);
        }

        if ($transaction == 'capture' && $fraud == 'accept') {
            $order->update(['transaction_status' => 'success']);
        }
        elseif ($transaction == 'settlement') {
            $order->update(['transaction_status' => 'success']);
        }
        elseif ($transaction == 'pending') {
            $order->update(['transaction_status' => 'pending']);
        }
        elseif ($transaction == 'expire') {
            $order->update(['transaction_status' => 'expired']);
        }
        elseif ($transaction == 'deny') {
            $order->update(['transaction_status' => 'deny']);
        }
        elseif ($transaction == 'cancel') {
            $order->update(['transaction_status' => 'cancel']);
        }

        return response()->json(['message' => 'Webhook processed']);
    }
}

