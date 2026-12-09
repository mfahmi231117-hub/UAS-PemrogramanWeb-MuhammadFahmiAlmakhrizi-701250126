<?php
session_start();

if (isset($_GET['reset'])) {
    unset($_SESSION['riwayat']);
    unset($_SESSION['hasil_terakhir']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="text-center mb-4">Sistem Tiket Bioskop</h2>

    <?php if (isset($_SESSION['hasil_terakhir'])) { ?>
        <?php
        $hasil = $_SESSION['hasil_terakhir'];
        if ($hasil['status'] == "Berhasil") {
            $kelas = "alert-success";
        } elseif ($hasil['status'] == "Gagal") {
            $kelas = "alert-danger";
        } else {
            $kelas = "alert-warning";
        }
        ?>
        <div class="alert <?php echo $kelas; ?> alert-dismissible fade show" role="alert">
            <strong><?php echo $hasil['status']; ?>!</strong>
            <?php echo $hasil['pesan']; ?>
            <?php if (isset($hasil['diskon']) && $hasil['diskon'] > 0) { ?>
                <br>Diskon 10%: Rp <?php echo number_format($hasil['diskon'], 0, ',', '.'); ?>
            <?php } ?>
            <?php if (isset($hasil['total'])) { ?>
                <br>Total bayar: Rp <?php echo number_format($hasil['total'], 0, ',', '.'); ?>
            <?php } ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['hasil_terakhir']); ?>
    <?php } ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Form Pemesanan Tiket</div>
        <div class="card-body">
            <form action="process.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pembeli</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pembeli">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Film</label>
                        <input type="text" name="film" class="form-control" placeholder="Masukkan judul film">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Tayang</label>
                        <select name="jam" class="form-select">
                            <option value="13:00">13:00</option>
                            <option value="16:15">16:15</option>
                            <option value="19:30">19:30</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenis Studio</label>
                        <select name="studio" class="form-select">
                            <option value="Regular">Regular - Rp 40.000</option>
                            <option value="VIP">VIP - Rp 65.000</option>
                            <option value="IMAX">IMAX - Rp 85.000</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Tiket</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="1">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Uang Bayar (Rp)</label>
                    <input type="number" name="bayar" class="form-control" min="0" placeholder="Masukkan uang bayar">
                </div>
                <button type="submit" class="btn btn-primary">Pesan Tiket</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Riwayat Pesanan</span>
            <a href="index.php?reset=1" class="btn btn-sm btn-outline-danger">Reset Riwayat</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Film</th>
                            <th>Jam</th>
                            <th>Studio</th>
                            <th>Jumlah</th>
                            <th>Kursi</th>
                            <th>Diskon</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($_SESSION['riwayat']) && count($_SESSION['riwayat']) > 0) { ?>
                            <?php $no = 1; ?>
                            <?php foreach ($_SESSION['riwayat'] as $r) { ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($r['film']); ?></td>
                                    <td><?php echo $r['jam']; ?></td>
                                    <td><?php echo $r['studio']; ?></td>
                                    <td><?php echo $r['jumlah']; ?></td>
                                    <td><?php echo $r['kursi']; ?></td>
                                    <td>Rp <?php echo number_format($r['diskon'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($r['total'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($r['bayar'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($r['kembalian'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if ($r['status'] == "Berhasil") { ?>
                                            <span class="badge bg-success">Berhasil</span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">Gagal</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php $no++; ?>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Belum ada pesanan.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>