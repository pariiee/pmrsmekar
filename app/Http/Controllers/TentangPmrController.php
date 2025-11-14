<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangPmrController extends Controller
{
    /**
     * Tampilkan halaman tentang PMR.
     */
    public function index()
    {
        // Jika nanti mau kirim data ke view, tambahkan array kedua.
        return view('pengunjung.tentangpmr');
    }
}
