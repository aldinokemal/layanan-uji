# layanan-uji

Aplikasi web internal (fiktif) untuk permohonan uji dan kalibrasi. Repo latihan pelatihan "AI untuk Developer" Part 2.

## Stack
- PHP 8.3+, Laravel 13, Blade (tanpa Vite/npm), SQLite di `database/database.sqlite`.
- Tes memakai PHPUnit (`tests/Feature`, `tests/Unit`) dengan SQLite `:memory:` dan cache `array` (lihat `phpunit.xml`).

## Perintah
- Setup pertama kali: `composer install && composer run setup` (buat `.env`, key, migrasi, 300.000 data contoh)
- Jalankan aplikasi: `php artisan serve` lalu buka http://localhost:8000
- Tes: `make test` atau `php artisan test`
- Migrasi: `php artisan migrate`, rollback satu langkah: `php artisan migrate:rollback --step=1`
- Isi ulang data contoh: `php artisan migrate:fresh --seed`
- Jalankan SQL ke database lokal: `php artisan sql "<SQL>"` (sqlite3 CLI tidak dibutuhkan)
- Format: `./vendor/bin/pint <file>`
- Hapus cache aplikasi: `php artisan cache:clear`

## Struktur
- `app/Repositories/PermohonanRepository.php`: semua query permohonan (buat, ambil, ubah status, daftar)
- `app/Http/Controllers/`: controller tipis, tidak berisi query
- `app/Services/TarifKalibrasi.php`: tarif kalibrasi, spesifikasi di `docs/spec/tarif.md`
- `resources/views/components/form/`: komponen form bersama (`<x-form.input>`, `<x-form.pilihan>`, `<x-form.tombol>`)
- `resources/views/permohonan/`: halaman daftar, detail, dan form permohonan
- `database/migrations/`: setiap migrasi wajib punya `down()` yang benar-benar membalik `up()`

## Aturan
- Form baru memakai komponen di `resources/views/components/form/`. Jangan membuat style baru.
- Nama method dan variabel dalam bahasa Indonesia, camelCase.
- Validasi input memakai Form Request di `app/Http/Requests/`.
- Jangan mengedit `.env`. Konfigurasi baru ditambahkan ke `.env.example`.
- Perubahan perilaku harus disertai tes. Jalankan `php artisan test` sebelum menyatakan selesai.

## Git
- Satu tugas, satu branch (`fitur/...`, `perbaikan/...`). Jangan commit langsung ke `main`.
- Pesan commit: `<area>: <apa yang berubah>`, lalu baris kosong dan alasan perubahannya.
- Commit setelah tes lolos. PR berisi cara menguji dan hasil tes.
