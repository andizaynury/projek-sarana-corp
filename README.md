link demo: https://projek-sarana-corp-production.up.railway.app/

# teknologi
PHP native + SQLite

## Kebutuhan
- PHP 7.4
- Ekstensi pdo_sqlite aktif

## Panduan:

### xamp/laragon
1. buka terminal di dalam laragon/xamp jika laragon `C:\laragon\www` lalu jalankan prompt ini `git clone https://github.com/andizaynury/projek-sarana-corp.git`
2. lalu `cd projek-saran-corp`
3. sebelum buka di browser jalankan dulu laragon/xamp
4. lalu Buka `http://localhost/projek-sarana-corp/public/`

Database `data/absensi.sqlite` dan data karyawan dibuat otomatis saat pertama dibuka.

## Cara pakai
1. Pilih nama karyawan.
2. Tekan "Absen masuk" saat datang, "Absen pulang" saat selesai.
3. Lihat "Riwayat dan rekap", filter berdasarkan tanggal dan/atau site.
4. Daftar karyawan ada di bagian "Data karyawan".

## Aturan validasi
- Absen masuk hanya sekali per karyawan per hari.
- Absen pulang hanya sekali per hari.
- Absen pulang ditolak jika belum absen masuk.
- Tanggal dan jam diambil dari server (WIB).

## Skenario uji
| Langkah | Hasil yang diharapkan |
|---|---|
| Pulang tanpa masuk | Ditolak |
| Masuk | Berhasil |
| Masuk lagi | Ditolak |
| Pulang | Berhasil |
| Pulang lagi | Ditolak |
| Filter tanggal/site | Data sesuai filter |

## Mengubah data
- Tambah karyawan: tambahkan baris di `config.php`.
- Ubah/hapus karyawan atau reset: hapus `data/absensi.sqlite` (semua riwayat ikut hilang).

## Keterbatasan
- Belum ada login, jadi siapa pun bisa memilih nama siapa pun.
- "Lokasi" berarti site penempatan karyawan, bukan verifikasi GPS.
- Shift malam yang melewati pukul 00.00 belum didukung.
- Untuk dipakai online: arahkan document root ke folder `public`.