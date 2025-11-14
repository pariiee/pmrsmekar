<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HymneMarsPmiController extends Controller
{
    public function index()
    {
        return view('pengunjung.hymne-mars-pmi');
    }
}
