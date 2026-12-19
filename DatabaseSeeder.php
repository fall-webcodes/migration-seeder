<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $pemilik = User::firstOrCreate(['username' => 'pemilik'], ['nama' => 'Ibu Salfa', 'password' => 'salfa123', 'peran' => 'pemilik', 'status' => 'aktif']);
        $kasir = User::firstOrCreate(['username' => 'kasir'], ['nama' => 'Kasir Warung', 'password' => 'salfa123', 'peran' => 'karyawan', 'status' => 'aktif']);

        
        if (Menu::count() > 0) {
            return;
        }

        // Daftar menu contoh. Sesuaikan nama dan harga dengan papan menu warung yang sebenarnya.
        $menu = [
            ['Mie Ayam Biasa', 'Mie Ayam', 12000, 'Mie, ayam cincang, sawi, bawang goreng'],
            ['Mie Ayam Bakso', 'Mie Ayam', 15000, 'Mie ayam dengan bakso'],
            ['Mie Ayam Ceker', 'Mie Ayam', 15000, 'Mie ayam dengan ceker empuk'],
            ['Mie Ayam Komplit', 'Mie Ayam', 20000, 'Bakso, ceker, dan pangsit'],
            ['Bakso Urat', 'Bakso', 16000, null],
            ['Bakso Urat + Tetelan', 'Bakso', 23000, null],
            ['Bakso Urat + Tunjang', 'Bakso', 28000, null],
            ['Bakso Daging', 'Bakso', 15000, null],
            ['Bakso Daging + Tetelan', 'Bakso', 20000, null],
            ['Bakso Daging + Tunjang', 'Bakso', 25000, null],
            ['Bakso Telur', 'Bakso', 15000, null],
            ['Bakso Telur + Tetelan', 'Bakso', 20000, null],
            ['Bakso Telur + Tunjang', 'Bakso', 25000, null],
            ['Es Jeruk', 'Minuman', 5000, null],
            ['Es Teh', 'Minuman', 5000, null],
            ['Kopi Susu', 'Minuman', 5000, null],
            ['Es Susu', 'Minuman', 5000, null],
            ['Nutrisari', 'Minuman', 5000, null],
            ['Teh Tubruk', 'Minuman', 3000, null],
            ['Pangsit Goreng', 'Tambahan', 2000, null],
            ['Kerupuk', 'Tambahan', 1000, null],
        ];
        foreach ($menu as [$nama, $kat, $harga, $desc]) {
            Menu::create(['nama_menu' => $nama, 'kategori' => $kat, 'harga' => $harga, 'deskripsi' => $desc, 'status_tersedia' => true]);
        }

        if (env('SEED_DEMO', true) && Transaksi::count() === 0) {
            $this->dataContoh($pemilik, $kasir);
        }
    }

    /** Riwayat 14 hari supaya dashboard dan laporan langsung terisi saat dicoba. */
    private function dataContoh(User $pemilik, User $kasir): void
    {
        mt_srand(2026);
        $menus = Menu::all();

        for ($h = 13; $h >= 0; $h--) {
            $hari = Carbon::today()->subDays($h);
            $jumlahTrx = mt_rand(14, 32);
            $urut = 0;

            for ($i = 0; $i < $jumlahTrx; $i++) {
                $waktu = $hari->copy()->setTime(mt_rand(9, 20), mt_rand(0, 59));
                if ($waktu->isFuture()) {
                    continue;
                }

                $pilihan = $menus->random(mt_rand(1, 3));
                $total = 0;
                $baris = [];
                foreach ($pilihan as $m) {
                    $qty = mt_rand(1, 2);
                    $baris[] = [$m, $qty];
                    $total += $m->harga * $qty;
                }

                $qris = mt_rand(1, 100) <= 25;
                $bayar = $qris ? $total : (int) (ceil($total / 5000) * 5000);

                $trx = Transaksi::create([
                    'kode' => 'TRX-' . $waktu->format('Ymd') . '-' . str_pad((string) (++$urut), 3, '0', STR_PAD_LEFT),
                    'user_id' => $kasir->id,
                    'tanggal_transaksi' => $waktu,
                    'total_harga' => $total,
                    'metode_bayar' => $qris ? 'qris' : 'tunai',
                    'nominal_bayar' => $bayar,
                    'kembalian' => $bayar - $total,
                    'status' => 'selesai',
                ]);

                foreach ($baris as [$m, $qty]) {
                    DetailTransaksi::create([
                        'transaksi_id' => $trx->id, 'menu_id' => $m->id, 'nama_menu' => $m->nama_menu,
                        'jumlah' => $qty, 'harga_satuan' => $m->harga, 'subtotal' => $m->harga * $qty,
                    ]);
                }

                Pemasukan::create([
                    'transaksi_id' => $trx->id, 'tanggal' => $hari, 'jumlah' => $total,
                    'keterangan' => 'Penjualan ' . $trx->kode, 'kategori' => 'Penjualan ' . ($qris ? 'QRIS' : 'tunai'),
                ]);
            }

            Pengeluaran::create(['user_id' => $pemilik->id, 'tanggal' => $hari, 'jumlah' => mt_rand(180, 320) * 1000, 'keterangan' => 'Belanja bahan harian', 'kategori' => 'Belanja bahan']);
            if ($h % 4 === 0) {
                Pengeluaran::create(['user_id' => $pemilik->id, 'tanggal' => $hari, 'jumlah' => 22000, 'keterangan' => 'Isi gas 3 kg', 'kategori' => 'Gas & listrik']);
            }
        }
    }
}
