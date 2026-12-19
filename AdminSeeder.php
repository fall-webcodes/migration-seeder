<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        if (! $admin) {
            User::create([
                'nama'     => 'Administrator',
                'username' => 'admin',
                'password' => 'admin123',
                'peran'    => 'admin',
                'status'   => 'aktif',
            ]);

            return;
        }

        // Akun "admin" sudah ada: pastikan perannya admin dan aktif, password tidak diubah.
        $admin->update(['peran' => 'admin', 'status' => 'aktif']);
    }
}
