<?php
// IQ SERVICE - pornirea comună a paginilor (Ziua 9)
// Încarcă funcțiile de configurare, citește .env și deschide conexiunea la baza de date.
 
session_start();

// Erorile neprevăzute: notate în jurnal, cu un mesaj omenesc pe ecran (Ziua 25)
function eroareNeprevazuta($e)
{
    global $config;
 
    $linie = date('Y-m-d H:i:s') . ' | ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
    @error_log($linie, 3, BASE_PATH . '/storage/logs/app.log');
 
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="ro"><head><meta charset="UTF-8"><title>Eroare - IQ SERVICE</title></head><body style="font-family: sans-serif; padding: 2rem;">';
    echo '<h1>Ne pare rău, a apărut o problemă.</h1>';
    echo '<p>Eroarea a fost notată în jurnal. <a href="index.php">Înapoi la pagina de start</a></p>';
 
    if (($config['APP_DEBUG'] ?? 'false') === 'true') {
        echo '<pre style="color: #a00;">' . htmlspecialchars($linie) . '</pre>';
    }
    echo '</body></html>';
}
 
set_exception_handler('eroareNeprevazuta');

define('APP_VERSIUNE', '1.0.0');
require BASE_PATH . '/config/env.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/app/liste.php';
 
$config = loadEnv(BASE_PATH . '/.env');
$pdo    = getConnection($config);

// Paznicul: cine nu e în cont este trimis la pagina de intrare (Ziua 16)
$paginaCurenta = basename($_SERVER['SCRIPT_NAME']);
 
if (!isset($_SESSION['utilizator']) && !in_array($paginaCurenta, ['login.php', 'api.php'])) {
    header('Location: login.php');
    exit;
}

// Funcții pentru roluri: areRol() întreabă, cereRol() oprește pagina (Ziua 16)
function areRol($roluri)
{
    return in_array($_SESSION['utilizator']['rol'] ?? '', $roluri);
}
 
function cereRol($roluri)
{
    if (!areRol($roluri)) {
        http_response_code(403);
        echo 'Nu ai acces la această pagină. <a href="index.php">Înapoi la pagina de start</a>';
        exit;
    }
}

