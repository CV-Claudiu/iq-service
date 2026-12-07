<?php
// IQ SERVICE - fișa clientului pentru tipărire și PDF (Ziua 26)
// O pagină fără meniu, gândită pentru foaia A4: o tipărești sau o salvezi ca PDF din browser.
 
 
define('BASE_PATH', dirname(__DIR__));
 
require BASE_PATH . '/app/init.php';
 
$id = (int) ($_GET['id'] ?? 0);
 
$comanda = $pdo->prepare('SELECT * FROM clienti WHERE id = :id AND activ = 1');
$comanda->execute(['id' => $id]);
$client = $comanda->fetch();
 
if (!$client) {
    http_response_code(404);
    echo 'Clientul nu există.';
    exit;
}
 
$comanda = $pdo->prepare('SELECT echipamente.*, categorii.denumire AS categorie
                          FROM echipamente
                          JOIN categorii ON categorii.id = echipamente.categorie_id
                          WHERE echipamente.client_id = :id
                          ORDER BY echipamente.denumire');
$comanda->execute(['id' => $id]);
$echipamente = $comanda->fetchAll();
 
$comanda = $pdo->prepare('SELECT * FROM contacte WHERE client_id = :id ORDER BY nume');
$comanda->execute(['id' => $id]);
$contacte = $comanda->fetchAll();

$sql = 'SELECT solicitari.*, echipamente.denumire AS echipament, utilizatori.nume AS tehnician
        FROM solicitari
        LEFT JOIN echipamente ON echipamente.id = solicitari.echipament_id
        LEFT JOIN utilizatori ON utilizatori.id = solicitari.agent_id
        WHERE solicitari.client_id = :id';
$parametri = ['id' => $id];
 
if (areRol(['agent'])) {
    $sql .= ' AND solicitari.agent_id = :eu';
    $parametri['eu'] = $_SESSION['utilizator']['id'];
}
$sql .= ' ORDER BY solicitari.creat_la DESC';
 
$comanda = $pdo->prepare($sql);
$comanda->execute($parametri);
$solicitari = $comanda->fetchAll();
 
$comanda = $pdo->prepare('SELECT activitati.*, utilizatori.nume AS utilizator
                          FROM activitati
                          JOIN utilizatori ON utilizatori.id = activitati.utilizator_id
                          WHERE activitati.client_id = :id
                          ORDER BY activitati.data_activitate');
$comanda->execute(['id' => $id]);
$activitati = $comanda->fetchAll();
 
$totalMinute = (int) array_sum(array_column($activitati, 'durata_minute'));


$numeFisier = 'Fisa_client_' . $client['id'] . '_' . preg_replace('/[^A-Za-z0-9]+/', '_', $client['denumire']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($numeFisier); ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 13px; color: #000; margin: 0 auto; max-width: 800px; padding: 20px; }
        .antet { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
        .firma { font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        h1 { font-size: 20px; margin: 0 0 12px; }
        h2 { font-size: 15px; margin: 22px 0 8px; border-bottom: 1px solid #999; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        .gol { color: #666; font-style: italic; }
        .subsol { margin-top: 30px; font-size: 11px; color: #555; border-top: 1px solid #999; padding-top: 6px; }
        .butoane { margin-bottom: 20px; }
        .butoane button, .butoane a { font-size: 14px; padding: 6px 14px; margin-right: 8px; }
 
        tr { break-inside: avoid; }
        h2 { break-after: avoid; }
        .semnaturi { break-inside: avoid; display: flex; justify-content: space-between; margin-top: 40px; }
        .semnatura { width: 40%; text-align: center; }
        .semnatura .loc { height: 60px; border-bottom: 1px solid #000; margin-bottom: 4px; }


        @media print {
            .butoane { display: none; }
            body { max-width: none; padding: 0; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        @page { size: A4 portrait; margin: 15mm; }
    </style>
</head>
<body>
 
    <div class="butoane">
        <button onclick="window.print()">Tipărește / Salvează ca PDF</button>
        <button onclick="window.close()">Închide</button>
    </div>
 
    <div class="antet">
        <div class="firma">IQ SERVICE</div>
        <div>Fișa clientului nr. <?php echo $client['id']; ?><br>Generată la <?php echo date('d.m.Y H:i'); ?></div>
    </div>
 
    <h1><?php echo htmlspecialchars($client['denumire']); ?></h1>
    <table>
        <tr>
            <th style="width: 25%;">Oraș</th>
            <td><?php echo htmlspecialchars($client['oras']); ?></td>
        </tr>
        <tr>
            <th>Telefon</th>
            <td><?php echo htmlspecialchars($client['telefon'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>E-mail</th>
            <td><?php echo htmlspecialchars($client['email'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Client din</th>
            <td><?php echo date('d.m.Y', strtotime($client['creat_la'])); ?></td>
        </tr>
    </table>
 
    <h2>Echipamente (<?php echo count($echipamente); ?>)</h2>
    <?php if (count($echipamente) === 0): ?>
        <p class="gol">Clientul nu are echipamente înregistrate.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Echipament</th>
                    <th>Categorie</th>
                    <th>Serie</th>
                    <th>Instalat la</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($echipamente as $echipament): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($echipament['denumire']); ?></td>
                        <td><?php echo htmlspecialchars($echipament['categorie']); ?></td>
                        <td><?php echo htmlspecialchars($echipament['serie'] ?? ''); ?></td>
                        <td><?php echo $echipament['data_instalare'] ? date('d.m.Y', strtotime($echipament['data_instalare'])) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
 
    <h2>Persoane de contact (<?php echo count($contacte); ?>)</h2>
    <?php if (count($contacte) === 0): ?>
        <p class="gol">Clientul nu are persoane de contact.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nume</th>
                    <th>Funcție</th>
                    <th>Telefon</th>
                    <th>E-mail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacte as $contact): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($contact['nume']); ?></td>
                        <td><?php echo htmlspecialchars($contact['functie'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($contact['telefon'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($contact['email'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
 
        <h2>Solicitări (<?php echo count($solicitari); ?>)</h2>
    <?php if (count($solicitari) === 0): ?>
        <p class="gol">Nicio solicitare.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nr.</th>
                    <th>Data</th>
                    <th>Titlu</th>
                    <th>Echipament</th>
                    <th>Prioritate</th>
                    <th>Status</th>
                    <th>Tehnician</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($solicitari as $solicitare): ?>
                    <tr>
                        <td><?php echo $solicitare['id']; ?></td>
                        <td><?php echo date('d.m.Y', strtotime($solicitare['creat_la'])); ?></td>
                        <td><?php echo htmlspecialchars($solicitare['titlu']); ?></td>
                        <td><?php echo htmlspecialchars($solicitare['echipament'] ?? '-'); ?></td>
                        <td><?php echo $prioritati[$solicitare['prioritate']]; ?></td>
                        <td><?php echo $statusuri[$solicitare['status']]; ?></td>
                        <td><?php echo htmlspecialchars($solicitare['tehnician'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
 
    <h2>Activități (<?php echo count($activitati); ?>), timp lucrat: <?php echo count($activitati) > 0 ? durata($totalMinute) : '-'; ?></h2>
    <?php if (count($activitati) === 0): ?>
        <p class="gol">Nicio activitate.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Data</th>
                    <th style="width: 15%;">Cine</th>
                    <th style="width: 12%;">Tip</th>
                    <th style="width: 10%;">Durata</th>
                    <th>Ce s-a făcut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activitati as $activitate): ?>
                    <tr>
                        <td><?php echo date('d.m.Y H:i', strtotime($activitate['data_activitate'])); ?></td>
                        <td><?php echo htmlspecialchars($activitate['utilizator']); ?></td>
                        <td><?php echo $tipuriActivitate[$activitate['tip']]; ?></td>
                        <td><?php echo durata($activitate['durata_minute']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($activitate['descriere'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="semnaturi">
        <div class="semnatura">
            <div class="loc"></div>
            Pentru IQ SERVICE<br><?php echo htmlspecialchars($_SESSION['utilizator']['nume']); ?>
        </div>
        <div class="semnatura">
            <div class="loc"></div>
            Pentru client<br><?php echo htmlspecialchars($client['denumire']); ?>
        </div>
    </div>


    <div class="subsol">
        Document generat din aplicația IQ SERVICE de <?php echo htmlspecialchars($_SESSION['utilizator']['nume']); ?>, la <?php echo date('d.m.Y H:i'); ?>.
    </div>
 
</body>
</html>
