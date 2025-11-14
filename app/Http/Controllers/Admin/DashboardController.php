<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard untuk admin & super-admin
     */
    public function index()
    {
        $user = auth()->user();

        // Hanya admin & super-admin yang boleh masuk
        if (!in_array($user->role, ['admin', 'super-admin'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $greeting = $user->role === 'super-admin'
            ? 'Selamat datang Super Admin 👑'
            : 'Selamat datang Admin 👋';

        return view('admin.dashboard.index', compact('greeting', 'user'));
    }
}
