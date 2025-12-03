<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\ordermid;

class OrderController extends Controller
{
    public function history()
    {
        $orders = ordermid::where('name', Auth::id())
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('riwayat', compact('orders'));
    }
}
