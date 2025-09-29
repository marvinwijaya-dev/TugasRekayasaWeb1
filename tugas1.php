<?php
//  variabel array, lalu encode ke format JSON
$mahasiswa = array(
    "nama" => "Budi",
    "umur" => 21,
    "jurusan" => "Informatika"
);

$jsonData = json_encode($mahasiswa);

echo "<h2>1. JSON Encode dari Array PHP</h2>";
echo $jsonData . "<br><br>";

// variabel  JSON
$jsonString = '{"nama":"Ani","umur":20,"jurusan":"Sistem Informasi"}';

// Decode ke PHP Object
$obj = json_decode($jsonString);

// Decode ke PHP Array
$arr = json_decode($jsonString, true);

echo "<h2>2. JSON Decode</h2>";

echo "<h3>a. Decode ke Object</h3>";
echo "Nama: " . $obj->nama . "<br>";
echo "Umur: " . $obj->umur . "<br>";
echo "Jurusan: " . $obj->jurusan . "<br><br>";

echo "<h3>b. Decode ke Array</h3>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Umur: " . $arr["umur"] . "<br>";
echo "Jurusan: " . $arr["jurusan"] . "<br>";
