<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'staf') {
    die("Akses ditolak");
}

$id = (int)($_GET['id'] ?? 0);
$p = mysqli_query($conn, "SELECT * FROM shu_periode WHERE id_periode=$id LIMIT 1");
$periode = mysqli_fetch_assoc($p);
if (!$periode) die("Periode tidak ditemukan");

$data = [];
$q = mysqli_query($conn, "
    SELECT sa.*, u.nama AS nama, a.nomor_anggota
    FROM shu_anggota sa
    JOIN anggota a ON a.id_anggota=sa.id_anggota
    JOIN users u ON u.id_user=a.id_user
    WHERE sa.id_periode=$id
    ORDER BY u.nama ASC
");
while($r=mysqli_fetch_assoc($q)) $data[]=$r;

function rupiah($angka){ return 'Rp '.number_format((float)$angka,0,',','.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Print SHU</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { padding:24px; }
@media print { .no-print { display:none; } }
</style>
</head>
<body>
<div class="no-print mb-3">
  <button onclick="window.print()" class="btn btn-dark">Print</button>
  <a href="shu_detail.php?id=<?= $id ?>" class="btn btn-secondary">Kembali</a>
</div>

<h5>Laporan Pembagian SHU & Deviden</h5>
<div class="text-muted mb-3">Periode: <b><?= htmlspecialchars($periode['periode']) ?></b> (<?= $periode['tgl_mulai'] ?> s/d <?= $periode['tgl_selesai'] ?>)</div>

<table class="table table-bordered table-sm">
  <thead class="table-dark">
    <tr>
      <th>No Anggota</th>
      <th>Nama</th>
      <th>Jasa Modal</th>
      <th>Jasa Usaha</th>
      <th>Total SHU</th>
      <th>Deviden</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($data as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['nomor_anggota']) ?></td>
      <td><?= htmlspecialchars($row['nama']) ?></td>
      <td><?= rupiah($row['jasa_modal']) ?></td>
      <td><?= rupiah($row['jasa_usaha']) ?></td>
      <td><b><?= rupiah($row['total_shu']) ?></b></td>
      <td><?= rupiah($row['deviden']) ?></td>
      <td><?= ((int)$row['status_bayar']===1) ? 'Dibayar' : 'Belum' ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(count($data)==0): ?>
    <tr><td colspan="7" class="text-center text-muted">Data belum digenerate.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<script>window.print();</script>
</body>
</html>
