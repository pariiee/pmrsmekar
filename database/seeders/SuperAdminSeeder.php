<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'gabutmen5@gmail.com')->first();

        if (!$user) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'gabutmen5@gmail.com',
                'password' => Hash::make('passwordadm'),
                'role' => 'super-admin',
            ]);

            $this->command->info('✅ Akun Super Admin berhasil dibuat.');
        } else {
            $this->command->warn('⚠️ Akun Super Admin sudah ada.');
        }
    }
}
