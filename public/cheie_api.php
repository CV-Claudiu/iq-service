<?php
// IQ SERVICE - cheia API a utilizatorului logat (Ziua 27)
// Generează o cheie nouă (arătată o singură dată) sau o șterge pe cea veche.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
$eu = $_SESSION['utilizator']['id'];
 
$cheieNoua = '';
$mesaj     = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actiune'] ?? '') === 'genereaza') {
    $cheieNoua = bin2hex(random_bytes(32));
 
    $comanda = $pdo->prepare('UPDATE utilizatori SET api_cheie_hash = :amprenta WHERE id = :id');
    $comanda->execute(['amprenta' => hash('sha256', $cheieNoua), 'id' => $eu]);
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actiune'] ?? '') === 'sterge') {
    $comanda = $pdo->prepare('UPDATE utilizatori SET api_cheie_hash = NULL WHERE id = :id');
    $comanda->execute(['id' => $eu]);
    $mesaj = 'Cheia a fost ștearsă. Programele care o foloseau nu mai au acces.';
}
 
$comanda = $pdo->prepare('SELECT api_cheie_hash FROM utilizatori WHERE id = :id');
$comanda->execute(['id' => $eu]);
$areCheie = $comanda->fetchColumn() !== null;
 
// Titlul paginii, folosit de antet
$titlu = 'Cheia API';
?>
<?php require BASE_PATH . '/app/Views/antet.php'; ?>
<div style="max-width: 760px;">
 
    <h1>Cheia API</h1>
    <p class="text-muted">Cu această cheie, un alt program (de exemplu o aplicație de telefon) poate citi solicitările tale din IQ SERVICE, fără să se logheze cu parola ta.</p>
 
    <?php if ($mesaj !== ''): ?>
        <div class="alert alert-warning"><?php echo $mesaj; ?></div>
    <?php endif; ?>
 
    <?php if ($cheieNoua !== ''): ?>
        <div class="alert alert-success">
            <p class="fw-bold mb-2">Cheia ta nouă. Copiaz-o acum: nu o mai arătăm a doua oară.</p>
            <code class="user-select-all fs-6"><?php echo $cheieNoua; ?></code>
        </div>
    <?php endif; ?>
 
    <p>Starea: <?php echo $areCheie ? '<span class="badge bg-success">ai o cheie activă</span>' : '<span class="badge bg-secondary">nu ai cheie</span>'; ?></p>
 
    <form method="post" class="d-flex gap-2">
        <button type="submit" name="actiune" value="genereaza" class="btn btn-primary"
                onclick="return confirm('O cheie nouă o înlocuiește pe cea veche. Continui?');">Generează o cheie nouă</button>
        <?php if ($areCheie): ?>
            <button type="submit" name="actiune" value="sterge" class="btn btn-outline-danger">Șterge cheia</button>
        <?php endif; ?>
    </form>
 
    <h2 class="h5 mt-4">Cum o folosești</h2>
    <p>Programul trimite cheia în antetul <code>X-Api-Key</code>. De exemplu, din PowerShell:</p>
    <pre class="bg-light p-2 border">curl.exe -H "X-Api-Key: CHEIA_TA" "http://localhost/iq-service/public/api.php?resursa=solicitari"</pre>
 
</div>
<?php require BASE_PATH . '/app/Views/subsol.php'; ?>
