<?php
require_once ('kelas/mahasiswa.php');

$mhs1= new mahasiswa("Nama anda");
$mhs1->setNim("NIM anda");
$mhs1->setKelas("Kelas anda");

echo($mhs1->getNama());
echo($mhs1->getNim());
echo($mhs1->getKelas());