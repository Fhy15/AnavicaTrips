<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use App\Services\WhatsAppService;
use App\Models\User;
use App\Models\cartitems;
use App\Models\anavicatrips;
use App\Models\cart_items;
use App\Models\ordermid;
use App\Models\order_items;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;


class checkoutController extends Controller
{
    // public function __construct()
    // {
    //     Config::$serverKey = config('midtrans.server_key');
    //     Config::$isProduction = config('midtrans.is_production');
    //     Config::$isSanitized = true;
    //     Config::$is3ds = true;
    // }

    // // tampilkan halaman checkout, hitung total; user konfirmasi pembayaran
    // // public function index(Request $request)
    // // {
    // //     $items = cart_items::with('trip')
    // //         ->where('name', auth::id())
    // //         ->get();

    // //     if ($items->isEmpty()) {
    // //         return redirect('/cart')->with('error', 'Keranjang kosong');
    // //     }

    // //     $total = $items->sum(fn($i) => $i->trip->harga_trip * $i->qty);

    // //     return view('checkout', compact('items','total'));
    // // }

    // public function index()
    // {
    //     $items = cart_items::with('trip')->where('name', Auth::id())->get();

    //     $total = $items->sum(function ($i) {
    //         return ($i->harga_trip ?? ($i->trip->harga_trip ?? 0)) * ($i->quantity ?? 1);
    //     });

    //     return view('checkout', compact('items', 'total'));
    // }





    // // process: buat order, buat params ke midtrans, kembalikan snapToken
    // public function process(Request $request)
    // {
    //     $items = cart_items::with('trip')->where('name', auth::id())->get();

    //     if ($items->isEmpty()) {
    //         return back()->with('error', 'Keranjang kosong.');
    //     }

    //     // buat order_number unik
    //     $orderNumber = 'ORD-' . now()->format('YmdHis') . '-' . auth::id();

    //     $total = $items->sum(function ($i) {
    //         return ($i->harga_trip ?? ($i->trip->harga_trip ?? 0)) * ($i->quantity ?? 1);
    //     });

    //     // simpan order awal (pending) ke tabel ordermid
    //     $order = ordermid::create([
    //         'user_id' => auth::id(),
    //         'order_number' => $orderNumber,
    //         'gross_amount' => $total,
    //         'transaction_status' => 'pending',
    //     ]);

    //     // simpan order items
    //     foreach ($items as $it) {
    //         order_items::create([
    //             'order_id' => $order->id,
    //             'trip_id' => $it->trip_id ?? ($it->trip->id ?? null),
    //             'tujuan_trip' => $it->tujuan_trip ?? ($it->trip->tujuan_trip ?? null),
    //             'jadwal_trip' => $it->jadwal_trip ?? ($it->trip->jadwal_trip ?? null),
    //             'harga_trip' => $it->harga_trip ?? ($it->trip->harga_trip ?? 0),
    //             'quantity' => $it->quantity ?? 1,
    //             'image' => $it->image ?? ($it->trip->image ?? null),
    //         ]);
    //     }

    //     // prepare payload midtrans
    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => $order->order_number,
    //             'gross_amount' => $order->gross_amount,
    //         ],
    //         'customer_details' => [
    //             'first_name' => auth::user()->name ?? 'User',
    //             'email' => auth::user()->email ?? 'no-reply@example.com',
    //         ],
    //         'item_details' => $items->map(function ($i) {
    //             return [
    //                 'id' => $i->trip_id ?? ($i->trip->id ?? null),
    //                 'price' => $i->harga_trip ?? ($i->trip->harga_trip ?? 0),
    //                 'quantity' => $i->quantity ?? 1,
    //                 'name' => $i->tujuan_trip ?? ($i->trip->tujuan_trip ?? 'Trip'),
    //             ];
    //         })->toArray(),
    //     ];

    //     // panggil Snap
    //     $snapToken = Snap::getSnapToken($params);

    //     // simpan snap token (opsional) & raw response
    //     $order->update([
    //         'snap_token' => $snapToken,
    //         'raw_response' => json_encode($params),
    //     ]);

    //     // kembalikan token ke view untuk dipanggil snap.pay
    //     return response()->json([
    //         'snapToken' => $snapToken,
    //         'orderId' => $order->id,
    //     ]);
    // }


//     public function process(Request $request)
// {
//     $cart = cart_items::with('trip')
//         ->where('user_id', auth::id())
//         ->get();

//     if ($cart->isEmpty()) {
//         return back()->with('error', 'Keranjang kosong.');
//     }

//     // hitung total
//     $total = 0;
//     foreach ($cart as $c) {
//         $total += $c->trip->harga_trip * $c->qty;
//     }

//     // buat order
//     $order = Order::create([
//         'user_id' => auth::id(),
//         'total_price' => $total,
//         'status' => 'pending'
//     ]);

//     // simpan item order
//     foreach ($cart as $c) {
//         order_items::create([
//             'order_id' => $order->id,
//             'trip_id' => $c->trip_id,
//             'quantity' => $c->qty,
//             'price' => $c->trip->harga_trip,
//             'nama_trip' => $c->trip->tujuan_trip
//         ]);
//     }

//     // SET MIDTRANS CONFIG
//     \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
//     \Midtrans\Config::$isProduction = false;
//     \Midtrans\Config::$isSanitized = true;
//     \Midtrans\Config::$is3ds = true;

//     // generate snap token
//     $params = [
//         'transaction_details' => [
//             'order_id' => 'ORDER-' . $order->id,
//             'gross_amount' => $total,
//         ],
//         'customer_details' => [
//             'first_name' => auth::user()->name,
//             'email' => auth::user()->email
//         ]
//     ];

//     $snapToken = \Midtrans\Snap::getSnapToken($params);

//     // simpan snap token
//     $order->update([
//         'snap_token' => $snapToken,
//         'midtrans_order_id' => 'ORDER-' . $order->id
//     ]);

//     // hapus keranjang
//     cart_items::where('user_id', auth::id())->delete();

//     return view('payment', compact('order', 'snapToken'));
// }



