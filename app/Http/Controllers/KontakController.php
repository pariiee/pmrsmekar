<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesanKontak;

class KontakController extends Controller
{
    public function index()
    {
        // View di folder resources/views/pengunjung/kontak.blade.php
        return view('pengunjung.kontak');
    }

    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'pesan' => 'required|string|max:500',
        ]);

        PesanKontak::create($validated);

        return redirect()->back()->with('sukses', 'Pesan kamu sudah tersimpan!');
    }
}
