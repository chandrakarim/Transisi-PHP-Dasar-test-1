<?php

$nilai = "72 65 73 78 75 74 90 81 87 65 55 69 72 78 79 91 100 40 67 77 86";

// Ubah string menjadi array angka
$array_nilai = explode(" ", $nilai);

// Pastikan semua elemen menjadi integer
$array_nilai = array_map('intval', $array_nilai);

// (1) Hitung nilai rata-rata
$rata_rata = array_sum($array_nilai) / count($array_nilai);

// (2) Ambil 7 nilai tertinggi
$nilai_tertinggi = $array_nilai;
rsort($nilai_tertinggi);
$nilai_tertinggi = array_slice($nilai_tertinggi, 0, 7);

// (3) Ambil 7 nilai terendah
$nilai_terendah = $array_nilai;
sort($nilai_terendah);
$nilai_terendah = array_slice($nilai_terendah, 0, 7);

// Tampilkan hasil
echo "Nilai rata-rata : " . number_format($rata_rata, 2) . "<br>";
echo "7 Nilai Tertinggi : " . implode(", ", $nilai_tertinggi) . "<br>";
echo "7 Nilai Terendah : " . implode(", ", $nilai_terendah) . "<br>";

?>
