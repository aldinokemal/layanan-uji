# Spec: tarif kalibrasi

Method `hitungTarif(string $jenisAlat, int $jumlah): int` di `app/Services/TarifKalibrasi.php` mengembalikan total biaya kalibrasi dalam rupiah (bilangan bulat).

## Tarif per alat

| jenisAlat            | Rentang standar | Tarif per alat |
| -------------------- | --------------- | -------------- |
| `termometer_gelas`   | 0–100 °C        | Rp250.000      |
| `termometer_digital` | -50–200 °C      | Rp300.000      |
| `timbangan_analitik` | 0–220 g         | Rp400.000      |
| `jangka_sorong`      | 0–150 mm        | Rp150.000      |

## Acceptance criteria

1. 2 termometer gelas (0–100 °C) menghasilkan `500000`.
2. Jumlah alat 0 (atau kurang) ditolak dengan error yang pesannya menyebut "minimal 1".
3. Jenis alat yang tidak ada di tabel ditolak dengan error yang menyebut nama jenis alatnya. Tidak boleh menghasilkan 0.

## Di luar lingkup

- Diskon, pajak, dan biaya kirim.
- Tarif berbeda untuk rentang di luar rentang standar.
