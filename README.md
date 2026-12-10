# IQ SERVICE
 
Aplicație web de tip CRM pentru o firmă de service tehnic: clienți, echipamente, solicitări de intervenție, activități, rapoarte. Proiect realizat în cadrul cursului *Proiectant sisteme informatice*.
 
## Ce face
 
- Clienți, persoane de contact și echipamente, cu import din CSV.
- Solicitări de intervenție: prioritate, status, alocare la tehnician, istoric.
- Activități (telefoane, vizite, intervenții) cu durata lor.
- Tablou de bord, filtre și paginare, rapoarte pe perioadă, export CSV.
- Fișa clientului pentru tipărire și PDF.
- API JSON cu cheie, pentru alte programe.
- Trei roluri: administrator, operator, agent (tehnician).
 
## Cerințe
 
- PHP 8 sau mai nou, cu extensiile `pdo_mysql` și `mbstring`.
- MySQL sau MariaDB.
- Apache cu `.htaccess` activ (de exemplu XAMPP pe Windows).
 
## Instalare locală (XAMPP)
 
1. Copiază folderul `iq-service` în `C:\xampp\htdocs`.
2. În phpMyAdmin, rulează în ordine scripturile din `database`, de la `01_creare_baza.sql` la `13_api_cheie.sql`. Primul face baza `iq_service` și utilizatorul MySQL `iq_user`.
3. Copiază `.env.example` cu numele `.env` și completează `DB_USER=iq_user` și `DB_PASS=IqLab2026!` (parola din `01_creare_baza.sql`). Pe calculatorul tău poți pune `APP_DEBUG=true`.
4. Deschide `http://localhost/iq-service/public`.
5. Verifică instalarea: intră ca administrator → Utilizatori → **Diagnosticul aplicației** (totul verde).
 
## Conturi de test
 
| Cont | Rol |
|---|---|
| `ana@iqservice.exemplu.ro` | administrator |
| `mihai@iqservice.exemplu.ro` | operator |
| `radu@iqservice.exemplu.ro` | agent |
 
Parola tuturor: `Parola123!`. **Pe server se schimbă** (vezi `docs/publicare_si_rollback.md`).
 
## Structura proiectului
 
| Folder | Ce conține |
|---|---|
| `public/` | paginile aplicației; singurul folder deschis din browser |
| `app/` | pornirea comună (`init.php`), listele fixe, antetul și subsolul |
| `config/` | citirea `.env` și conexiunea la baza de date |
| `database/` | scripturile SQL și fișierul de probă pentru import |
| `storage/logs/` | jurnalul de erori (`app.log`) |
| `tests/` | testele automate |
| `docs/` | documentația |
 
## Teste
 
```
C:\xampp\php\php.exe tests\ruleaza.php
```
 
## Documentație
 
- [Documentația tehnică](docs/documentatie_tehnica.md)
- [Manualul utilizatorului](docs/manual_utilizare.md)
- [Planul și raportul de testare](docs/plan_testare.md)
- [Publicare, backup și rollback](docs/publicare_si_rollback.md)
- [Istoricul versiunilor](CHANGELOG.md)
