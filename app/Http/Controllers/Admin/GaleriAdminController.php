<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GaleriAdminController extends Controller
{
    public function index()
    {
        $items = Gallery::latest()->paginate(12);
        return view('admin.galeri.index', compact('items'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(['prestasi','event','rutin','dokumentasi'])],
            'title' => 'required|string|max:255',
            'short_desc' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:5048',
            'penerima' => 'nullable|string|max:255',
            'asal' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'tingkat' => 'nullable|string|max:255',
            'tempat_lomba' => 'nullable|string|max:255',
            'tanggal_waktu' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'jadwal' => 'nullable|string|max:255',
            'tempat' => 'nullable|string|max:255',
            'peserta' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('galleries','public');
            $data['image'] = $path;
        }

        $details = [];
        switch($data['category']) {
            case 'prestasi':
                $details = [
                    'penerima' => $data['penerima'],
                    'asal' => $data['asal'],
                    'tanggal' => $data['tanggal'],
                    'tingkat' => $data['tingkat'],
                    'tempat_lomba' => $data['tempat_lomba'],
                ];
                break;
            case 'event':
                $details = [
                    'tanggal_waktu' => $data['tanggal_waktu'],
                    'lokasi' => $data['lokasi'],
                    'penyelenggara' => $data['penyelenggara'],
                ];
                break;
            case 'rutin':
                $details = [
                    'jadwal' => $data['jadwal'],
                    'tempat' => $data['tempat'],
                    'peserta' => $data['peserta'],
                ];
                break;
            case 'dokumentasi':
                $details = [
                    'tanggal' => $data['tanggal'],
                    'tempat' => $data['tempat'],
                ];
                break;
        }

        Gallery::create([
            'category' => $data['category'],
            'title' => $data['title'],
            'short_desc' => $data['short_desc'] ?? null,
            'image' => $data['image'] ?? null,
            'details' => $details,
        ]);

        return redirect()->route('admin.galeri.index')->with('success','Item berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = Gallery::findOrFail($id);
        return view('admin.galeri.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $data = $request->validate([
            'category' => ['required', Rule::in(['prestasi','event','rutin','dokumentasi'])],
            'title' => 'required|string|max:255',
            'short_desc' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:5048',
            'penerima' => 'nullable|string|max:255',
            'asal' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'tingkat' => 'nullable|string|max:255',
            'tempat_lomba' => 'nullable|string|max:255',
            'tanggal_waktu' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'jadwal' => 'nullable|string|max:255',
            'tempat' => 'nullable|string|max:255',
            'peserta' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
            $path = $request->file('image')->store('galleries','public');
            $data['image'] = $path;
        }

        $details = [];
        switch($data['category']) {
            case 'prestasi':
                $details = [
                    'penerima' => $data['penerima'],
                    'asal' => $data['asal'],
                    'tanggal' => $data['tanggal'],
                    'tingkat' => $data['tingkat'],
                    'tempat_lomba' => $data['tempat_lomba'],
                ];
                break;
            case 'event':
                $details = [
                    'tanggal_waktu' => $data['tanggal_waktu'],
                    'lokasi' => $data['lokasi'],
                    'penyelenggara' => $data['penyelenggara'],
                ];
                break;
            case 'rutin':
                $details = [
                    'jadwal' => $data['jadwal'],
                    'tempat' => $data['tempat'],
                    'peserta' => $data['peserta'],
                ];
                break;
            case 'dokumentasi':
                $details = [
                    'tanggal' => $data['tanggal'],
                    'tempat' => $data['tempat'],
                ];
                break;
        }

        $gallery->update([
            'category' => $data['category'],
            'title' => $data['title'],
            'short_desc' => $data['short_desc'] ?? null,
            'image' => $data['image'] ?? $gallery->image,
            'details' => $details,
        ]);

        return redirect()->route('admin.galeri.index')->with('success','Item berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        if ($gallery->image && \Storage::disk('public')->exists($gallery->image)) {
            \Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();
        return redirect()->route('admin.galeri.index')->with('success','Item berhasil dihapus.');
    }
}
