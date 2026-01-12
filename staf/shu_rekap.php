<?php
require '../auth/auth_staf.php';
require '../config/database.php';

include 'layout/header.php';
include 'layout/sidebar.php';

$id = (int)($_GET['id'] ?? 0);
$p = mysqli_query($conn, "SELECT * FROM shu_periode WHERE id_periode=$id LIMIT 1");
$periode = mysqli_fetch_assoc($p);
if (!$periode) die("Periode tidak ditemukan");

/* statistik */
$stats = [
    'total_anggota' => 0,
    'dibayar' => 0,
    'belum' => 0,
    'total_shu' => 0,
    'total_deviden' => 0
];

$qStat = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total_anggota,
        SUM(CASE WHEN status_bayar=1 THEN 1 ELSE 0 END) AS dibayar,
        SUM(CASE WHEN status_bayar=0 THEN 1 ELSE 0 END) AS belum,
        COALESCE(SUM(total_shu),0) AS total_shu,
        COALESCE(SUM(deviden),0) AS total_deviden
    FROM shu_anggota
    WHERE id_periode=$id
");
if ($qStat) $stats = mysqli_fetch_assoc($qStat);

/* data */
$data = [];
$q = mysqli_query($conn, "
    SELECT sa.*, u.nama AS nama, a.nomor_anggota
    FROM shu_anggota sa
    JOIN anggota a ON a.id_anggota=sa.id_anggota
    JOIN users u ON u.id_user=a.id_user
    WHERE sa.id_periode=$id
    ORDER BY u.nama ASC
");
while ($r = mysqli_fetch_assoc($q)) $data[] = $r;

function rupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}
?>

<h4 class="fw-bold mb-2">Rekap Pembayaran SHU</h4>
<p class="text-muted mb-4">
    Periode: <b><?= htmlspecialchars($periode['periode']) ?></b> (<?= $periode['tgl_mulai'] ?> s/d <?= $periode['tgl_selesai'] ?>)
</p>

<div class="mb-3 d-flex gap-2">
    <a href="shu_detail.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    <a href="shu_print.php?id=<?= $id ?>" target="_blank" class="btn btn-dark btn-sm">Print</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Anggota</small>
                <h5 class="mb-0"><?= (int)$stats['total_anggota'] ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Sudah Dibayar</small>
                <h5 class="mb-0 text-success"><?= (int)$stats['dibayar'] ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Belum Dibayar</small>
                <h5 class="mb-0 text-warning"><?= (int)$stats['belum'] ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total SHU Dibagikan</small>
                <div class="fw-bold"><?= rupiah($stats['total_shu']) ?></div>
                <small class="text-muted">Total Deviden: <?= rupiah($stats['total_deviden']) ?></small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No Anggota</th>
                        <th>Nama</th>
                        <th>Total SHU</th>
                        <th>Deviden</th>
                        <th>Status</th>
                        <th style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nomor_anggota']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><b><?= rupiah($row['total_shu']) ?></b></td>
                                <td><?= rupiah($row['deviden']) ?></td>
                                <td>
                                    <?= ((int)$row['status_bayar'] === 1)
                                        ? '<span class="badge bg-success">Dibayar</span>'
                                        : '<span class="badge bg-warning text-dark">Belum</span>'; ?>
                                    <?php if ((int)$row['status_bayar'] === 1 && !empty($row['tanggal_bayar'])): ?>
                                        <br><small class="text-muted"><?= $row['tanggal_bayar'] ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$row['status_bayar'] !== 1): ?>
                                        <a class="btn btn-sm btn-success"
                                           href="shu_bayar.php?id=<?= (int)$row['id_shu'] ?>"
                                           onclick="return confirm('Tandai SHU anggota ini sudah dibayar?')">
                                            Bayar
                                        </a>
                                    <?php endif; ?>

                                    <a class="btn btn-sm btn-dark" target="_blank"
                                       href="../admin/shu_slip.php?id_shu=<?= (int)$row['id_shu'] ?>">
                                        Slip
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data belum tersedia.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include 'layout/footer.php'; ?>
