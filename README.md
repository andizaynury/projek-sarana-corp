# Absensi Karyawan OS

PHP native + SQLite. Tanpa framework, tanpa composer.

## Kebutuhan
- PHP 7.4 atau lebih baru (atau XAMPP)
- Ekstensi pdo_sqlite aktif

## Cara menjalankan

### Opsi A: server bawaan PHP
1. Ekstrak ZIP.
2. Buka terminal di folder `absensi-os`.
3. Jalankan: `php -S localhost:8000 -t public`
4. Buka http://localhost:8000

### Opsi B: XAMPP
1. Salin folder `absensi-os` ke `C:\xampp\htdocs\`
2. Jalankan Apache di XAMPP Control Panel (MySQL tidak perlu).
3. Buka http://localhost/absensi-os/public/

Database `data/absensi.sqlite` dan data karyawan dibuat otomatis saat pertama dibuka.

### Membuka dari ponsel
1. Ponsel dan komputer harus satu jaringan Wi-Fi.
2. Opsi A: jalankan `php -S 0.0.0.0:8000 -t public`
3. Cek IP komputer (`ipconfig`), lalu buka `http://IP-KOMPUTER:8000` di ponsel.
   Izinkan di firewall jika diminta.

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

## Referensi / dokumentasi
- PDO: https://www.php.net/manual/en/book.pdo.php
- PDO SQLite: https://www.php.net/manual/en/ref.pdo-sqlite.php
- Prepared statement: https://www.php.net/manual/en/pdo.prepare.php
- Session: https://www.php.net/manual/en/book.session.php
- htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
- date: https://www.php.net/manual/en/function.date.php
- Zona waktu: https://www.php.net/manual/en/function.date-default-timezone-set.php
- Server bawaan PHP: https://www.php.net/manual/en/features.commandline.webserver.php
- SQLite CREATE TABLE (UNIQUE): https://www.sqlite.org/lang_createtable.html
- SQLite INSERT OR IGNORE: https://www.sqlite.org/lang_conflict.html
- CSRF: https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
- Media query CSS: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_media_queries
