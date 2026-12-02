<?php
// IQ SERVICE - importul clienților dintr-un fișier CSV (Ziua 24)
// Pasul 1: citim fișierul. Pasul 2: verificăm fiecare rând. Pasul 3: salvăm rândurile bune.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
cereRol(['administrator', 'operator']);
 
$coloane = ['denumire', 'oras', 'telefon', 'email'];
$randuri = [];
$eroare  = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actiune'] ?? '') === 'importa') {
 
    $deImportat = $_SESSION['import_clienti'] ?? [];
 
    if (count($deImportat) === 0) {
        $eroare = 'Nu e nimic de importat. Verifică întâi fișierul.';
    } else {
        $pdo->beginTransaction();
 
        $comanda = $pdo->prepare('INSERT INTO clienti (denumire, oras, telefon, email) VALUES (:denumire, :oras, :telefon, :email)');
        foreach ($deImportat as $rand) {
            $comanda->execute([
                'denumire' => $rand['denumire'],
                'oras'     => $rand['oras'],
                'telefon'  => $rand['telefon'],
                'email'    => $rand['email'],
            ]);
        }
 
        $pdo->commit();
 
        unset($_SESSION['import_clienti']);
 
        header('Location: clienti.php?importati=' . count($deImportat));
        exit;
    }
}

 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actiune'] ?? '') === 'verifica') {
 
    $fisier = $_FILES['fisier'] ?? null;
 
    if ($fisier === null || $fisier['error'] !== UPLOAD_ERR_OK) {
        $eroare = 'Alege un fișier.';
    } elseif (strtolower(pathinfo($fisier['name'], PATHINFO_EXTENSION)) !== 'csv') {
        $eroare = 'Fișierul trebuie să fie de tip .csv.';
    } elseif (!mb_check_encoding(file_get_contents($fisier['tmp_name']), 'UTF-8')) {
        $eroare = 'Fișierul nu e salvat ca UTF-8. În Excel: Salvare ca → „CSV UTF-8 (delimitat prin virgulă)”.';
    } else {
        $f = fopen($fisier['tmp_name'], 'r');
 
        $antet = fgetcsv($f, 0, ';', '"', '');
        $antet[0] = str_replace("\xEF\xBB\xBF", '', $antet[0] ?? '');
        $antet = array_map('trim', array_map('strtolower', $antet));
 
        if ($antet !== $coloane) {
            $eroare = 'Primul rând din fișier trebuie să fie exact: denumire;oras;telefon;email';
        } else {
            $linia = 1;
            while (($rand = fgetcsv($f, 0, ';', '"', '')) !== false) {
                $linia++;
                if (trim(implode('', $rand)) === '') {
                    continue;
                }
                $randuri[] = [
                    'linia'    => $linia,
                    'denumire' => trim($rand[0] ?? ''),
                    'oras'     => trim($rand[1] ?? ''),
                    'telefon'  => trim($rand[2] ?? ''),
                    'email'    => trim($rand[3] ?? ''),
                ];
            }
            if (count($randuri) === 0) {
                $eroare = 'Fișierul nu conține niciun client, doar primul rând.';
            }
        }
        fclose($f);
    }
}
 
// Pasul 2
// Verificarea fiecărui rând citit (pasul 2)
$valide = 0;
if (count($randuri) > 0) {
 
    $existente = array_map('mb_strtolower', $pdo->query('SELECT denumire FROM clienti')->fetchAll(PDO::FETCH_COLUMN));
    $vazute    = [];
 
    foreach ($randuri as $i => $rand) {
        $erori = [];
        if ($rand['denumire'] === '') {
            $erori[] = 'lipsește denumirea';
        }
        if ($rand['oras'] === '') {
            $erori[] = 'lipsește orașul';
        }
        if ($rand['email'] !== '' && !filter_var($rand['email'], FILTER_VALIDATE_EMAIL)) {
            $erori[] = 'e-mail greșit';
        }
 
        $cheie = mb_strtolower($rand['denumire']);
        if ($cheie !== '' && in_array($cheie, $existente)) {
            $erori[] = 'clientul există deja';
        } elseif ($cheie !== '' && in_array($cheie, $vazute)) {
            $erori[] = 'apare de două ori în fișier';
        }
        $vazute[] = $cheie;
 
        $randuri[$i]['erori'] = $erori;
        if (count($erori) === 0) {
            $valide++;
        }
    }

    // Pasul 3.1 - pastram doarrandurile bune
    $_SESSION['import_clienti'] = [];
    foreach ($randuri as $rand) {
        if (count($rand['erori']) === 0) {
            $_SESSION['import_clienti'][] = $rand;
        }
    }
    // Pasul 3.1
}


// Titlul paginii, folosit de antet
$titlu = 'Import clienți';
?>
<?php require BASE_PATH . '/app/Views/antet.php'; ?>
 
    <h1>Import clienți din CSV</h1>
    <p class="text-muted">Fișier CSV salvat ca UTF-8, cu valorile despărțite prin ; și primul rând: <code>denumire;oras;telefon;email</code></p>
 
    <?php if ($eroare !== ''): ?>
        <div class="alert alert-danger"><?php echo $eroare; ?></div>
    <?php endif; ?>
 
    <form method="post" enctype="multipart/form-data" class="row g-2 mb-4" style="max-width: 700px;">
        <div class="col">
            <input type="file" name="fisier" accept=".csv" class="form-control">
        </div>
        <div class="col-auto">
           
            <button type="submit" name="actiune" value="verifica" class="btn btn-primary">Verifică fișierul</button>
        </div>
    </form>

    // Pasul.2.2
     <?php if (count($randuri) > 0): ?>
        <h2 class="h5">Rânduri bune: <?php echo $valide; ?> din <?php echo count($randuri); ?></h2>
        <table class="table table-sm">
            <thead class="table-dark">
                <tr>
                    <th>Linia</th>
                    <th>Denumire</th>
                    <th>Oraș</th>
                    <th>Telefon</th>
                    <th>E-mail</th>
                    <th>Verificare</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($randuri as $rand): ?>
                    <tr class="<?php echo count($rand['erori']) > 0 ? 'table-danger' : ''; ?>">
                        <td><?php echo $rand['linia']; ?></td>
                        <td><?php echo htmlspecialchars($rand['denumire']); ?></td>
                        <td><?php echo htmlspecialchars($rand['oras']); ?></td>
                        <td><?php echo htmlspecialchars($rand['telefon']); ?></td>
                        <td><?php echo htmlspecialchars($rand['email']); ?></td>
                        <td><?php echo count($rand['erori']) === 0 ? '<span class="text-success">bun</span>' : implode(', ', $rand['erori']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <?php if (count($randuri) > 0 && $valide > 0): ?>
        <form method="post">
            <button type="submit" name="actiune" value="importa" class="btn btn-success">Importă cele <?php echo $valide; ?> rânduri bune</button>
            <span class="text-muted ms-2">Rândurile roșii nu se importă.</span>
        </form>
    <?php endif; ?>


   
 
<?php require BASE_PATH . '/app/Views/subsol.php'; ?>
