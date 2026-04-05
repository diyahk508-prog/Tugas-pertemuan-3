<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">

<?php
$nama_anggota = "Budi Santoso";
$total_pinjaman = 2;
$buku_terlambat = 1;
$hari_keterlambatan = 5;

$maks_pinjaman = 3;
$denda_per_hari = 1000;
$maks_denda = 50000;

$total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;
if ($total_denda > $maks_denda) {
    $total_denda = $maks_denda;
}

if ($buku_terlambat > 0) {
    $status = "Tidak bisa meminjam";
    $keterangan = "Masih ada buku terlambat";
    $warna = "danger";
    $icon = "x-circle";
} else if ($total_pinjaman >= $maks_pinjaman) {
    $status = "Tidak bisa meminjam";
    $keterangan = "Maksimal pinjaman tercapai";
    $warna = "warning";
    $icon = "exclamation-triangle";
} else {
    $status = "Boleh meminjam";
    $keterangan = "Silakan meminjam buku";
    $warna = "success";
    $icon = "check-circle";
}

switch (true) {
    case ($total_pinjaman <= 5):
        $level = "Bronze";
        $warna_level = "secondary";
        break;
    case ($total_pinjaman <= 15):
        $level = "Silver";
        $warna_level = "info";
        break;
    default:
        $level = "Gold";
        $warna_level = "warning";
        break;
}
?>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">
            <i class="bi bi-book"></i> Sistem Perpustakaan
        </span>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">
        <i class="bi bi-person"></i> Sistem Status Peminjaman
    </h2>

    <div class="row mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h3 class="text-primary"><?= $total_pinjaman ?></h3>
                    <p>Total Pinjaman</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h3 class="text-warning"><?= $buku_terlambat ?></h3>
                    <p>Buku Terlambat</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <h3 class="text-danger">
                        Rp <?= number_format($total_denda, 0, ',', '.') ?>
                    </h3>
                    <p>Total Denda</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Informasi Anggota
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td><?= $nama_anggota ?></td>
                </tr>
                <tr>
                    <th>Total Pinjaman</th>
                    <td><?= $total_pinjaman ?></td>
                </tr>
                <tr>
                    <th>Level Member</th>
                    <td>
                        <span class="badge bg-<?= $warna_level ?>">
                            <?= $level ?>
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="alert alert-<?= $warna ?>">
        <i class="bi bi-<?= $icon ?>"></i>
        <strong><?= $status ?></strong><br>
        <?= $keterangan ?>
    </div>

    <?php if ($buku_terlambat > 0): ?>
    <div class="card border-danger">
        <div class="card-header bg-danger text-white">
            <i class="bi bi-exclamation-triangle"></i> Peringatan
        </div>
        <div class="card-body">
            <p>Jumlah buku terlambat: <strong><?= $buku_terlambat ?></strong></p>
            <p>Hari keterlambatan: <strong><?= $hari_keterlambatan ?> hari</strong></p>
            <p>Total denda: 
                <strong class="text-danger">
                    Rp <?= number_format($total_denda, 0, ',', '.') ?>
                </strong>
            </p>
        </div>
    </div>
    <?php endif; ?>

</div>

<footer class="bg-dark text-white text-center mt-5 p-3">
    &copy; <?= date("Y") ?> Sistem Perpustakaan
</footer>

</body>
</html>