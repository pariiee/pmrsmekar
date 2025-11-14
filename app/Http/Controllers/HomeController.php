<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $galeri = Gallery::latest()->take(3)->get();
        
        return view('pengunjung.home', compact('galeri'));
    }
}