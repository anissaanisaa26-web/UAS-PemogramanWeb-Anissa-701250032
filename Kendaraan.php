<?php
class Kendaraan {
    private $plat;
    private $jenis;
    private $lama;
    
    public funtion __construct($plat,$jenis,$lama)
    {
        $this->plat = $plat;
        $this->jenis = $jenis;
        $this->lama = $lama;
    }
    public function getplat() { return $this->plat; }
    public function getjenis() { return $this->jenis; }
    public function getLama() { return $this->lama; }
}