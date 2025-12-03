<?php


use Illuminate\Support\Facades\Schedule;
use App\Models\ordermid;
use App\Models\cart_items;
use App\Services\WhatsAppService;
use App\Notifications\PaymentExpiring;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::call(function () {
    $orders = ordermid::where('transaction_status', 'pending')->get();

    foreach ($orders as $order) {
        $created = Carbon::parse($order->created_at);
        $expireTime = $created->addMinutes(60);
        $remaining = now()->diffInMinutes($expireTime, false);

        if ($remaining <= 5 && $remaining > 0) {
            $user = $order->user;
            if ($user) {
                $user->notify(new PaymentExpiring($order));
            }
        }
    }
})->everyMinute();


Artisan::command('order:expire-check', function () {

    $expiredOrders = ordermid::where('transaction_status', 'pending')
        ->where('expired_at', '<', now())
        ->get();

    foreach ($expiredOrders as $order) {

        // Update status order
        $order->update(['transaction_status' => 'expired']);

        // Hapus isi keranjang user
        cart_items::where('name', $order->name)->delete();

        // Kirim notif WA bahwa order kadaluarsa
        $wa = new WhatsAppService();
        $wa->sendMessage(
            $order->user->phone,
            "Pesanan *{$order->order_number}* telah *dibatalkan* karena melewati batas waktu pembayaran."
        );
    }

    $this->info("Expired order processed: ".count($expiredOrders));
});
