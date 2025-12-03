<?php

namespace App\Http\Controllers;

use App\Models\data_peserta;
use App\Models\anavicatrips;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class anavicatripsController extends Controller
{
    public function index()
    {
        $trips = anavicatrips::all();
        return view('beranda', compact('trips'));
    }


    public function show($id)
    {
        $trip = anavicatrips::findOrFail($id);

        $peserta = data_peserta::where('user_id', auth::id())
                      ->first();

        return view('detailtrip', compact('trip', 'peserta'));
    }
}