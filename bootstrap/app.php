<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// ✅ Tambahkan ini di atas
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        /*
        |--------------------------------------------------------------------------
        | Middleware Kustom & Alias
        |--------------------------------------------------------------------------
        |
        | Di Laravel 11, kita mendaftarkan alias middleware di sini.
        | Middleware `role` akan digunakan untuk membatasi akses
        | berdasarkan peran pengguna (super-admin, admin, user).
        |
        | Contoh penggunaan di route:
        | Route::middleware(['auth', 'role:admin,super-admin'])->group(...);
        |
        */

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        /*
        |----------------------------------------------------------------------
        | Jika ingin middleware tertentu berjalan global (jarang diperlukan),
        | gunakan baris di bawah ini:
        |
        | $middleware->web(append: [SomeGlobalMiddleware::class]);
        |
        */
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Di sini kamu bisa custom handler error global kalau perlu
    })
    ->create();
