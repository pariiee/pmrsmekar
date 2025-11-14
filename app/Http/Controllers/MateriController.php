<?php

namespace App\Http\Controllers;

use App\Models\Materi;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::latest()->get();
        return view('pengunjung.materi', compact('materis'));
    }

    public function view($id)
    {
        $materi = Materi::findOrFail($id);
        return response()->file(storage_path('app/public/' . $materi->pdf_path));
    }
}
