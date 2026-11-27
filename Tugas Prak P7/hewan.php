<?php

class Hewan {
    private $namaHewan, $umurHewan;
    
    function setNamaHewan($nama){
        $this->namaHewan = $nama;
    }
    function setUmurHewan($umur){
        $this->umurHewan = $umur;
    }
    function getNamaHewan(){
        return $this->namaHewan;
    }
    function getUmurHewan(){
        return $this->umurHewan;
    }
}

class kucing extends Hewan {
    function getSuara(){
        return "MEOW! MEOW! MEOW!";
    }
}
class Anjing extends Hewan {
    function getSuara(){
        return "GOWG GOWG GOWG";
    }
}

$anjing = new Anjing();

$anjing->setNamaHewan("Benjamin");
$anjing->setUmurHewan("2");

echo "Jenis Hewan : ". get_class($anjing)."<br>";
echo "Nama Hewan  : ". $anjing->getNamaHewan()."<br>";
echo "Umur Hewan  : ". $anjing->getUmurHewan()." Tahun<br>";
echo "Suara Hewan : ". $anjing->getSuara(). "<br>";

echo "<br><br>";

$kucing = new kucing();

$kucing->setNamaHewan("Galaxy Destroyers");
$kucing->setUmurHewan("1");

echo "jenis Hewan : ". get_class($kucing)."<br>";
echo "Nama Hewan  : ". $kucing->getNamaHewan()."<br>";
echo "Umur Hewan  : ". $kucing->getUmurHewan()." Tahun<br>";
echo "Suara Hewan : ". $kucing->getSuara();