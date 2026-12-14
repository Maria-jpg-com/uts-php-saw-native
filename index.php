<?php
session_start();
require_once 'functions.php';

// Daftar layanan percetakan
$layananList = [
    'Print Hitam',
    'Print Warna',
    'Fotokopi',
    'Jilid Spiral'
];

// Menyiapkan data transaksi
if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}

$pesan = '';

// Proses menyimpan transaksi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $layanan = $_POST['layanan'] ?? '';
    $jumlah = filter_var($_POST['jumlah'] ?? 0, FILTER_VALIDATE_INT);
    $member = isset($_POST['member']);

    if (
        $nama == '' ||
        !in_array($layanan, $layananList) ||
        $jumlah === false ||
        $jumlah < 1
    ) {
        $pesan = 'Data transaksi belum lengkap atau tidak valid!';
    } else {

        $total = hitungTotalBayar($layanan, $jumlah, $member);

        $_SESSION['transaksi'][] = [
            'nama' => $nama,
            'layanan' => $layanan,
            'jumlah' => $jumlah,
            'member' => $member,
            'total' => $total,
            'tanggal' => date('d-m-Y')
        ];

        header('Location: index.php');
        exit;
    }
}

// Mengambil seluruh transaksi
$transaksi = $_SESSION['transaksi'];

// Filter transaksi
$cari = trim($_GET['cari'] ?? '');
$filter = $_GET['filter'] ?? '';

$dataTampil = array_filter($transaksi, function ($item) use ($cari, $filter) {
    $cocokNama = stripos($item['nama'], $cari) !== false;
    $cocokLayanan = ($filter == '' || $item['layanan'] == $filter);

    return $cocokNama && $cocokLayanan;
});

// Menghitung ringkasan
$totalTransaksi = count($transaksi);
$totalLembar = 0;
$totalPendapatan = 0;

foreach ($transaksi as $item) {
    $totalLembar += $item['jumlah'];
    $totalPendapatan += $item['total'];
}

$rataRata = $totalTransaksi > 0
    ? $totalPendapatan / $totalTransaksi
    : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Percetakan Kampus</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="container">
        <p>SISTEM APLIKASI WEB</p>
        <h1>Kasir Percetakan Kampus</h1>
        <p>Pengelolaan transaksi layanan percetakan</p>
    </div>
</header>

<main class="container">

    <!-- RINGKASAN -->
    <section class="dashboard">

        <div class="card">
            <p>Total Transaksi</p>
            <h2><?= $totalTransaksi ?></h2>
            <small>Data transaksi</small>
        </div>

        <div class="card">
            <p>Total Lembar / Unit</p>
            <h2><?= $totalLembar ?></h2>
            <small>Jumlah layanan</small>
        </div>

        <div class="card">
            <p>Total Pendapatan</p>
            <h2><?= rupiah($totalPendapatan) ?></h2>
            <small>Seluruh transaksi</small>
        </div>

        <div class="card">
            <p>Rata-rata / Order</p>
            <h2><?= rupiah($rataRata) ?></h2>
            <small>Per transaksi</small>
        </div>

    </section>

    <!-- FORM DAN FILTER -->
    <section class="content">

        <!-- FORM INPUT -->
        <div class="panel">
            <h2>Form Input Transaksi</h2>

            <?php if ($pesan != ''): ?>
                <p class="error"><?= bersihkan($pesan) ?></p>
            <?php endif; ?>

            <form method="POST">

                <label>Nama Pelanggan</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama pelanggan" required>

                <label>Jenis Layanan</label>
                <select name="layanan" required>
                    <option value="">Pilih layanan</option>

                    <?php foreach ($layananList as $layanan): ?>
                        <option value="<?= bersihkan($layanan) ?>">
                            <?= bersihkan($layanan) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <label>Jumlah Lembar / Unit</label>
                <input type="number" name="jumlah"
                    min="1" placeholder="Masukkan jumlah" required>

                <label class="member">
                    <input type="checkbox" name="member">
                    Pelanggan Member (Diskon 10%)
                </label>

                <button type="submit">Simpan Transaksi</button>

            </form>
        </div>

        <!-- FILTER TRANSAKSI -->
        <div class="panel">
            <h2>Filter & Rekapitulasi Transaksi</h2>

            <form method="GET" class="filter-form">

                <div>
                    <label>Layanan</label>
                    <select name="filter">
                        <option value="">Semua layanan</option>

                        <?php foreach ($layananList as $layanan): ?>
                            <option value="<?= bersihkan($layanan) ?>"
                                <?= $filter == $layanan ? 'selected' : '' ?>>
                                <?= bersihkan($layanan) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div>
                    <label>Cari Pelanggan</label>
                    <input type="text" name="cari"
                        value="<?= bersihkan($cari) ?>"
                        placeholder="Nama pelanggan...">
                </div>

                <button type="submit">Filter GET</button>
                <a href="index.php" class="reset">Reset</a>

            </form>

            <!-- TABEL TRANSAKSI -->
            <h3>Daftar Transaksi</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Jumlah</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($dataTampil) > 0): ?>

                        <?php $no = 1; ?>
                        <?php foreach ($dataTampil as $item): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= bersihkan($item['nama']) ?></td>
                                <td><?= bersihkan($item['layanan']) ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td><?= rupiah($item['total']) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data transaksi
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>

    </section>

</main>

</body>
</html>