<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranPMR;
use Illuminate\Http\Request;

class PendaftaranPMRController extends Controller
{
    public function create()
    {
        return view('pengunjung.daftar-pmr');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'nama_panggilan' => 'required',
            'ttl' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'kelas' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'alasan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'no_hp_ortu' => 'required',
            'alamat_ortu' => 'required',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pmr', 'public');
        }

        PendaftaranPMR::create($validated);

        return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim!');
    }
}
