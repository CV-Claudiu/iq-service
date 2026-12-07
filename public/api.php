<?php
// IQ SERVICE - API JSON simplu (Ziua 27)
// Aceleași solicitări ca în aplicație, dar ca date JSON, pentru alte programe.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
header('Content-Type: application/json; charset=utf-8');
 
function raspunde($cod, $date)
{
    http_response_code($cod);
    echo json_encode($date, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
 
$utilizator = $_SESSION['utilizator'] ?? null;
 
$cheie = $_SERVER['HTTP_X_API_KEY'] ?? '';
if ($utilizator === null && $cheie !== '') {
    $comanda = $pdo->prepare('SELECT id, nume, rol FROM utilizatori WHERE api_cheie_hash = :amprenta AND activ = 1');
    $comanda->execute(['amprenta' => hash('sha256', $cheie)]);
    $utilizator = $comanda->fetch() ?: null;
}

 
if ($utilizator === null) {
    raspunde(401, ['eroare' => 'Nu ești autentificat.']);
}
 
$resursa = $_GET['resursa'] ?? '';
 
if ($resursa !== 'solicitari') {
    raspunde(400, ['eroare' => 'Resursă necunoscută. Folosește resursa=solicitari.']);
}

// Pasul 2 — O singură solicitare și erorile potrivite
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
 
    $comanda = $pdo->prepare('SELECT solicitari.id, solicitari.titlu, solicitari.descriere, clienti.denumire AS client,
                                     echipamente.denumire AS echipament, solicitari.prioritate, solicitari.status,
                                     solicitari.agent_id, utilizatori.nume AS tehnician, solicitari.creat_la
                              FROM solicitari
                              JOIN clienti ON clienti.id = solicitari.client_id
                              LEFT JOIN echipamente ON echipamente.id = solicitari.echipament_id
                              LEFT JOIN utilizatori ON utilizatori.id = solicitari.agent_id
                              WHERE solicitari.id = :id AND clienti.activ = 1');
    $comanda->execute(['id' => $id]);
    $solicitare = $comanda->fetch();
 
    if (!$solicitare) {
        raspunde(404, ['eroare' => 'Solicitarea ' . $id . ' nu există.']);
    }
 
    if ($utilizator['rol'] === 'agent' && (int) $solicitare['agent_id'] !== (int) $utilizator['id']) {
        raspunde(403, ['eroare' => 'Nu ai acces la această solicitare.']);
    }
 
    $comanda = $pdo->prepare('SELECT activitati.data_activitate, utilizatori.nume AS cine, activitati.tip,
                                     activitati.durata_minute, activitati.descriere
                              FROM activitati
                              JOIN utilizatori ON utilizatori.id = activitati.utilizator_id
                              WHERE activitati.solicitare_id = :id
                              ORDER BY activitati.data_activitate');
    $comanda->execute(['id' => $id]);
 
    $solicitare['activitati'] = $comanda->fetchAll();
 
    raspunde(200, $solicitare);
}


$sql = 'SELECT solicitari.id, solicitari.titlu, clienti.denumire AS client,
               solicitari.prioritate, solicitari.status, utilizatori.nume AS tehnician, solicitari.creat_la
        FROM solicitari
        JOIN clienti ON clienti.id = solicitari.client_id
        LEFT JOIN utilizatori ON utilizatori.id = solicitari.agent_id
        WHERE clienti.activ = 1';
$parametri = [];
 
if ($utilizator['rol'] === 'agent') {
    $sql .= ' AND solicitari.agent_id = :eu';
    $parametri['eu'] = $utilizator['id'];
}
$sql .= ' ORDER BY solicitari.id DESC';
 
$comanda = $pdo->prepare($sql);
$comanda->execute($parametri);
$solicitari = $comanda->fetchAll();
 
raspunde(200, ['total' => count($solicitari), 'solicitari' => $solicitari]);
