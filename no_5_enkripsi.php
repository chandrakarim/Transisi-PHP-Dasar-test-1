<?php

function enkripsi($teks) {
    $teks = strtoupper($teks);
    $hasil = "";
    $shift = 1;       // shift awal
    $tambah = true;   // mulai dengan penjumlahan

    for ($i = 0; $i < strlen($teks); $i++) {
        $char = $teks[$i];

        // Konversi ke angka 0–25
        $pos = ord($char) - 65;

        // Terapkan shift
        if ($tambah) {
            $pos = ($pos + $shift) % 26;
        } else {
            $pos = ($pos - $shift + 26) % 26;
        }

        // Kembalikan lagi ke huruf
        $hasil .= chr($pos + 65);

        $shift++;
        $tambah = !$tambah; 
    }

    return $hasil;
}


echo enkripsi("DFHKNQ"); 

?>
