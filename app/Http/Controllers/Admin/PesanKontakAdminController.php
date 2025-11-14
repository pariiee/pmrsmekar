<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class PesanKontakAdminController extends Controller
{
    /**
     * Menampilkan daftar pesan kontak.
     */
    public function index()
    {
        $pesan = PesanKontak::latest()->paginate(10);
        return view('admin.kontak.index', compact('pesan'));
    }

    /**
     * Menampilkan detail pesan tertentu (opsional).
     */
    public function show($id)
    {
        $item = PesanKontak::findOrFail($id);
        return view('admin.kontak.show', compact('item'));
    }

    /**
     * Menghapus pesan (opsional).
     */
    public function destroy($id)
    {
        PesanKontak::findOrFail($id)->delete();
        return redirect()->route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
