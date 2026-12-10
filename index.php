<?php
require_once 'classes/PesanMakanan.php';

if (!isset($_SESSION['daftar_pesanan'])) {
    $_SESSION['daftar_pesanan'] = [];
}

$error = '';
$sukses = '';

// Reset data pesanan jika tombol Reset ditekan
if (isset($_POST['reset'])) {
    $_SESSION['daftar_pesanan'] = [];
    $sukses = 'Semua data pesanan berhasil direset.';
}

// Proses input & validasi saat form disubmit
if (isset($_POST['pesan'])) {
    $namaPemesan = trim($_POST['nama_pemesan'] ?? '');
    $kodeMenu    = $_POST['kode_menu'] ?? '';
    $jumlahPorsi = (int) ($_POST['jumlah_porsi'] ?? 0);
    $metodePesan = $_POST['metode_pesan'] ?? 'Dine In';

    // Validasi input menggunakan percabangan if
    if ($namaPemesan === '') {
        $error = 'Nama pemesan wajib diisi.';
    } elseif ($jumlahPorsi <= 0) {
        $error = 'Jumlah porsi harus lebih dari 0.';
    } else {
        // Membuat Object dari class PesananMakanan
        $pesananBaru = new PesananMakanan($namaPemesan, $kodeMenu, $jumlahPorsi, $metodePesan);
        $_SESSION['daftar_pesanan'][] = $pesananBaru;
        $sukses = 'Pesanan atas nama ' . htmlspecialchars($pesananBaru->getNamaPemesan()) . ' berhasil ditambahkan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1">Sistem Pemesanan Makanan</h2>
        <p class="text-muted mb-0">UAS Pemrograman Web 2 — Siti Rahma Eni (701250117)</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($sukses !== ''): ?>
        <div class="alert alert-success"><?= $sukses ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-semibold">Input Pesanan</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control" placeholder="Masukkan nama">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Menu Makanan</label>
                            <select name="kode_menu" class="form-select">
                                <option value="nasi_goreng">Nasi Goreng Spesial (Rp 20.000)</option>
                                <option value="ayam_geprek">Paket Ayam Geprek (Rp 18.000)</option>
                                <option value="mie_ayam">Mie Ayam Bakso (Rp 15.000)</option>
                                <option value="soto_ayam">Soto Ayam Kampung (Rp 17.000)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Porsi</label>
                            <input type="number" name="jumlah_porsi" class="form-control" value="1" min="1">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metode Pemesanan</label>
                            <select name="metode_pesan" class="form-select">
                                <option value="Dine In">Dine In</option>
                                <option value="Take Away">Take Away (+Rp 2.000/porsi)</option>
                                <option value="Delivery">Delivery (+Rp 5.000)</option>
                            </select>
                        </div>

                        <button type="submit" name="pesan" class="btn btn-primary w-100">Simpan Pesanan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Output -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Daftar Pesanan</span>
                    <form method="POST" class="m-0">
                        <button type="submit" name="reset" class="btn btn-sm btn-outline-light">Reset</button>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Pemesan</th>
                                <th>Menu & Metode</th>
                                <th>Porsi</th>
                                <th>Diskon</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandTotal = 0;
                            if (empty($_SESSION['daftar_pesanan'])):
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada pesanan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($_SESSION['daftar_pesanan'] as $i => $objPesanan): ?>
                                    <?php
                                    $rincian = $objPesanan->hitungRincian();
                                    $grandTotal += $rincian['total_akhir'];
                                    ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($objPesanan->getNamaPemesan()) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($rincian['nama_menu']) ?></strong><br>
                                            <small class="text-muted">
                                                <?= htmlspecialchars($objPesanan->getMetodePesan()) ?>
                                                (Rp <?= number_format($rincian['harga_satuan'], 0, ',', '.') ?>)
                                            </small>
                                        </td>
                                        <td><?= $objPesanan->getJumlahPorsi() ?></td>
                                        <td class="text-success">-Rp <?= number_format($rincian['diskon'], 0, ',', '.') ?></td>
                                        <td class="fw-bold">Rp <?= number_format($rincian['total_akhir'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th colspan="5" class="text-end">Total Keseluruhan</th>
                                <th>Rp <?= number_format($grandTotal, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>