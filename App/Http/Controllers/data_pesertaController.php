<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\data_peserta;
use App\Models\anavicatrips;
use App\Http\Controllers\anavicatripsController;


class data_pesertaController extends Controller
{
    public function formulir($id)
    {
    
     // Cek apakah user sudah pernah isi data
    $peserta = data_peserta::where('user_id', Auth::id())->first();
    $trip = anavicatrips::findOrFail($id);

    if ($peserta) {
        // Jika sudah punya data → langsung menuju halaman trip
        return redirect()->route('nyoba', $id);
    }

    // Jika belum → tampilkan form
    return view('formulir', ['id' => $id], compact('trip'));
    }

    public function hasil(Request $request, $id)
    {
        $inputin = $request->validate([
            'user_id' => 'required|min:3|max:255|unique:data_peserta',
            'kewarganegaraan' => 'required',
            'ttl_peserta' => 'required',
            'nomertp_peserta' => 'required|min:8|max:16|unique:data_peserta',
            'nip_peserta' => 'required|min:6|unique:data_Peserta',
            'alamat_peserta' => 'required|min:12',
            'path' => 'required|mimes:jpeg,jpg,png|max:2048',
            
        ]);


        $filepath = $request->file('path')->store('path', 'public');

        $inputin['path'] = $filepath;

        data_peserta::create($inputin);

        $request->session()->flash('yes', 'Anda berhasil mendaftarkan diri. Selesaikan pemesanan!');
        
        $trip = anavicatrips::findOrFail($id);
        return redirect()->route('nyoba', $id)
                     ->with('ahay', 'Data diri berhasil disimpan!');

    }

}