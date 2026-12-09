<?php
// IQ SERVICE - teste pentru API (Ziua 28)----
// Apache și MySQL trebuie să fie pornite: testele trimit cereri adevărate la api.php.
 
 
$adresa = ($argv[1] ?? 'http://localhost/iq-service/public') . '/api.php';
 
require_once BASE_PATH . '/config/env.php';
require_once BASE_PATH . '/config/database.php';
$pdo = getConnection(loadEnv(BASE_PATH . '/.env'));
 
function cere($adresa, $cheie = '')
{
    $optiuni = ['http' => ['ignore_errors' => true]];
    if ($cheie !== '') {
        $optiuni['http']['header'] = 'X-Api-Key: ' . $cheie;
    }
    $text = file_get_contents($adresa, false, stream_context_create($optiuni));
 
    $cod = (int) explode(' ', $http_response_header[0])[1];
 
    return [$cod, json_decode($text, true)];
}
 
$utilizatori = [];
foreach (['mihai', 'radu', 'ioana'] as $nume) {
    $comanda = $pdo->prepare('SELECT id, nume, api_cheie_hash FROM utilizatori WHERE email = :email');
    $comanda->execute(['email' => $nume . '@iqservice.exemplu.ro']);
    $utilizatori[$nume] = $comanda->fetch();
}
 
$chei = [];
foreach ($utilizatori as $nume => $u) {
    $chei[$nume] = bin2hex(random_bytes(32));
    $comanda = $pdo->prepare('UPDATE utilizatori SET api_cheie_hash = :amprenta WHERE id = :id');
    $comanda->execute(['amprenta' => hash('sha256', $chei[$nume]), 'id' => $u['id']]);
}
 
try {
    echo PHP_EOL . 'API - cine are voie' . PHP_EOL;
 
    [$cod] = cere($adresa . '?resursa=solicitari');
    verifica('fără cheie: 401', 401, $cod);
 
    [$cod] = cere($adresa . '?resursa=solicitari', 'cheie-gresita');
    verifica('cheie greșită: 401', 401, $cod);
 
    [$cod] = cere($adresa . '?resursa=clienti', $chei['mihai']);
    verifica('resursă necunoscută: 400', 400, $cod);
 
    echo PHP_EOL . 'API - ce primește fiecare rol' . PHP_EOL;
 
    $asteptat = (int) $pdo->query('SELECT COUNT(*) FROM solicitari JOIN clienti ON clienti.id = solicitari.client_id WHERE clienti.activ = 1')->fetchColumn();
    [$cod, $date] = cere($adresa . '?resursa=solicitari', $chei['mihai']);
    verifica('operator: 200', 200, $cod);
    verifica('operator: toate solicitările', $asteptat, $date['total']);
 
    [$cod, $date] = cere($adresa . '?resursa=solicitari', $chei['radu']);
    $tehnicieni = array_values(array_unique(array_column($date['solicitari'], 'tehnician')));
    verifica('agent: doar solicitările lui', [$utilizatori['radu']['nume']], $tehnicieni);
 
    $aLuiRadu = $date['solicitari'][0]['id'];
    [$cod] = cere($adresa . '?resursa=solicitari&id=' . $aLuiRadu, $chei['ioana']);
    verifica('alt agent: 403', 403, $cod);
    [$cod] = cere($adresa . '?resursa=solicitari&id=' . $aLuiRadu, $chei['radu']);
    verifica('agentul ei: 200', 200, $cod);
 
    [$cod] = cere($adresa . '?resursa=solicitari&id=999999', $chei['mihai']);
    verifica('solicitare inexistentă: 404', 404, $cod);
} finally {
    foreach ($utilizatori as $u) {
        $comanda = $pdo->prepare('UPDATE utilizatori SET api_cheie_hash = :amprenta WHERE id = :id');
        $comanda->execute(['amprenta' => $u['api_cheie_hash'], 'id' => $u['id']]);
    }
}
