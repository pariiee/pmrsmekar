<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranPMR;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranPMRAdminController extends Controller
{
    public function index()
    {
        $pendaftaran = PendaftaranPMR::latest()->paginate(10);
        return view('admin.pmr.index', compact('pendaftaran'));
    }

    public function show($id)
    {
        $data = PendaftaranPMR::findOrFail($id);
        return view('admin.pmr.show', compact('data'));
    }

    public function pdf($id)
    {
        $data = PendaftaranPMR::findOrFail($id);
        $pdf = Pdf::loadView('admin.pmr.pdf', compact('data'));
        return $pdf->download('Pendaftaran_' . $data->nama_lengkap . '.pdf');
    }
}
