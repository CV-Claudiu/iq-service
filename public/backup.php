<?php
// IQ SERVICE - backup-ul bazei de date, ca fișier .sql (Ziua 29)
// Merge și pe un hosting fără linie de comandă: îl face PHP, din aplicație.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
cereRol(['administrator']);
 
$numeFisier = 'iq_service_backup_' . date('Y-m-d_Hi') . '.sql';
 
header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $numeFisier . '"');
 
echo '-- IQ SERVICE - backup al bazei de date' . "\n";
echo '-- Versiunea aplicației: ' . APP_VERSIUNE . "\n";
echo '-- Făcut la ' . date('d.m.Y H:i') . ' de ' . $_SESSION['utilizator']['nume'] . "\n\n";
echo "SET NAMES utf8mb4;\n";
echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";
 
$tabele = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
 
foreach ($tabele as $tabel) {
    echo 'DROP TABLE IF EXISTS `' . $tabel . "`;\n";
 
    $creare = $pdo->query('SHOW CREATE TABLE `' . $tabel . '`')->fetch(PDO::FETCH_NUM)[1];
    echo $creare . ";\n\n";
 
    $rezultat = $pdo->query('SELECT * FROM `' . $tabel . '`');
    while ($rand = $rezultat->fetch(PDO::FETCH_NUM)) {
        $valori = [];
        foreach ($rand as $valoare) {
            $valori[] = $valoare === null ? 'NULL' : $pdo->quote((string) $valoare);
        }
        echo 'INSERT INTO `' . $tabel . '` VALUES (' . implode(', ', $valori) . ");\n";
    }
    echo "\n";
}
 
echo "SET FOREIGN_KEY_CHECKS = 1;\n";
