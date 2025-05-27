<?php

require_once 'kelas/manusia.php';  

$andi=new Manusia();
$andi->setNama("Andi Pratama");

$budi=new Manusia();
$budi->setNama("Budi Santoso");

$hanif=new Manusia();
$hanif->setNama("Mohammad Hanif Huda Afrizal");

echo($andi->getName());
echo("<br>");

echo($budi->getName());
echo("<br>");

echo($hanif->getName());
echo("<br>");

echo($hanif->tampilkanNIk());
echo("<br>");