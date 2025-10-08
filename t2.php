<?php
function cekPrima($angka) {
    if ($angka <= 1) {
        return false;
    }

    for ($i = 2; $i < $angka; $i++) {
        if ($angka % $i == 0) {
            return false;
        }
    }

    return true;
}

// Contoh penggunaan
$angka = 7;

if (cekPrima($angka)) {
    echo "$angka adalah bilangan prima.";
} else {
    echo "$angka bukan bilangan prima.";
}
?>
