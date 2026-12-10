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