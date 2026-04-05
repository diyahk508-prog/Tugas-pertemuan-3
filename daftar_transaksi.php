<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Daftar Transaksi Peminjaman</h2>

    <?php
    // ================= DATA NAMA & BUKU =================
    $nama_list = ["Nur Khalimatus Sa'diah", "Laelatul Hidayah", "Zahra Zahrani", "Amelia Putri", "Rizky Bahtiar", "Nur Halimah", "M. Syarif Hidayatullah", "Arjuna Mahardika", "Ethan Malik", "M. Evandra Ghafi"];

    $buku_list = ["Pemrograman PHP", "Database MySQL", "Laravel Advanced", "Web Design", "Cyber Security", "Machine Learning", "UI/UX Design", "Cloud Computing", "Data Science", "Networking"];

    // ================= STATISTIK =================
    $total_transaksi = 0;
    $total_dipinjam = 0;
    $total_dikembalikan = 0;

    for ($i = 1; $i <= 10; $i++) {

        if ($i % 2 == 0) continue; // skip genap
        if ($i == 8) break; // stop di 8

        $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";

        $total_transaksi++;

        if ($status == "Dipinjam") {
            $total_dipinjam++;
        } else {
            $total_dikembalikan++;
        }
    }
    ?>

    <!-- Statistik -->
    <div class="row mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h3 class="text-primary"><?= $total_transaksi ?></h3>
                    <p>Total Transaksi</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h3 class="text-warning"><?= $total_dipinjam ?></h3>
                    <p>Masih Dipinjam</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h3 class="text-success"><?= $total_dikembalikan ?></h3>
                    <p>Sudah Dikembalikan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            Data Transaksi
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Hari</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;

                for ($i = 1; $i <= 10; $i++) {

                    // CONTINUE & BREAK
                    if ($i % 2 == 0) continue;
                    if ($i == 8) break;

                    // Generate data
                    $id_transaksi = "TRX-" . str_pad($i, 4, "0", STR_PAD_LEFT);
                    $nama_peminjam = $nama_list[$i-1];
                    $judul_buku = $buku_list[$i-1];

                    $tanggal_pinjam = date('Y-m-d', strtotime("-$i days"));
                    $tanggal_kembali = date('Y-m-d', strtotime("+7 days", strtotime($tanggal_pinjam)));

                    $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";

                    // Hitung hari
                    $hari = floor((time() - strtotime($tanggal_pinjam)) / (60 * 60 * 24));

                    // Warna status
                    if ($status == "Dipinjam") {
                        $badge = "warning";
                    } else {
                        $badge = "success";
                    }
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= $id_transaksi ?></strong></td>
                    <td><?= $nama_peminjam ?></td>
                    <td><?= $judul_buku ?></td>
                    <td><?= $tanggal_pinjam ?></td>
                    <td><?= $tanggal_kembali ?></td>
                    <td><?= $hari ?> hari</td>
                    <td>
                        <span class="badge bg-<?= $badge ?>">
                            <?= $status ?>
                        </span>
                    </td>
                </tr>

                <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>