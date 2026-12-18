# Aturan review layanan-uji

- Query baru ditulis di repository (`app/Repositories/`), bukan di controller atau Blade.
- Tidak boleh ada N+1 query di halaman daftar: relasi yang ditampilkan di-eager load.
- Output di Blade memakai `{{ }}`. `{!! !!}` hanya untuk HTML yang sudah pasti aman, dengan komentar alasannya.
- Query mentah memakai binding (`?`), tidak pernah string yang digabung.
- Migrasi baru wajib punya `down()` yang benar-benar membalik `up()`.
- Perubahan tarif harus sesuai `docs/spec/tarif.md`; kalau spec berubah, ubah spec di PR yang sama.
