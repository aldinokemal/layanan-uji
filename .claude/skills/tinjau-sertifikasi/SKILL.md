---
name: tinjau-sertifikasi
description: Tinjau draf sertifikat kalibrasi atau laporan hasil uji sebelum diterbitkan. Pakai saat user meminta cek, review, atau tinjau sertifikat.
---

# Tinjau sertifikat kalibrasi

Periksa draf sertifikat yang diberikan user. Jangan mengubah isinya; laporkan temuan saja.

## Yang diperiksa

1. Identitas: nomor sertifikat, kode permohonan (format `UJI-NNN`), nama dan alamat pemohon.
2. Alat: jenis alat, merek/tipe, nomor seri, rentang ukur.
3. Hasil: setiap titik ukur punya nilai koreksi dan ketidakpastian, lengkap dengan satuan.
4. Tanggal: tanggal kalibrasi tidak lebih lambat dari tanggal terbit.
5. Pengesahan: nama dan jabatan penandatangan ada.

## Format jawaban

- Tabel: nomor, bagian, temuan, tingkat (wajib diperbaiki / saran).
- Kalau tidak ada temuan wajib, katakan "Siap terbit" dan sebutkan apa saja yang sudah dicek.
- Jangan menebak nilai yang tidak tertulis. Tandai sebagai "tidak ada di draf".