    // // endpoint notification Midtrans (server-to-server)
    // public function notification(Request $request)
    // {
    //     // Gunakan Midtrans Notification class atau verify signature manual
    //     // Simpel: parse input
    //     $notif = json_decode($request->getContent(), true);

    //     // Contoh fields: transaction_status, order_id, fraud_status
    //     $orderId = $notif['order_id'] ?? null; // ini order_number yg kita kirim
    //     $transactionStatus = $notif['transaction_status'] ?? null;

    //     // Cari order berdasarkan order_number di tabel ordermid
    //     $order = ordermid::where('order_number', $orderId)->first();

    //     if (!$order) {
    //         return response()->json(['status' => 'order_not_found'], 404);
    //     }

    //     // Update status mapping Midtrans -> aplikasi
    //     if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
    //         $order->transaction_status = 'settlement';
    //     } elseif ($transactionStatus == 'pending') {
    //         $order->transaction_status = 'pending';
    //     } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
    //         $order->transaction_status = 'failed';
    //     }

    //     $order->midtrans_order_id = $notif['transaction_id'] ?? $order->midtrans_order_id;
    //     $order->raw_response = json_encode($notif);
    //     $order->save();

    //     // jika transaksi berhasil, hapus cart user
    //     if ($order->transaction_status === 'settlement') {
    //         cart_items::where('name', $order->user_id)->delete();
    //     }

    //     // Berikan 200 OK agar Midtrans anggap notifikasi diterima
    //     return response()->json(['status' => 'ok']);
    // }

    // di atas use App\Models\cart_items, App\Models\ordermid, App\Models\order_items
public function index()
{
    $items = cart_items::where('name', Auth::id())->with('trip')->get();
    $total = $items->sum(fn($i) => ($i->harga_trip ?? 0) * ($i->quantity ?? 1));

    if ($items->isEmpty()) {
        return redirect()->route('wishlist')->with('error','Keranjang kosong');
    }

    return view('checkout', compact('items','total'));
}

public function process(Request $request)
{
    $items = cart_items::where('name', Auth::id())->get();
    if ($items->isEmpty()) return response()->json(['error'=>'Keranjang kosong'], 422);

    $orderNumber = 'ORD-'.now()->format('YmdHis').'-'.Auth::id();
    $total = $items->sum(fn($i)=> ($i->harga_trip ?? 0) * ($i->quantity ?? 1));

    $order = ordermid::create([
        'name' => Auth::id(),
        'order_number' => $orderNumber,
        'gross_amount' => $total,
        'transaction_status' => 'pending',
        'expiry_time' => now()->addMinutes(10),   // simpan waktu berakhir
        'expired_at' => now()->addMinutes(10), // batas waktu 15 menit
    ]);


    foreach ($items as $it) {
        order_items::create([
            'order_id' => $order->id,
            'trip_id' => $it->trip_id,
            'tujuan_trip' => $it->tujuan_trip,
            'jadwal_trip' => $it->jadwal_trip,
            'harga_trip' => $it->harga_trip,
            'quantity' => $it->quantity,
            'image' => $it->image,
        ]);
    }

    // prepare params (sama seperti milikmu)
$params = [
    'transaction_details' => [
        'order_id' => $order->order_number,
        'gross_amount' => $order->gross_amount,
    ],
    'customer_details' => [
        'first_name' => Auth::user()->name ?? 'User',
        'email' => Auth::user()->email ?? 'no-reply@example.com',
    ],
    'item_details' => $items->map(fn($i)=> [
        'id' => $i->trip_id,
        'price' => $i->harga_trip,
        'quantity' => $i->quantity,
        'name' => $i->tujuan_trip,
    ])->toArray(),

    // 🔥 Tambahkan expiry time
    'expiry' => [
        'start_time' => now()->format('Y-m-d H:i:s O'),
        'unit' => 'minute',          // minute | hour | day
        'duration' => 10             // batas waktu (contoh: 30 menit)
    ]
];


    $snapToken = Snap::getSnapToken($params);
    $order->update(['snap_token' => $snapToken, 'raw_response' => json_encode($params)]);

    // === KIRIM NOTIFIKASI WHATSAPP ===
    $wa = new WhatsAppService();
    $wa->sendMessage(Auth::user()->phone, 
        "Halo ".Auth::user()->name."!\n".
        "Pesanan kamu *{$order->order_number}* berhasil dibuat.\n".
        "Total pembayaran: Rp ".number_format($order->gross_amount)."\n".
        "Segera lakukan pembayaran sebelum 1 jam ya!"
    );


    return response()->json(['snapToken' => $snapToken, 'orderId' => $order->id]);
}



}