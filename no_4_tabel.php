<?php

function generateTable64() {
    // Menentukan jumlah baris dan kolom
    $jumlah_baris = 8;
    $jumlah_kolom = 8;

    $warna_khusus = [
        1,2,5,7,10,11,13,14,
        17,19,22,23,25,26,
        29,31,34,35,37,38,
        41,43,46,47,49,50,
        53,55,58,59,61,62
    ];

    // Mulai tabel
    echo "<table border='1' cellspacing='0' cellpadding='10' style='text-align:center; font-size:18px;'>";

    $angka = 1;

    for ($i = 1; $i <= $jumlah_baris; $i++) {
        echo "<tr>";

        for ($j = 1; $j <= $jumlah_kolom; $j++) {

            if (in_array($angka, $warna_khusus)) {
                $style = "background-color: black; color: white; font-weight:bold;";
            } else {
                $style = "background-color: #ffffff; color: black;";
            }

            echo "<td style='$style'>".$angka."</td>";
            $angka++;
        }

        echo "</tr>";
    }

    echo "</table>";
}

// Panggil fungsi
generateTable64();
?>
