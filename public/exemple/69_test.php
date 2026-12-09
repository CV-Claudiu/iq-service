<?php
//exemplu 69-test automat

function tva($pret)
{
    return round($pret * 1.21, 2);
}

function verifica($descriere, $asteptat, $obtinut)
{
    if ($asteptat === $obtinut) {
        echo "OK: $descriere". PHP_EOL;
    } else {
        echo "GRESIT: $descriere. Așteptat: ". var_export($asteptat, true) .", Obținut: ". var_export($obtinut, true). PHP_EOL;
    }
}

verifica("TVA pentru 100", 21.00, tva(100));
verifica("TVA pentru 0", 0.0, tva(0));
verifica("TVA pentru 9.9", 11.98, tva(9.9));
verifica("TVA pentru 200", 242, tva(200));