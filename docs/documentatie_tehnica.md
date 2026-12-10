# IQ SERVICE — Documentație tehnică
 
Versiunea 1.0.0. Pentru instalare, vezi [README](../README.md).
 
## 1. Tehnologii
 
| Ce | Ce folosim | De ce |
|---|---|---|
| Server web | Apache (XAMPP local) | `.htaccess` pentru protecția folderelor |
| Limbaj | PHP 8, procedural | simplu de urmărit, fără framework |
| Bază de date | MariaDB / MySQL, prin PDO | interogări pregătite (`prepare`) peste tot |
| Interfață | HTML + Bootstrap 5.3 | aspect curat, merge și pe telefon |
| Configurare | fișierul `.env` | parolele și setările stau în afara codului |
 
## 2. Arhitectura
 
Orice pagină din `public/` urmează același drum:
 
1. `define('BASE_PATH', dirname(__DIR__))` — de aici pleacă toate căile.
2. `require app/init.php`, care: pornește sesiunea; pune funcția pentru erori neprevăzute (pagină omenească + `storage/logs/app.log`); definește `APP_VERSIUNE`; citește `.env`; deschide conexiunea PDO; încarcă `app/liste.php`; trimite la login pe cine nu e autentificat (în afară de `login.php` și `api.php`); definește `areRol()` și `cereRol()`.
3. Pagina face partea de **logică** (citește, verifică, salvează), apoi partea de **afișare** între `app/Views/antet.php` și `app/Views/subsol.php`.
 
Paginile care nu sunt pentru ecran (exportul CSV, backup-ul, API-ul, fișa PDF) nu folosesc antetul și subsolul.
 
## 3. Securitate
 
| Risc | Cum ne apărăm | Unde |
|---|---|---|
| Injecție SQL | `prepare()` + `execute()` cu parametri | toate interogările cu date de la utilizator |
| Cod străin în pagină (XSS) | `htmlspecialchars()` la afișare | toate paginile |
| Parole furate din bază | `password_hash()` / `password_verify()` | `utilizatori`, `login.php` |
| Acces fără drept | `cereRol()`, `areRol()`, „agentul vede doar ale lui” | `init.php`, listele și fișele |
| Fișiere interne citite din browser | `.htaccess`: doar `public/` e deschis | rădăcina proiectului |
| Detalii tehnice la erori | `APP_DEBUG=false` pe server | `.env`, verificat de Diagnostic |
| Chei API furate din bază | se păstrează doar amprenta `sha256` | `cheie_api.php`, `api.php` |
 
## 4. Roluri și drepturi
 
| Modul | administrator | operator | agent |
|---|---|---|---|
| Clienți, contacte, echipamente: văd | da | da | da |
| Clienți, contacte, echipamente: adaug, modific | da | da | nu |
| Import CSV clienți | da | da | nu |
| Solicitări: văd | toate | toate | doar ale lui |
| Solicitări: adaug, aloc | da | da | nu |
| Solicitări: schimb statusul | da | da | doar ale lui: în lucru, rezolvată |
| Activități: adaug | da | da | da (legate doar de solicitările lui) |
| Rapoarte, export CSV | da | da | nu |
| Categorii, servicii: adaug | da | nu | nu |
| Utilizatori, Diagnostic, backup, structura bazei | da | nu | nu |
| Fișa PDF, cheia API | da | da | da |
 
## 5. Paginile
 
| Pagina | Ce face |
|---|---|
| `login.php`, `logout.php` | intrarea și ieșirea din cont |
| `index.php` | tabloul de bord |
| `clienti.php`, `client.php`, `client_adauga.php`, `client_editeaza.php`, `client_dezactiveaza.php` | clienții |
| `contacte.php`, `contact_adauga.php`, `contact_sterge.php` | persoanele de contact |
| `echipamente.php`, `echipament_adauga.php`, `categorii.php` | echipamentele și categoriile lor |
| `servicii.php` | catalogul de servicii |
| `solicitari.php`, `solicitare.php`, `solicitare_adauga.php`, `solicitare_aloca.php`, `solicitare_status.php` | solicitările |
| `activitate_adauga.php` | activitățile |
| `rapoarte.php`, `export_solicitari.php` | rapoarte pe perioadă și export CSV |
| `import_clienti.php` | import de clienți din CSV |
| `fisa_client_pdf.php` | fișa clientului pentru tipărire și PDF |
| `api.php`, `cheie_api.php` | API JSON și cheia lui |
| `utilizatori.php`, `utilizator_adauga.php` | utilizatorii |
| `diagnostic.php`, `backup.php`, `structura_bd.php` | administrarea instalării |
 
## 6. Baza de date
 
Scripturile din `database/` se rulează în ordine, de la `01` la `13`. Structura de mai jos e generată din aplicație: Diagnostic → **Structura bazei de date**.
 
 
## 7. API
 
Cheia se trimite în antetul `X-Api-Key` (o generează fiecare utilizator din meniu → Cheia API).
 
| Cerere | Răspuns |
|---|---|
| `GET api.php?resursa=solicitari` | `200`, `{"total": N, "solicitari": [...]}` |
| `GET api.php?resursa=solicitari&id=7` | `200`, solicitarea cu lista `activitati` |
| fără cheie sau cheie greșită | `401` |
| solicitarea altui agent | `403` |
| solicitare inexistentă | `404` |
| resursă necunoscută | `400` |
 
## 8. Teste și publicare
 
- Teste manuale: [plan_testare.md](plan_testare.md). Teste automate: `C:\xampp\php\php.exe tests\ruleaza.php`.
- Publicare, backup, rollback: [publicare_si_rollback.md](publicare_si_rollback.md).
 
## 9. Dezvoltări posibile
 
- Serviciul din catalog ales direct în solicitare (azi catalogul e separat).
- Schimbarea parolei din aplicație, de către utilizator.
- Notificări pe e-mail la alocare și la schimbarea statusului.
- Adăugarea de solicitări prin API (azi API-ul doar citește).
- Teste cu PHPUnit și instalarea bibliotecilor cu Composer.
