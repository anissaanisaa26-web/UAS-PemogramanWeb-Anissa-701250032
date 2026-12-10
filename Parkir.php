<?php
class Parkir
{
    private $daftar = [];

    public function tambah(Kendaraan $k)
    {
        $this->daftar[] = $k;
    }

    public function getDaftar() { return $this->daftar; }

    public function getTarif($jenis)
    {
        switch ($jenis) {
            case 'Reguler':
                return 3000;
            case 'VIP':
                return 5000;
            case 'Inap':
                return 2000;
            default:
                return 0;
        }
    }

    public function hitungBiaya(Kendaraan $k)
    {
        $biaya = $this->getTarif($k->getJenis()) * $k->getLama();

        // Diskon 10% jika parkir lebih dari 5 jam
        if ($k->getLama() > 5) {
            $biaya = $biaya - ($biaya * 10 / 100);
        }
        return $biaya;
    }

    public function totalPendapatan()
    {
        $total = 0;
        foreach ($this->daftar as $k) {
            $total += $this->hitungBiaya($k);
        }
        return $total;
    }
}