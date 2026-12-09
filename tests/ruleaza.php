<?php
// IQ SERVICE - rulează toate testele (Ziua 28)
// Din folderul proiectului:  C:\xampp\php\php.exe tests\ruleaza.php
 
 
define('BASE_PATH', dirname(__DIR__));
 
require __DIR__ . '/ajutor.php';
 
echo 'IQ SERVICE - teste automate' . PHP_EOL;
 
require __DIR__ . '/test_functii.php';
 
require __DIR__ . '/test_api.php';

rezumat();
