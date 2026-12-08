<?php
session_start();
require __DIR__ . '/../config.php';

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

$_SESSION['token'] ??= bin2hex(random_bytes(16));
$hariIni = date('Y-m-d');

// Proses absen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (string) ($_POST['karyawan_id'] ?? '');
    $aksi = $_POST['aksi'] ?? '';
    $jam  = date('H:i:s');

    $q = $db->prepare('SELECT nama FROM karyawan WHERE id = ?');
    $q->execute([$id]);
    $nama = $q->fetchColumn();

    $q = $db->prepare('SELECT jam_masuk, jam_pulang FROM absensi WHERE karyawan_id = ? AND tanggal = ?');
    $q->execute([$id, $hariIni]);
    $data = $q->fetch();

    $ok = false;
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $pesan = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($nama === false) {
        $pesan = 'Pilih karyawan terlebih dahulu.';
    } elseif ($aksi === 'masuk') {
        // INSERT OR IGNORE + UNIQUE: aman walau tombol ditekan dua kali
        $q = $db->prepare('INSERT OR IGNORE INTO absensi (karyawan_id, tanggal, jam_masuk) VALUES (?, ?, ?)');
        $q->execute([$id, $hariIni, $jam]);
        $ok = $q->rowCount() === 1;
        $pesan = $ok ? "$nama berhasil absen masuk pukul $jam."
                     : "$nama sudah absen masuk hari ini.";
    } elseif ($aksi === 'pulang') {
        $q = $db->prepare('UPDATE absensi SET jam_pulang = ? WHERE karyawan_id = ? AND tanggal = ? AND jam_pulang IS NULL');
        $q->execute([$jam, $id, $hariIni]);
        $ok = $q->rowCount() === 1;
        if ($ok) {
            $pesan = "$nama berhasil absen pulang pukul $jam.";
        } elseif (!$data) {
            $pesan = "$nama belum absen masuk hari ini, jadi belum bisa absen pulang.";
        } else {
            $pesan = "$nama sudah absen pulang hari ini.";
        }
    } else {
        $pesan = 'Aksi tidak dikenal.';
    }

    $_SESSION['flash'] = [$ok, $pesan];
    header('Location: index.php'); // mencegah kirim ulang saat refresh
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$q = $db->prepare('SELECT k.*, a.jam_masuk, a.jam_pulang FROM karyawan k
    LEFT JOIN absensi a ON a.karyawan_id = k.id AND a.tanggal = ? ORDER BY k.site, k.nama');
$q->execute([$hariIni]);
$karyawan = $q->fetchAll();
$sites = array_values(array_unique(array_column($karyawan, 'site')));

// Filter riwayat
$fTanggal = is_string($_GET['tanggal'] ?? null) ? $_GET['tanggal'] : '';
$fSite    = is_string($_GET['site'] ?? null) ? $_GET['site'] : '';
$where = [];
$param = [];
if ($fTanggal !== '') { $where[] = 'a.tanggal = ?'; $param[] = $fTanggal; }
if ($fSite !== '')    { $where[] = 'k.site = ?';    $param[] = $fSite; }

$sql = 'SELECT k.id, k.nama, k.site, a.tanggal, a.jam_masuk, a.jam_pulang
        FROM absensi a JOIN karyawan k ON k.id = a.karyawan_id';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$q = $db->prepare($sql . ' ORDER BY a.tanggal DESC, a.jam_masuk DESC');
$q->execute($param);
$riwayat = $q->fetchAll();
$selesai = count(array_filter($riwayat, fn($r) => $r['jam_pulang'] !== null));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Absensi Karyawan OS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Absensi Karyawan OS</h1>
  <p><?= date('d-m-Y') ?></p>
  <p id="jam" data-detik="<?= date('H') * 3600 + date('i') * 60 + (int) date('s') ?>"><?= date('H:i:s') ?></p>
  <p>WIB</p>
</header>
<main>
  <?php if ($flash): ?>
    <p class="pesan <?= $flash[0] ? 'sukses' : 'gagal' ?>" role="alert"><?= e($flash[1]) ?></p>
  <?php endif ?>

  <section>
    <h2>Absen hari ini</h2>
    <form method="post">
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <label for="karyawan">Nama karyawan</label>
      <select id="karyawan" name="karyawan_id" required>
        <option value="">Pilih nama Anda</option>
        <?php foreach ($karyawan as $k):
            $status = !$k['jam_masuk'] ? 'belum absen' : (!$k['jam_pulang'] ? 'sudah masuk' : 'sudah pulang'); ?>
          <option value="<?= e($k['id']) ?>"><?= e("{$k['id']} - {$k['nama']}, {$k['site']} ($status)") ?></option>
        <?php endforeach ?>
      </select>
      <div class="tombol">
        <button name="aksi" value="masuk" class="masuk">Absen masuk</button>
        <button name="aksi" value="pulang" class="pulang">Absen pulang</button>
      </div>
    </form>
  </section>

  <section id="riwayat">
    <h2>Riwayat dan rekap</h2>
    <form method="get" action="index.php#riwayat" class="filter">
      <label>Tanggal <input type="date" name="tanggal" value="<?= e($fTanggal) ?>"></label>
      <label>Site
        <select name="site">
          <option value="">Semua site</option>
          <?php foreach ($sites as $s): ?>
            <option <?= $s === $fSite ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach ?>
        </select>
      </label>
      <button>Terapkan filter</button>
      <a href="index.php#riwayat">Hapus filter</a>
    </form>
    <p>Total <b><?= count($riwayat) ?></b> catatan: <b><?= $selesai ?></b> lengkap, <b><?= count($riwayat) - $selesai ?></b> belum absen pulang.</p>
    <?php if (!$riwayat): ?>
      <p>Tidak ada data absensi untuk ditampilkan.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>Nama</th><th>Site</th><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
          <tr>
            <td data-label="Nama"><?= e($r['nama']) ?></td>
            <td data-label="Site"><?= e($r['site']) ?></td>
            <td data-label="Tanggal"><?= e(date('d-m-Y', strtotime($r['tanggal']))) ?></td>
            <td data-label="Jam masuk"><?= e($r['jam_masuk']) ?></td>
            <td data-label="Jam pulang"><?= e($r['jam_pulang'] ?? 'Belum') ?></td>
          </tr>
        <?php endforeach ?>
        </tbody>
      </table>
    <?php endif ?>
  </section>

  <section>
    <h2>Data karyawan</h2>
    <table>
      <thead><tr><th>ID</th><th>Nama lengkap</th><th>Site</th></tr></thead>
      <tbody>
      <?php foreach ($karyawan as $k): ?>
        <tr>
          <td data-label="ID"><?= e($k['id']) ?></td>
          <td data-label="Nama lengkap"><?= e($k['nama']) ?></td>
          <td data-label="Site"><?= e($k['site']) ?></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </section>
</main>
<script>
// Jam berjalan mengikuti waktu server, bukan waktu perangkat
const el = document.getElementById('jam'), awal = Number(el.dataset.detik), mulai = Date.now();
setInterval(() => {
  const t = (awal + Math.floor((Date.now() - mulai) / 1000)) % 86400;
  el.textContent = [t / 3600, t / 60 % 60, t % 60].map(n => String(Math.floor(n)).padStart(2, '0')).join(':');
}, 1000);
</script>
</body>
</html>
