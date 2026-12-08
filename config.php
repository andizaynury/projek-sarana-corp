<?php
date_default_timezone_set('Asia/Jakarta'); // WIB

$db = new PDO('sqlite:' . __DIR__ . '/data/absensi.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$db->exec('CREATE TABLE IF NOT EXISTS karyawan (
    id TEXT PRIMARY KEY, nama TEXT NOT NULL, site TEXT NOT NULL)');
// UNIQUE: satu karyawan hanya punya satu baris absensi per tanggal
$db->exec('CREATE TABLE IF NOT EXISTS absensi (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    karyawan_id TEXT NOT NULL REFERENCES karyawan(id),
    tanggal TEXT NOT NULL, jam_masuk TEXT NOT NULL, jam_pulang TEXT,
    UNIQUE (karyawan_id, tanggal))');

// Data awal karyawan fiktif
$seed = $db->prepare('INSERT OR IGNORE INTO karyawan VALUES (?, ?, ?)');
foreach ([
    ['OS001', 'Andi Pratama', 'Site Jakarta'],
    ['OS002', 'Siti Rahmawati', 'Site Jakarta'],
    ['OS003', 'Budi Santoso', 'Site Jakarta'],
    ['OS004', 'Dewi Lestari', 'Site Surabaya'],
    ['OS005', 'Rizky Maulana', 'Site Surabaya'],
    ['OS006', 'Nur Aini', 'Site Surabaya'],
] as $k) {
    $seed->execute($k);
}
