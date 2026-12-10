<?php
// IQ SERVICE - structura bazei de date, scrisă ca Markdown pentru documentație (Ziua 30)
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
cereRol(['administrator']);
 
$coloane = $pdo->query('SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY
                        FROM information_schema.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE()
                        ORDER BY TABLE_NAME, ORDINAL_POSITION')->fetchAll();
 
$legaturi = $pdo->query('SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                         FROM information_schema.KEY_COLUMN_USAGE
                         WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL
                         ORDER BY TABLE_NAME, COLUMN_NAME')->fetchAll();
 
$md = [];
$tabelCurent = '';
foreach ($coloane as $c) {
    if ($c['TABLE_NAME'] !== $tabelCurent) {
        $tabelCurent = $c['TABLE_NAME'];
        $md[] = '';
        $md[] = '### ' . $tabelCurent;
        $md[] = '';
        $md[] = '| Coloana | Tipul | Poate fi gol | Cheie |';
        $md[] = '|---|---|---|---|';
    }
    $chei = ['PRI' => 'primară', 'UNI' => 'unică', 'MUL' => 'index'];
    $md[] = '| ' . $c['COLUMN_NAME'] . ' | ' . $c['COLUMN_TYPE'] . ' | ' . ($c['IS_NULLABLE'] === 'YES' ? 'da' : 'nu') . ' | ' . ($chei[$c['COLUMN_KEY']] ?? '') . ' |';
}
 
$md[] = '';
$md[] = '### Legături între tabele';
$md[] = '';
foreach ($legaturi as $l) {
    $md[] = '- `' . $l['TABLE_NAME'] . '.' . $l['COLUMN_NAME'] . '` → `' . $l['REFERENCED_TABLE_NAME'] . '.' . $l['REFERENCED_COLUMN_NAME'] . '`';
}
 
$text = trim(implode("\n", $md));
 
$titlu = 'Structura bazei de date';
?>
<?php require BASE_PATH . '/app/Views/antet.php'; ?>
 
    <h1>Structura bazei de date</h1>
    <p class="text-muted">Textul de mai jos e scris în Markdown. Click în casetă, Ctrl+A, Ctrl+C, apoi îl lipești în <code>docs/documentatie_tehnica.md</code>, la secțiunea „Baza de date”.</p>
 
    <p><?php echo count(array_unique(array_column($coloane, 'TABLE_NAME'))); ?> tabele, <?php echo count($legaturi); ?> legături.</p>
 
    <textarea class="form-control font-monospace small" rows="25" readonly><?php echo htmlspecialchars($text); ?></textarea>
 
<?php require BASE_PATH . '/app/Views/subsol.php'; ?>
