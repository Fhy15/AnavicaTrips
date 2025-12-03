<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\cart_items;
use App\Models\anavicatrips;
use App\Models\orders;
use App\Models\order_items;


class cartController extends Controller
{
//     // public function index()
//     // {
//     //     $cart_items = session()->get('cart_items', []); // Ambil cart dari session
//     //     $total = 0;
//     //     foreach ($cart_items as $item) {
//     //         $total += $item['harga_trip'] * $item['quantity'];
//     //     }
//     //     return view('wishlist', compact('cart_items', 'total'));
//     // }


// // njnkj
// // //     public function index()
// // // {
// // //     $cart = cart_items::where('name', Auth::id())->get();

// // //     if (empty($cart)) {
// // //         return view('wishlist', ['cart' => [], 'total' => 0]);
// // //     }

// // //     $total = $cart->sum(function($item){
// // //         return $item->harga_trip * $item->quantity;
// // //     });

// // //     return view('wishlist', compact('cart', 'total'));
// // // }
// // hjhhj


// // public function index()
// // {
// //     $cart = session()->get('cart', []);

// //     $total = 0;
// //     foreach ($cart as $item) {
// //         $total += $item['harga_trip'] * $item['quantity'];
// //     }

// //     return view('wishlist', compact('cart', 'total'));
// // }


// public function index()
// {
//     $cart = cart_items::where('name', Auth::id())->get();

//     return view('wishlist', [
//         'cart' => $cart,
//         'total' => $cart->sum(fn ($i) => $i->harga_trip * $i->quantity)
//     ]);
// }






// // public function add($id)
// // {
// //     $trip = anavicatrips::findOrFail($id);

// //     // Cek apakah barang sudah ada di cart
// //     $cartItem = cart_items::where('name', auth::id())
// //                         ->where('trip_id', $trip->id)
// //                         ->first();

// //     if ($cartItem) {
// //         // Jika sudah ada, tambah quantity
// //         $cartItem->quantity += 1;
// //         $cartItem->save();
// //     } else {
// //         // Jika belum, buat baru
// //         cart_items::create([
// //             'name' => auth::id(),
// //             'trip_id' => $trip->id,
// //             'quantity' => 1,
// //             'tujuan_trip' => $trip->tujuan_trip,
// //             'jadwal_trip' => $trip->jadwal_trip,
// //             'harga_trip' => $trip->harga_trip,
// //             'stock_trip' => $trip->stock_trip,
// //             'image' => $trip->image,
// //         ]);
// //     }

// //     return redirect()->route('wishlist')->with('success', 'Berhasil menambahkan ke keranjang!');
// // }


// // public function add(Request $request, $trip_id)
// // {
// //     $trip = anavicatrips::findOrFail($trip_id);

// //     $cart = session()->get('cart', []);

// //     // Jika item sudah ada → tambah quantity
// //     if (isset($cart[$trip_id])) {
// //         $cart[$trip_id]['quantity'] += 1;
// //     } else {
// //         $cart[$trip_id] = [
// //             'id' => $trip_id,
// //             'tujuan_trip' => $trip->tujuan_trip,
// //             'harga_trip' => $trip->harga_trip,
// //             'image' => $trip->image,
// //             'quantity' => 1
// //         ];
// //     }

// //     session()->put('cart', $cart);

// //     return back()->with('success', 'Berhasil ditambahkan ke keranjang!');
// // }

// public function add($id)
// {
//     $trip = anavicatrips::findOrFail($id);

//     $cart = cart_items::where('name', Auth::id())
//         ->where('trip_id', $id)
//         ->first();

//     if ($cart) {
//         $cart->quantity += 1;
//         $cart->save();
//     // if (isset($cart[$id])) {
//     // $cart[$id]['quantity'] += 1;
//     } else {
//         cart_items::create([
//             'name' => Auth::id(),
//             'trip_id' => $id,
//             'tujuan_trip' => $trip->tujuan_trip,
//             'harga_trip' => $trip->harga_trip,
//             'stock_trip' => $trip->stock_trip,
//             'image' => $trip->image,
//             'quantity' => 1,
//         ]);
//     }

//     // session()->put('cart', $cart);

//     return back()->with('success', 'Berhasil ditambahkan ke keranjang');
// }










    

//     // public function update(Request $request, $id)
//     // {
//     //     $cart = session()->get('cart', []);
//     //     if (isset($cart[$id])) {
//     //         $cart[$id]['quantity'] = $request->quantity;
//     //         session()->put('cart', $cart);
//     //     }
//     //     return redirect()->back();
//     // }

// // ..
// // //     public function update(Request $request, $id)
// // // {
// // //     $cart = session()->get('cart', []);

// // //     if (isset($cart[$id])) {
// // //         $cart[$id]['quantity'] = $request->quantity;
// // //     }

// // //     session()->put('cart', $cart);

// // //     return back()->with('success', 'Jumlah diperbarui!');
// // // }
// // ..

// public function update(Request $request, $id)
// {
//     $item = cart_items::where('id', $id)
//         ->where('name', Auth::id())
//         ->firstOrFail();

//     $item->quantity = $request->quantity;
//     $item->save();

//     return back()->with('success', 'Keranjang diperbarui');
// }

// // public function update(Request $request, $id)
// // {
// //     $cart = session()->get('cart', []);

// //     if (isset($cart[$id])) {
// //         $cart[$id]['quantity'] = (int) $request->quantity;
// //         session()->put('cart', $cart);
// //     }

// //     return back()->with('success', 'Jumlah diperbarui!');
// // }
















//     // public function remove($id)
//     // {
//     //     $cart = session()->get('cart', []);
//     //     unset($cart[$id]);
//     //     session()->put('cart', $cart);
//     //     return redirect()->back()->with('Anda-yakin?', 'Trip dihapus');
//     // }

// // ...
// // //     public function remove($id)
// // // {
// // //     $cart = session()->get('cart', []);

// // //     if (isset($cart[$id])) {
// // //         unset($cart[$id]);
// // //     }

// // //     session()->put('cart', $cart);

// // //     return back()->with('success', 'Item dihapus!');
// // // }
// // ...

// public function remove($id)
// {
//     cart_items::where('id', $id)
//         ->where('name', Auth::id())
//         ->delete();

//     return back()->with('success', 'Item dihapus');
// }

// // public function remove($id)
// // {
// //     $cart = session()->get('cart', []);

// //     if (isset($cart[$id])) {
// //         unset($cart[$id]);
// //         session()->put('cart', $cart);
// //     }

// //     return back()->with('success', 'Trip dihapus!');
// // }

