<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $prestasi = Gallery::where('category','prestasi')->latest()->get();
        $event = Gallery::where('category','event')->latest()->get();
        $rutin = Gallery::where('category','rutin')->latest()->get();
        $dokumentasi = Gallery::where('category','dokumentasi')->latest()->get();

        return view('pengunjung.galeri', compact('prestasi','event','rutin','dokumentasi'));
    }

    public function show($id)
    {
        $item = Gallery::findOrFail($id);
        return view('pengunjung.galeri-detail', compact('item'));
    }
}
