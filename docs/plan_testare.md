# IQ SERVICE — Plan și raport de testare
 
## 1. Ce testăm
 
- **Aplicația:** IQ SERVICE, versiunea de la finalul Zilei 27.
- **Mediul:** XAMPP pe Windows, browser Chrome sau Edge, baza de date cu datele de test (scripturile 01–13).
- **Conturile:** ana@ (administrator), mihai@ (operator), radu@ și ioana@ (agenți), toate cu parola `Parola123!`.
- **Data testării:** ____________  **Testat de:** ____________
 
## 2. Tipuri de cazuri
 
- **Normal:** omul face ce trebuie, aplicația face ce trebuie.
- **Negativ:** omul greșește sau încearcă ceva interzis; aplicația refuză frumos.
- **Limită:** valori la margine: gol, zero, foarte mare, pagina 999.
 
## 3. Cazuri de test
 
| ID | Modul | Tip | Cont | Pași | Ce aștept | Rezultat |
|---|---|---|---|---|---|---|
| T01 | Login | normal | mihai@ | Login cu parola corectă | Pagina de start, numele sus în meniu | |
| T02 | Login | negativ | — | Login cu parola `gresita` | „E-mailul sau parola nu sunt corecte.” | |
| T03 | Login | negativ | — | Fereastră privată → `index.php` | Pagina de login | |
| T04 | Roluri | negativ | radu@ | Bara de adresă: `utilizatori.php` | „Nu ai acces la această pagină.” | |
| T05 | Clienți | negativ | mihai@ | Client nou, orașul gol → Salvează | „Orașul este obligatoriu.” | |
| T06 | Clienți | normal | mihai@ | Client nou „Test Testare SRL”, Cluj-Napoca | Apare în lista de clienți | |
| T07 | Solicitări | negativ | mihai@ | Solicitare nouă fără titlu | „Titlul este obligatoriu.” | |
| T08 | Solicitări | normal | radu@ | Meniu → Solicitări | Toate au tehnicianul Radu Stan | |
| T09 | Solicitări | negativ | ioana@ | Bara de adresă: `solicitare.php?id=1` | „Nu ai acces la această solicitare.” | |
| T10 | Filtre | limită | mihai@ | Solicitări → caut `zzzz` | „Total: 0”, fără eroare | |
| T11 | Paginare | limită | mihai@ | Bara de adresă: `solicitari.php?pagina=999` | Ultima pagină, fără eroare | |
| T12 | Activități | limită | radu@ | Activitate nouă, durata `0` | Mesaj despre durată, nu se salvează | |
| T13 | Activități | limită | radu@ | Activitate nouă, durata `99999999999` | Mesaj despre durată, nu se salvează | |
| T14 | Import | normal | mihai@ | Import CSV → `clienti_import.csv` → Verifică | „Rânduri bune: 3 din 7” (sau 0, dacă e importat deja) | |
| T15 | Fișa PDF | negativ | mihai@ | Bara de adresă: `fisa_client_pdf.php?id=999` | „Clientul nu există.” | |
| T16 | API | negativ | — | PowerShell: `curl.exe -i "...api.php?resursa=solicitari"` | 401, „Nu ești autentificat.” | |
 
## 4. Defecte găsite
 
| Nr. | Caz | Ce s-a întâmplat | Gravitate | Stare |
|---|---|---|---|---|
