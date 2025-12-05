<?php

function buatNgram($kalimat) {
    // Ubah ke huruf kecil dan hilangkan tanda baca
    $kalimat = strtolower($kalimat);
    $kalimat = preg_replace("/[^\w\s]/", "", $kalimat);

    // Pecah kalimat menjadi array kata
    $kata = array_values(array_filter(explode(" ", $kalimat)));

    // Unigram (langsung)
    $unigram = $kata;

    // Bigram per blok (chunk 2 kata)
    $bigram = [];
    for ($i = 0; $i < count($kata); $i += 2) {
        if (isset($kata[$i + 1])) {
            $bigram[] = $kata[$i] . " " . $kata[$i + 1];
        }
    }

    // Trigram per blok (chunk 3 kata)
    $trigram = [];
    for ($i = 0; $i < count($kata); $i += 3) {
        if (isset($kata[$i + 2])) {
            $trigram[] = $kata[$i] . " " . $kata[$i + 1] . " " . $kata[$i + 2];
        }
    }

    // Output sesuai contoh
    echo "Unigram : " . implode(", ", $unigram) . "<br>";
    echo "Bigram : " . implode(", ", $bigram) . "<br>";
    echo "Trigram : " . implode(", ", $trigram) . "<br>";
}

// Contoh pemanggilan
buatNgram("Jakarta adalah ibukota negara Republik Indonesia");

?>
