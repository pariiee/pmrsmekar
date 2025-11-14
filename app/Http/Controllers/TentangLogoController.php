<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangLogoController extends Controller
{
    public function index()
    {
        return view('pengunjung.tentang-logo');
    }
}
