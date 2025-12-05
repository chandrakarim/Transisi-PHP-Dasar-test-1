<?php

function hitungHurufKecil($teks) {
    // Hitung jumlah huruf kecil (a–z)
    $jumlah = preg_match_all('/[a-z]/', $teks);

    // Tampilkan hasil
    return "\"$teks\" mengandung $jumlah buah huruf kecil.";
}

//pemanggilan fungsi
echo hitungHurufKecil("TranSISI");

?>
