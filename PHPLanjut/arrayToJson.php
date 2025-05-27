<?php
$data_baru = [
    ["nama" => "Jamal", "umur" => 31],
    ["nama" => "Bunga", "umur" => 22],
    ["nama" => "Citra", "umur" => 35],
    ["nama" => "Sucipto", "umur" => 29],
    ["nama" => "Andre", "umur" => 26],
    ["nama" => "Fitri", "umur" => 33],
    ["nama" => "Rehan", "umur" => 28],
    ["nama" => "Hesti", "umur" => 24],
    ["nama" => "Indra", "umur" => 30],
    ["nama" => "Budi", "umur" => 27],
    ["nama" => "Juan", "umur" => 32],
    ["nama" => "Yanto", "umur" => 25],
    ["nama" => "Miko", "umur" => 34],
    ["nama" => "Nina", "umur" => 23],
    ["nama" => "Putri", "umur" => 36]
];
$json_baru = json_encode($data_baru, JSON_PRETTY_PRINT);
echo "<pre>$json_baru</pre>";
?>