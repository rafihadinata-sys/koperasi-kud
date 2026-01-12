<?php
require '../auth/auth_staf.php';
require '../config/database.php';

include 'layout/header.php';
include 'layout/sidebar.php';

/*
|--------------------------------------------------
| Daftar Periode SHU
|--------------------------------------------------
*/
$periodes = [];
$q = mysqli_query($conn, "SELECT * FROM shu_periode ORDER BY tgl_selesai DESC");
while ($r = mysqli_fetch_assoc($q)) $periodes[] = $r;

function rupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}
?>

<h4 class="fw-bold mb-2">SHU & Deviden</h4>
<p class="text-muted mb-4">
    Rekap pembagian SHU & deviden per periode (khusus staf keuangan).
</p>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px;">No</th>
                        <th>Periode</th>
                        <th>Tanggal</th>
                        <th>SHU Total</th>
                        <th>% Modal</th>
                        <th>% Usaha</th>
                        <th>Status</th>
                        <th style="width:260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($periodes) > 0): ?>
                        <?php $no = 1; foreach ($periodes as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><b><?= htmlspecialchars($p['periode']) ?></b></td>
                                <td><?= $p['tgl_mulai'] ?> s/d <?= $p['tgl_selesai'] ?></td>
                                <td><?= rupiah($p['shu_total']) ?></td>
                                <td><?= number_format((float)$p['persen_jasa_modal'], 2) ?>%</td>
                                <td><?= number_format((float)$p['persen_jasa_usaha'], 2) ?>%</td>
                                <td>
                                    <?php
                                    // status aman (karena tidak semua DB punya kolom generated)
                                    if (isset($p['generated'])) {
                                        echo ((int)$p['generated'] === 1)
                                            ? '<span class="badge bg-success">GENERATED</span>'
                                            : '<span class="badge bg-warning text-dark">BELUM</span>';
                                    } else {
                                        // fallback jika pakai kolom status (draft/generated)
                                        echo (!empty($p['status']) && $p['status'] === 'generated')
                                            ? '<span class="badge bg-success">GENERATED</span>'
                                            : '<span class="badge bg-warning text-dark">BELUM</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-primary" href="shu_detail.php?id=<?= (int)$p['id_periode'] ?>">
                                        Detail
                                    </a>
                                    <a class="btn btn-sm btn-success" href="shu_rekap.php?id=<?= (int)$p['id_periode'] ?>">
                                        Rekap
                                    </a>
                                    <a class="btn btn-sm btn-dark" target="_blank" href="shu_print.php?id=<?= (int)$p['id_periode'] ?>">
                                        Print
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada periode SHU.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include 'layout/footer.php'; ?>
