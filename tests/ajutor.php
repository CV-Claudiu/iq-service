<?php
// IQ SERVICE - unealta noastră de testare (Ziua 28)
// Fără nicio instalare: o funcție care compară ce aștepți cu ce ai obținut și ține socoteala.
 
 
$teste = ['ok' => 0, 'gresit' => 0];
 
function verifica($descriere, $asteptat, $obtinut)
{
    global $teste;
 
    if ($asteptat === $obtinut) {
        $teste['ok']++;
        echo '  OK      ' . $descriere . PHP_EOL;
    } else {
        $teste['gresit']++;
        echo '  GREȘIT  ' . $descriere . PHP_EOL;
        echo '          aștept:  ' . var_export($asteptat, true) . PHP_EOL;
        echo '          obținut: ' . var_export($obtinut, true) . PHP_EOL;
    }
}
 
function rezumat()
{
    global $teste;
    echo PHP_EOL . 'Rezultat: ' . $teste['ok'] . ' OK, ' . $teste['gresit'] . ' GREȘIT' . PHP_EOL;
    exit($teste['gresit'] > 0 ? 1 : 0);
}
