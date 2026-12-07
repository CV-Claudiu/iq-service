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
 
if ($utilizator === null) {
    raspunde(401, ['eroare' => 'Nu ești autentificat.']);
}
 
$resursa = $_GET['resursa'] ?? '';
 
if ($resursa !== 'solicitari') {
    raspunde(400, ['eroare' => 'Resursă necunoscută. Folosește resursa=solicitari.']);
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
