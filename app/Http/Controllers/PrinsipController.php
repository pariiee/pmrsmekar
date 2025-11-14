<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrinsipController extends Controller
{
    public function index()
    {
        // return view blade untuk halaman 7 prinsip dasar
        return view('pengunjung.7prinsip');
    }
}
