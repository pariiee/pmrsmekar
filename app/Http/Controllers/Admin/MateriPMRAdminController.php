<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MateriPMRAdminController extends Controller
{
    public function index()
    {
        $materis = Materi::latest()->get();
        return view('admin.materi.index', compact('materis'));
    }

    public function create()
    {
        return view('admin.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
        ]);

        $materi = Materi::create($request->only(['judul', 'isi']));

        // Generate PDF otomatis
        $pdf = Pdf::loadView('admin.materi.pdf', compact('materi'));
        $filename = 'materi_' . time() . '.pdf';
        $path = 'materi/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        $materi->update(['pdf_path' => $path]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('admin.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
        ]);

        $materi->update($request->only(['judul', 'isi']));

        // Regenerasi PDF
        $pdf = Pdf::loadView('admin.materi.pdf', compact('materi'));
        $filename = 'materi_' . time() . '.pdf';
        $path = 'materi/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        $materi->update(['pdf_path' => $path]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->pdf_path && Storage::disk('public')->exists($materi->pdf_path)) {
            Storage::disk('public')->delete($materi->pdf_path);
        }

        $materi->delete();
        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function showPdf($id)
    {
        $materi = Materi::findOrFail($id);
        return response()->file(storage_path('app/public/' . $materi->pdf_path));
    }
}
