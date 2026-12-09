<?php
// IQ SERVICE - teste pentru funcțiile aplicației (Ziua 28)//
 
require BASE_PATH . '/app/liste.php';
 
echo PHP_EOL . 'Funcția durata()' . PHP_EOL;
verifica('45 de minute', '45 min', durata(45));
verifica('fix o oră', '1 h', durata(60));
verifica('135 de minute', '2 h 15 min', durata(135));
verifica('zero minute', '0 min', durata(0));
verifica('fără durată (null)', '', durata(null));
 
echo PHP_EOL . 'Funcția durataValida() - defectul D1' . PHP_EOL;
verifica('gol e permis', true, durataValida(''));
verifica('45 e bun', true, durataValida('45'));
verifica('1440 (24 de ore) e bun', true, durataValida('1440'));
verifica('1441 e prea mult', false, durataValida('1441'));
verifica('0 nu e bun', false, durataValida('0'));
verifica('numărul uriaș din D1', false, durataValida('99999999999'));
verifica('litere', false, durataValida('o oră'));
verifica('număr negativ', false, durataValida('-5'));
 
echo PHP_EOL . 'Listele de coduri' . PHP_EOL;
verifica('statusurile agentului', ['in_lucru', 'rezolvata'], $statusuriAgent);
verifica('fiecare status are culoare', array_keys($statusuri), array_keys($culoriStatus));
