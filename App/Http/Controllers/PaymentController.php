<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Notification;
use App\Models\ordermid;
use App\Models\order_items;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        // Ambil notifikasi pembayaran dari Midtrans
        $notif = new Notification();

        $orderId   = $notif->order_id;
        $status    = $notif->transaction_status;
        $fraud     = $notif->fraud_status;

        // Cari order berdasarkan order_number
        $order = ordermid::where('order_number', $orderId)->first();

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        // ---- LOGIKA STATUS ----
        if ($status == 'capture') {
            if ($fraud == 'challenge') {
                $order->transaction_status = 'challenge';
            } else {
                $order->transaction_status = 'success';
            }
        } 
        elseif ($status == 'settlement') {
            $order->transaction_status = 'success';
        } 
        elseif ($status == 'pending') {
            $order->transaction_status = 'pending';
        } 
        elseif ($status == 'deny') {
            $order->transaction_status = 'deny';
        } 
        elseif ($status == 'cancel' || $status == 'expire') {
            $order->transaction_status = 'cancel';
        } 
        elseif ($status == 'failure') {
            $order->transaction_status = 'failure';
        }

        $order->save();

        return response()->json(['message' => 'Callback processed successfully']);
    }
}
