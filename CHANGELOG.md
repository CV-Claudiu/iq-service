# Istoricul versiunilor
 
## 1.0.0 — decembrie 2026
 
Prima versiune completă.
 
- **Fundația:** structura proiectului, `.env`, conexiunea PDO, `.htaccess`, antet și subsol comune.
- **Clienți:** listă, fișă, adăugare, modificare, dezactivare; persoane de contact; echipamente pe categorii; catalogul de servicii.
- **Utilizatori și roluri:** login, parole cu `password_hash`, administrator / operator / agent.
- **Solicitări:** adăugare, status și istoric, alocare la tehnician, activități cu durată.
- **Lucrul zilnic:** filtre, căutare și paginare; tablou de bord; rapoarte pe perioadă; export CSV.
- **Date:** import CSV de clienți, cu verificare pe fiecare rând.
- **Pentru client:** fișa clientului pentru tipărire și PDF.
- **Pentru alte programe:** API JSON cu cheie.
- **Stabilitate:** Diagnosticul aplicației, pagină de eroare omenească și jurnal, teste manuale și automate.
- **Publicare:** versiunea în aplicație, `.env.example`, backup ca fișier `.sql`, procedura de publicare și rollback.
- **Documentație:** README, documentația tehnică, manualul utilizatorului.
 
### Defecte rezolvate
 
- **D1** (testare): o durată de activitate foarte mare dădea eroare; acum durata e între 1 și 1440 de minute.
