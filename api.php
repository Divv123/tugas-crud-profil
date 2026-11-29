<?php
// api.php — mengambil semua konten profil dari database (JSON) untuk index.html
require 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');

$tabel = ['biodata', 'pendidikan', 'pengalaman', 'keahlian', 'publikasi', 'hobi', 'sosmed'];
$hasil = [];
foreach ($tabel as $t) {
    $q = mysqli_query($koneksi, "SELECT * FROM `$t` ORDER BY id");
    $hasil[$t] = $q ? mysqli_fetch_all($q, MYSQLI_ASSOC) : [];
}
echo json_encode($hasil, JSON_UNESCAPED_UNICODE);