    // tampilkan wishlist/cart untuk user yang login
    public function index()
    {
        $cart = cart_items::where('name', Auth::id())->get();

        // total sebagai integer (untuk keperluan server-side)
        $total = $cart->sum(function($item){
            return ($item->harga_trip ?? $item->trip->harga ?? 0) * ($item->quantity ?? $item->qty ?? 1);
        });

        return view('wishlist', compact('cart', 'total'));
    }

    // tambah ke cart (dari halaman trip)
    public function add($id)
    {
        $trip = anavicatrips::findOrFail($id);

        $cartItem = cart_items::where('name', Auth::id())
                            ->where('trip_id', $trip->id)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity = ($cartItem->quantity ?? 1) + 1;
            $cartItem->save();
        } else {
            cart_items::create([
                'name'     => Auth::id(),
                'trip_id'     => $trip->id,
                'tujuan_trip' => $trip->tujuan_trip,
                'jadwal_trip' => $trip->jadwal_trip,
                'harga_trip'  => $trip->harga_trip,
                'stock_trip'  => $trip->stock_trip,
                'image'       => $trip->image,
                'quantity'    => 1,
            ]);
        }

        return redirect()->route('wishlist')->with('success', 'Berhasil menambahkan ke keranjang!');
    }

    // update quantity (PATCH /cart/update/{id})
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cartItem = cart_items::where('id', $id)->where('name', Auth::id())->firstOrFail();

        $cartItem->quantity = $request->input('quantity');
        $cartItem->save();

        return redirect()->back()->with('success', 'Jumlah berhasil diperbarui.');
    }

    // remove item (DELETE /cart/remove/{id})
    public function remove($id)
    {
        $cartItem = cart_items::where('id', $id)->where('name', Auth::id())->first();

        if ($cartItem) {
            $cartItem->delete();
            return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan.');
    }






    
}