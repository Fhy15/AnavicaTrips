<?php

namespace App\Http\Controllers;

use App\Models\anavicatrips;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class berandaController extends Controller
{
    public function beranda()
    {
    $trips = anavicatrips::all();
    return view('beranda', compact('trips'));
    }
}
