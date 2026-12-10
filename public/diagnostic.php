<?php
// IQ SERVICE - diagnosticul aplicației (Ziua 25)
// Verifică dintr-o privire dacă instalarea e completă: PHP, extensii, foldere, tabele.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
cereRol(['administrator']);
 
$verificari = [];
 
$verificari[] = ['PHP ' . PHP_VERSION, version_compare(PHP_VERSION, '8.0', '>='), 'Instalează un XAMPP mai nou (PHP 8 sau mai nou).'];
 
foreach (['pdo_mysql', 'mbstring'] as $extensie) {
    $verificari[] = ['Extensia ' . $extensie, extension_loaded($extensie), 'În C:\xampp\php\php.ini scoate ; din fața rândului extension=' . $extensie . ', apoi repornește Apache.'];
}
 
$folderJurnal = BASE_PATH . '/storage/logs';
$verificari[] = ['Folderul storage/logs (jurnalul de erori)', is_dir($folderJurnal) && is_writable($folderJurnal), 'Creează folderul storage\logs în proiect.'];
 
$tabele = [
    'clienti'            => '02_clienti.sql',
    'contacte'           => '04_contacte.sql',
    'categorii'          => '05_categorii.sql',
    'echipamente'        => '06_echipamente.sql',
    'servicii'           => '07_servicii.sql',
    'utilizatori'        => '08_utilizatori.sql',
    'solicitari'         => '09_solicitari.sql',
    'solicitari_istoric' => '10_istoric.sql',
    'activitati'         => '11_activitati.sql',
];
 
$existente = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
 
foreach ($tabele as $tabel => $script) {
    $exista = in_array($tabel, $existente);
    $text = 'Tabelul ' . $tabel;
    if ($exista) {
        $text .= ' (' . $pdo->query('SELECT COUNT(*) FROM ' . $tabel)->fetchColumn() . ' rânduri)';
    }
    $verificari[] = [$text, $exista, 'Rulează în phpMyAdmin scriptul database\\' . $script . '.'];
}
 
$areActiv = in_array('clienti', $existente) && $pdo->query("SHOW COLUMNS FROM clienti LIKE 'activ'")->fetch() !== false;
$verificari[] = ['Coloana clienti.activ', $areActiv, 'Rulează în phpMyAdmin scriptul database\03_clienti_activ.sql.'];

$areCheie = in_array('utilizatori', $existente) && $pdo->query("SHOW COLUMNS FROM utilizatori LIKE 'api_cheie_hash'")->fetch() !== false;
$verificari[] = ['Coloana utilizatori.api_cheie_hash', $areCheie, 'Rulează în phpMyAdmin scriptul database\13_api_cheie.sql.'];
 
$mediu = $config['APP_ENV'] ?? '?';
$debug = $config['APP_DEBUG'] ?? '?';
$verificari[] = ['Mediul: ' . $mediu . ', APP_DEBUG=' . $debug, !($mediu === 'productie' && $debug === 'true'), 'Pe server pune APP_DEBUG=false în .env: altfel oricine vede detaliile tehnice ale erorilor.'];


$probleme = count(array_filter($verificari, function ($v) {
    return !$v[1];
}));
 
$titlu = 'Diagnostic';
?>
<?php require BASE_PATH . '/app/Views/antet.php'; ?>
 
    <h1>Diagnosticul aplicației <small class="text-muted fs-6">versiunea <?php echo APP_VERSIUNE; ?></small></h1>

    <p><a href="backup.php" class="btn btn-outline-primary">Descarcă backup-ul bazei de date (.sql)</a></p>

        <?php if ($probleme === 0): ?>
        <div class="alert alert-success">Totul e în regulă: <?php echo count($verificari); ?> verificări fără probleme.</div>
    <?php else: ?>
        <div class="alert alert-warning">Probleme găsite: <?php echo $probleme; ?>. Vezi coloana „Ce faci”.</div>
    <?php endif; ?>
 
    <table class="table table-sm" style="max-width: 900px;">
        <thead class="table-dark">
            <tr>
                <th>Ce verificăm</th>
                <th>Rezultat</th>
                <th>Ce faci</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($verificari as list($ce, $bine, $remediu)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ce); ?></td>
                    <td><span class="badge text-bg-<?php echo $bine ? 'success' : 'danger'; ?>"><?php echo $bine ? 'bun' : 'problemă'; ?></span></td>
                    <td class="small"><?php echo $bine ? '' : htmlspecialchars($remediu); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
 
<?php require BASE_PATH . '/app/Views/subsol.php'; ?>
