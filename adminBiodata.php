<?php
// adminBiodata.php — CRUD all-in-one untuk tabel `biodata` (tambah, tampil, ubah, hapus)
require 'koneksi.php';

$tabel  = 'biodata';
$fields = [
    'nim' => ['NIM', 'text'],
    'nama' => ['NAMA', 'text'],
    'agama' => ['AGAMA', 'text'],
    'tanggal_lahir' => ['TANGGAL LAHIR', 'date'],
    'tempat_lahir' => ['TEMPAT LAHIR', 'text'],
];
$kolom  = array_keys($fields);

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ---------- PROSES (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);
    $nilai = [];
    foreach ($kolom as $k) { $nilai[] = trim($_POST[$k] ?? ''); }

    if ($aksi === 'simpan') {                       // CREATE
        $ph  = implode(',', array_fill(0, count($kolom), '?'));
        $sql = "INSERT INTO `$tabel` (`" . implode('`,`', $kolom) . "`) VALUES ($ph)";
        $st  = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($st, str_repeat('s', count($kolom)), ...$nilai);
        mysqli_stmt_execute($st);
    } elseif ($aksi === 'ubah') {                   // UPDATE
        $set = implode(',', array_map(fn($k) => "`$k`=?", $kolom));
        $st  = mysqli_prepare($koneksi, "UPDATE `$tabel` SET $set WHERE id=?");
        $nilai[] = $id;
        mysqli_stmt_bind_param($st, str_repeat('s', count($kolom)) . 'i', ...$nilai);
        mysqli_stmt_execute($st);
    } elseif ($aksi === 'hapus') {                  // DELETE
        $st = mysqli_prepare($koneksi, "DELETE FROM `$tabel` WHERE id=?");
        mysqli_stmt_bind_param($st, 'i', $id);
        mysqli_stmt_execute($st);
    }
    header('Location: ' . basename(__FILE__));
    exit;
}

// ---------- MODE UBAH: ambil data yang dipilih ----------
$edit = null;
if (isset($_GET['ubah'])) {
    $id = (int)$_GET['ubah'];
    $st = mysqli_prepare($koneksi, "SELECT * FROM `$tabel` WHERE id=?");
    mysqli_stmt_bind_param($st, 'i', $id);
    mysqli_stmt_execute($st);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
}

// ---------- READ ----------
$data = mysqli_query($koneksi, "SELECT * FROM `$tabel` ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Biodata</title>
<style>
  body { font-family: "Times New Roman", serif; font-size: 13px; margin: 16px; }
  table { border-collapse: collapse; }
  td, th { border: 1px solid #333; padding: 3px 6px; }
  .form td, .form th { border: 0; text-align: right; }
  .form input[type=text], .form input[type=date] { width: 220px; }
  .aksi { display: flex; gap: 2px; }
  .aksi form { margin: 0; }
  .tabelnav a { margin-right: 8px; }
</style>
</head>
<body>
<p class="tabelnav"><a href="index.html">&laquo; Halaman Profil</a> | <a href="adminBiodata.php">Biodata</a> | <a href="adminPendidikan.php">Pendidikan</a> | <a href="adminPengalaman.php">Pengalaman</a> | <a href="adminKeahlian.php">Keahlian</a> | <a href="adminPublikasi.php">Publikasi</a> | <a href="adminHobi.php">Hobi</a> | <a href="adminSosmed.php">Sosmed</a></p>

<h4><?= $edit ? 'FORM UBAH DATA' : 'FORM TAMBAH DATA' ?></h4>
<form method="post">
  <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'simpan' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
  <table class="form">
<?php foreach ($fields as $k => [$label, $tipe]): ?>
    <tr>
      <td><?= h($label) ?> :</td>
      <td><input type="<?= $tipe ?>" name="<?= $k ?>" required value="<?= $edit ? h($edit[$k]) : '' ?>"></td>
    </tr>
<?php endforeach; ?>
    <tr>
      <td></td>
      <td style="text-align:right">
        <?php if ($edit): ?>
          <a href="<?= basename(__FILE__) ?>"><button type="button">BATAL</button></a>
          <button type="submit">UBAH</button>
        <?php else: ?>
          <button type="submit">SIMPAN</button>
        <?php endif; ?>
      </td>
    </tr>
  </table>
</form>
<br>
<table>
  <tr>
    <th>NO</th>
<?php foreach ($fields as [$label, $tipe]): ?>
    <th><?= h($label) ?></th>
<?php endforeach; ?>
    <th>KELOLA</th>
  </tr>
<?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
  <tr>
    <td><?= $no++ ?></td>
<?php foreach ($kolom as $k): ?>
    <td><?= h($r[$k]) ?></td>
<?php endforeach; ?>
    <td>
      <div class="aksi">
        <a href="?ubah=<?= (int)$r['id'] ?>"><button type="button">UBAH</button></a>
        <form method="post" onsubmit="return confirm('Hapus data ini?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button type="submit">HAPUS</button>
        </form>
      </div>
    </td>
  </tr>
<?php endwhile; ?>
</table>
</body>
</html>
