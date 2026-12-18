# layanan-uji

Repo latihan untuk pelatihan **AI untuk Developer · Part 2** (Claude Code). Aplikasinya fiktif: permohonan uji dan kalibrasi dengan status sampel (contoh `UJI-017`), tarif kalibrasi, dan database SQLite berisi 300.000 data contoh. Dibuat dengan **Laravel 13**.

Beberapa hal **sengaja dibuat tidak sempurna** untuk bahan demo: ada bug, query lambat, format tanggal yang ditulis manual, dan fungsi tarif yang belum ada. Jangan diperbaiki sebelum sesi.

## Persiapan (sekali, sebelum sesi)

Butuh **PHP 8.3+** (ekstensi `pdo_sqlite`, `mbstring`, `xml`), **Composer**, dan git. Tidak perlu Node.js, MySQL, atau sqlite3 CLI.

```bash
git clone https://github.com/aldinokemal/layanan-uji.git
cd layanan-uji
composer install
composer run setup     # .env, APP_KEY, migrasi, isi 300.000 data contoh
php artisan test       # harus 7 tes lolos
php artisan serve      # buka http://localhost:8000
```

`make setup`, `make test`, dan `make run` juga tersedia. Di Windows tanpa `make`, pakai perintah di atas.

Untuk demo hook, pasang juga `jq` (`brew install jq`, `sudo apt install jq`, atau `winget install jqlang.jq`).

## Peta demo

| Slide | Titik awal | Yang terjadi | Branch solusi |
|---|---|---|---|
| Latihan Blok 1 (rewind) | `resources/views/permohonan/` | Tombol "Kirim" diganti; nama variabel di folder `form/` sengaja tidak konsisten untuk prompt B | - |
| Demo plan mode & spec | `docs/spec/` | Fitur notifikasi email saat status berubah belum ada (`MAIL_MAILER=log`) | - |
| Demo TDD | `app/Services/TarifKalibrasi.php`, `docs/spec/tarif.md` | `hitungTarif()` belum diimplementasikan, belum ada tesnya | `solusi/tdd` |
| Latihan debugging | `docs/laporan-bug/UJI-017.md` | Klik "Selesai uji" di UJI-017, status tetap "Dalam pengujian" | `solusi/debug` |
| Latihan refactor besar | `resources/views/permohonan/index.blade.php`, `show.blade.php`, `LaporanController`, `Kuitansi` | Format tanggal ditulis manual di empat tempat dengan gaya berbeda | - |
| Latihan input visual | `resources/views/components/form/` | Komponen form yang harus dipakai ulang | - |
| Latihan database | http://localhost:8000/permohonan | Halaman daftar butuh sekitar 0,7 detik; belum ada index dan ada N+1 | `solusi/db` |
| Demo hooks | `.claude/` | Belum ada hook. Pint sudah terpasang, `.env` ada untuk diuji blokir | `solusi/hooks` |
| Demo verification loop | http://localhost:8000/permohonan/baru | Form belum punya validasi (form kosong memicu error 500) | - |
| Demo kerja paralel | repo ini | Tambahkan `.claude/worktrees/` ke `.gitignore` dan buat `.worktreeinclude` saat demo | - |
| Code review | `REVIEW.md` | Aturan review tim untuk `/code-review` | - |
| Latihan plugin | `.claude/skills/tinjau-sertifikasi/` | Skill dan hook dibungkus jadi plugin `bbspjikkp-dev` | `solusi/plugin` |

Branch solusi adalah cadangan kalau demo live macet: `git switch solusi/db` lalu tunjukkan hasilnya.

## Mengembalikan ke kondisi awal setelah demo

```bash
git switch main
git stash -u                    # simpan perubahan demo, atau: git restore . && git clean -fd
php artisan migrate:fresh --seed  # skema dan data contoh kembali seperti awal
php artisan cache:clear           # bug UJI-017 memakai cache database
```

## Plugin bbspjikkp-dev (branch `solusi/plugin`)

Di branch ini, skill dan hook sudah dibungkus jadi plugin `bbspjikkp-dev/`, dan root repo berisi marketplace `bbspjikkp-plugins`.

```bash
claude --plugin-dir ./bbspjikkp-dev          # uji tanpa marketplace
claude plugin validate .                     # validasi marketplace dan plugin
```

Pasang dari GitHub (di sesi Claude Code):

```
/plugin marketplace add https://github.com/aldinokemal/layanan-uji.git#solusi/plugin
/plugin install bbspjikkp-dev@bbspjikkp-plugins
```
