<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Mengisi data contoh dalam jumlah besar supaya EXPLAIN di latihan database terasa.
// Datanya deterministik: sama di setiap laptop peserta.
class DatabaseSeeder extends Seeder
{
    private const JUMLAH = 300000;

    private int $s = 42;

    private function acak(int $n): int
    {
        $this->s = ($this->s * 1103515245 + 12345) % 2147483648;

        return $this->s % $n;
    }

    public function run(): void
    {
        $nama = ['Budi Santoso', 'Siti Aminah', 'Agus Wijaya', 'Dewi Lestari', 'Rina Marlina', 'Joko Susilo'];
        $instansi = ['PT Kulit Jaya', 'CV Sepatu Makmur', 'PT Karet Nusantara', 'UD Plastik Sejahtera'];
        $statusAcak = ['diterima', 'dalam_pengujian', 'dalam_pengujian', 'selesai_uji', 'selesai_uji', 'selesai_uji', 'dibatalkan'];
        $alat = [
            ['termometer_gelas', '0-100 C'],
            ['termometer_digital', '-50-200 C'],
            ['timbangan_analitik', '0-220 g'],
            ['jangka_sorong', '0-150 mm'],
        ];

        DB::table('pembayaran')->delete();
        DB::table('sampel')->delete();
        DB::table('permohonan')->delete();

        $awal = strtotime('2023-01-02 08:00:00');
        $ukuranBatch = 1000;
        DB::transaction(function () use ($nama, $instansi, $statusAcak, $alat, $awal, $ukuranBatch) {
            for ($mulai = 1; $mulai <= self::JUMLAH; $mulai += $ukuranBatch) {
                $p = $s = $b = [];
                for ($i = $mulai; $i < $mulai + $ukuranBatch && $i <= self::JUMLAH; $i++) {
                    $masuk = $awal + $i * 11 * 60;
                    // UJI-017 dipakai di latihan debugging: mulai dari status dalam_pengujian.
                    $status = $i === 17 ? 'dalam_pengujian' : $statusAcak[$this->acak(count($statusAcak))];
                    $selesai = $status === 'selesai_uji' ? date('Y-m-d H:i:s', $masuk + 3 * 86400) : null;
                    $p[] = [
                        'id' => $i,
                        'kode' => sprintf('UJI-%03d', $i),
                        'nama_pemohon' => $nama[$this->acak(count($nama))],
                        'instansi' => $instansi[$this->acak(count($instansi))],
                        'jenis_uji' => $this->acak(4) ? 'kalibrasi' : 'pengujian',
                        'status' => $status,
                        'tanggal_masuk' => date('Y-m-d H:i:s', $masuk),
                        'tanggal_selesai' => $selesai,
                    ];
                    [$jenis, $rentang] = $i === 17 ? $alat[0] : $alat[$this->acak(count($alat))];
                    $s[] = ['permohonan_id' => $i, 'jenis_alat' => $jenis, 'rentang' => $rentang, 'jumlah' => $i === 17 ? 2 : 1 + $this->acak(5)];
                    if ($selesai) {
                        $b[] = ['permohonan_id' => $i, 'jumlah' => 250000 * (1 + $this->acak(3)), 'dibayar_pada' => $selesai];
                    }
                }
                DB::table('permohonan')->insert($p);
                DB::table('sampel')->insert($s);
                if ($b) {
                    DB::table('pembayaran')->insert($b);
                }
            }
        });

        $this->command?->info('seed: '.number_format(self::JUMLAH, 0, ',', '.').' permohonan');
    }
}
