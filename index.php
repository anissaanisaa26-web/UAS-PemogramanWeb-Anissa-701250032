<?php
session_start();
require 'Kendaraan.php';
require 'Parkir.php';

$parkir = new Parkir();
foreach ($_SESSION['data'] ?? [] as $d) {
    $parkir->tambah(new Kendaraan($d['plat'], $d['jenis'], $d['lama']));
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    switch ($_POST['aksi']) {
        case 'tambah':
            $plat = strtoupper(trim($_POST['plat']));
            $jenis = $_POST['jenis'];
            $lama = (int) $_POST['lama'];

            if ($plat == '') {
                $pesan = 'Plat nomor wajib diisi.';
            } elseif ($lama < 1) {
                $pesan = 'Lama parkir minimal 1 jam.';
            } elseif ($parkir->getTarif($jenis) == 0) {
                $pesan = 'Jenis parkir tidak valid.';
            } else {
                $parkir->tambah(new Kendaraan($plat, $jenis, $lama));
                $_SESSION['data'][] = ['plat' => $plat, 'jenis' => $jenis, 'lama' => $lama];
            }
            break;

        case 'reset':
            unset($_SESSION['data']);
            $parkir = new Parkir();
            break;
    }
}

function rupiah($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:720px">
    <h1 class="h3">Pengelolaan Parkir Mobil</h1>

    <?php if ($pesan != ''): ?>
        <div class="alert alert-warning"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="post" class="mb-3">
        <input name="plat" class="form-control mb-2" placeholder="Plat nomor">
        <select name="jenis" class="form-select mb-2">
            <option value="Reguler">Reguler (Rp3.000/jam)</option>
            <option value="VIP">VIP (Rp5.000/jam)</option>
            <option value="Inap">Inap (Rp2.000/jam)</option>
        </select>
        <input type="number" name="lama" class="form-control mb-2" placeholder="Lama parkir (jam)">
        <button name="aksi" value="tambah" class="btn btn-primary">Simpan</button>
        <button name="aksi" value="reset" class="btn btn-outline-danger">Reset</button>
    </form>

    <table class="table table-bordered bg-white">
        <tr><th>No</th><th>Plat</th><th>Jenis</th><th>Lama</th><th>Biaya</th></tr>
        <?php foreach ($parkir->getDaftar() as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($k->getPlat()) ?></td>
            <td><?= $k->getJenis() ?></td>
            <td><?= $k->getLama() ?> jam</td>
            <td><?= rupiah($parkir->hitungBiaya($k)) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Total pendapatan: <?= rupiah($parkir->totalPendapatan()) ?></strong></p>
</div>
</body>
</html>