<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;
use App\Http\Controllers\loginController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\berandaController;
use App\Http\Controllers\data_pesertaController;
use App\Http\Controllers\anavicatripsController;
use App\Http\Controllers\cartController;
use App\Http\Controllers\checkoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Models\anavicatrips;
use App\Models\triplengkap;
use App\Models\data_peserta;
use App\Models\cart_items;
use App\Models\order_items;
use App\Models\ordermid;



Route::get('/', function () {
    return view('loadscreen');
})->name('/loads');

Route::get('/landingpage', function () {
    return view('landingpage');
})->name('landingpage');

Route::get('/register', [registerController::class, 'register'])->name('register');
Route::post('/register', [registerController::class, 'store']);

Route::get('/login', [loginController::class, 'login'])->name('login');   
Route::post('/login', [loginController::class, 'authenticate']);

Route::post('/logout', [loginController::class, 'logout']);



Route::middleware('ceklogin')->group(function (){


Route::get('/tampilan', [berandaController::class, 'tampilan'])->name('tamptrip');    

Route::get('/formulir/{id}', [data_pesertaController::class, 'formulir'])->name('formulir');
Route::post('/formulir/{id}', [data_pesertaController::class, 'hasil'])->name('formulir.hasil');

Route::get('/beranda', [anavicatripsController::class, 'index'])->name('beranda'); // Halaman utama daftar trips
Route::get('/tripl/{id}', [anavicatripsController::class, 'show'])->name('nyoba'); // Detail trip

Route::get('/cart', [cartController::class, 'index'])->name('wishlist'); // Halaman cart
Route::post('/cart/add/{id}', [cartController::class, 'add'])->name('cart.add'); // Tambah ke cart
Route::patch('/cart/update/{id}', [cartController::class, 'update'])->name('cart.update'); // Update quantity
Route::delete('/cart/remove/{id}', [cartController::class, 'remove'])->name('cart.remove'); // Hapus dari cart

Route::get('/checkout', [checkoutController::class, 'index'])->name('checkout.index'); // Halaman checkout
Route::post('/checkout/process', [checkoutController::class, 'process'])->name('checkoutaja'); // Proses checkout
Route::post('/midtrans/notification', [checkoutController::class, 'notification'])->name('midtrans.notification');
Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
Route::get('/riwayat', [OrderController::class, 'history'])->name('riwayat');


Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);



// Route::get('/trip', function () {
//     return view('detailtrip');
// })->name('detailtrip');

Route::get('/pesan', function () {
    return view('pesan');
})->name('pesan');

// Route::get('/wishlist', function () {
//     return view('wishlist');
// })->name('wishlist');

// Route::get('/riwayat', function() {
//     return view('riwayat');
// })->name('riwayat');

Route::get('/profile', function() {
    return view('profile');
})->name('profile');


Route::get('/auth/redirect', function () {
    return Socialite::driver('google')->redirect();
})->name('/auth/redirect');

Route::get('/auth/callback', function () {
    $user = Socialite::driver('google')->user();

    // $user->token
});

});