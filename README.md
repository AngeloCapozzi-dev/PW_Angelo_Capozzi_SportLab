<img width="1919" height="918" alt="Screenshot 2026-12-26 173735" src="https://github.com/user-attachments/assets/e4ba1312-a845-4f08-b0ce-255a5a451175" />

# Sport Lab

Sito web gestionale per un centro sportivo, sviluppato in **PHP** con database **MySQL/PhpMyAdmin**.
Permette di consultare corsi ed eventi, effettuare prenotazioni di spazi, inviare messaggi di
contatto e gestire il proprio profilo utente tramite registrazione e login.

---

## Indice

1. [Funzionalità](#funzionalità)
2. [Stack tecnologico](#stack-tecnologico)
3. [Struttura del progetto](#struttura-del-progetto)
4. [Requisiti](#requisiti)
5. [Installazione](#installazione)
6. [Configurazione del database](#configurazione-del-database)
7. [Utilizzo](#utilizzo)
8. [Sicurezza](#sicurezza)
9. [Limiti noti e debito tecnico](#limiti-noti-e-debito-tecnico)

---

## Funzionalità

| Area | Descrizione | File |
|------|-------------|------|
| Home | Pagina iniziale con sezione hero, punti di forza, corsi ed eventi in evidenza letti dal database | [index.php](index.php) |
| Corsi | Elenco dei corsi con data, orario e posti disponibili; i corsi sono **gratuiti con abbonamento** (il prezzo non viene mostrato) | [corsi.php](corsi.php) |
| Eventi | Elenco degli eventi con data, orari, posti e costo di partecipazione | [eventi.php](eventi.php) |
| Prenotazioni | Prenotazione di uno spazio con controllo di disponibilità oraria e calcolo automatico dell'importo | [prenotazioni.php](prenotazioni.php) |
| Contatti | Form di contatto con mappa Google Maps | [contatti.php](contatti.php) |
| Registrazione | Creazione nuovo utente con validazione email univoca e password cifrata | [registrazione.php](registrazione.php) |
| Login | Autenticazione utente con verifica della password e avvio della sessione | [login.php](login.php) |
| Logout | Distruzione della sessione e redirect al login | [logout.php](logout.php) |
| Profilo | Area riservata: modifica dati personali, cambio password, storico prenotazioni e iscrizioni ai corsi | [profilo.php](profilo.php) |

La navigazione è condivisa e definita **in un unico punto** in [includes/header.php](includes/header.php),
con evidenziazione della pagina attiva e menu utente/ospite. Lo stile dell'header è separato in
[stili/header.css](stili/header.css).

---

## Stack tecnologico

- **Backend:** PHP (PDO), sessioni native PHP
- **Database:** MySQL / MariaDB (schema `sportlab`)
- **Frontend:** HTML5, CSS3, JavaScript vanilla (fetch API)
- **Librerie esterne (via CDN):** Font Awesome 6, Google Fonts (Roboto)
- **Ambiente di sviluppo di riferimento:** MAMP (user `root`, password `root`, porta MySQL `8889`)

---

## Struttura del progetto

```
SportLab/
├── api/                     # Endpoint JSON (AJAX)
│   ├── get_corsi.php        # Corsi in JSON (senza prezzo)
│   └── get_eventi.php       # Eventi in JSON
├── config/                  # Accesso ai dati (cartella separata)
│   ├── database.php         # Connessione PDO al database ($pdo)
│   └── queries.php          # Query SQL riutilizzabili (getCorsi, getEventi, ...)
├── immagini/                # Immagini statiche del sito
├── includes/
│   └── header.php           # Header e navigazione condivisi (unico)
├── js/
│   ├── carica-corsi.js      # Caricamento dinamico corsi (fetch)
│   ├── carica-eventi.js     # Caricamento dinamico eventi (fetch)
│   └── menu.js              # Menu, link attivo, smooth scroll, navbar scroll
├── stili/
│   ├── stile.css            # Foglio di stile principale
│   └── header.css           # Stile dell'header e dei bottoni
├── index.php                # Home page
├── corsi.php                # Pagina corsi
├── eventi.php               # Pagina eventi
├── prenotazioni.php         # Pagina prenotazione spazi
├── contatti.php             # Pagina contatti
├── login.php                # Login utente
├── registrazione.php        # Registrazione utente
├── logout.php               # Logout utente
└── profilo.php              # Area profilo utente
```

---

## Requisiti

- PHP 7.4 o superiore con estensione **PDO MySQL**
- MySQL 5.7+ / MariaDB 10.2+
- Un server web (Apache, Nginx) o un pacchetto locale come MAMP / XAMPP / WAMP

---

## Installazione

1. Clonare il repository nella cartella di root del server web:

   ```bash
   git clone https://github.com/AngeloCapozzi-dev/SportLab.git
   ```

2. Avviare il server web (es. MAMP) e assicurarsi che Apache e MySQL siano attivi.

3. Creare il database `sportlab` e importare le tabelle (vedi sezione successiva).

4. Configurare le credenziali di accesso al database in [config/database.php](config/database.php).

5. Aprire nel browser la URL del progetto. Con MAMP la porta di Apache è `8888`:

   ```
   http://localhost:8888/SportLab/
   ```

---

## Configurazione del database

L'unica connessione del progetto è definita in [config/database.php](config/database.php) (PDO):

```php
$host = 'localhost';
$port = 8889;          // porta MySQL di MAMP
$dbname = 'sportlab';
$username = 'root';
$password = 'root';
```

Le query riutilizzabili sono raccolte in [config/queries.php](config/queries.php), incluse dalle
pagine che ne hanno bisogno.

### Tabelle utilizzate dal codice

Colonne effettive presenti nel database `sportlab`:

| Tabella | Colonne principali |
|---------|--------------------|
| `utenti` | `ID_Utente`, `Nome`, `Cognome`, `Email`, `Password`, `Telefono`, `Data_Nascita`, `Data_Iscrizione`, `Attivo` |
| `corsi` | `ID_Corso`, `Tipo_corso`, `Descrizione`, `Data_corsi`, `Ora_Inizio`, `Ora_Fine`, `Numero_Max_Partecipanti`, `ID_Istruttore`, `ID_Spazio`, `Costo` |
| `eventi` | `ID_Evento`, `Tipo_evento`, `Descrizione`, `Data_eventi`, `Ora_Inizio`, `Ora_Fine`, `Numero_Max_Partecipanti`, `ID_Istruttore`, `ID_Spazio`, `Costo_Partecipazione` |
| `istruttori` | `ID_Istruttore`, `Nome`, `Cognome`, `Email`, `Telefono`, `Specializzazione`, `Data_Assunzione`, `Attivo` |
| `spazi` | `ID_Spazio`, `Nome`, `Capienza`, `Descrizione`, `Costo_Orario` |
| `prenotazioni_spazi` | `ID_Prenotazione`, `ID_Utente`, `ID_Spazio`, `Data`, `Ora_Inizio`, `Ora_Fine`, `Data_Prenotazione`, `Importo_Totale` |
| `iscrizioni_corsi` | `ID_Iscrizione`, `ID_Utente`, `ID_Corso`, `Data_Iscrizione` |
| `partecipazioni_eventi` | `ID_Partecipazione`, `ID_Utente`, `ID_Evento`, `Data_Prenotazione` |
| `abbonamenti` | `ID_Abbonamento`, `ID_Utente`, `Data_Inizio`, `Data_Fine`, `Costo`, `Tipo_abbonamento` |
| `segnalazioni` | `ID_Segnalazione`, `ID_Utente`, `Titolo`, `Descrizione`, `Data_Invio`, `Risposta`, `Stato`, `Data_Risposta`, `ID_Responsabile` |

> Nota: la tabella `messaggi` (usata dal form di [contatti.php](contatti.php)) **non esiste**
> nello schema → l'invio del form fallisce in POST. Vedi [Limiti noti](#limiti-noti-e-debito-tecnico).

---

## Utilizzo

- **Visitatore:** naviga Home, Corsi, Eventi e Contatti; per prenotare o iscriversi viene
  reindirizzato al login.
- **Utente registrato:** effettua il login, prenota gli spazi dal calendario di
  [prenotazioni.php](prenotazioni.php) e gestisce i propri dati in [profilo.php](profilo.php).

---

## Sicurezza

- Le password vengono cifrate alla registrazione con `password_hash()` e verificate al login
  con `password_verify()`.
- Le query parametriche usano **prepared statement PDO**.
- L'output testuale passa da `htmlspecialchars()` per mitigare XSS.

Punti aperti di sicurezza sono elencati nella sezione seguente.

---

## Limiti noti e debito tecnico

1. **Tabella `messaggi` assente:** [contatti.php](contatti.php) esegue
   `INSERT INTO messaggi (...)` su una tabella che non esiste nello schema, quindi l'invio del
   form fallisce in POST. Va creata la tabella oppure rimosso il salvataggio.
2. **Pagine di iscrizione mancanti:** [corsi.php](corsi.php) e [eventi.php](eventi.php)
   collegano a `iscrizione_corso.php` e `iscrizione_evento.php`, attualmente assenti.
3. **Assenza di protezione CSRF** sui form POST (login, registrazione, prenotazione, contatti).
4. **Credenziali in chiaro** nel file di configurazione [config/database.php](config/database.php).
5. **Messaggi di errore PDO** mostrati all'utente (information disclosure).
6. **Nessun file `.gitignore`**: al momento vengono versionati tutti i file presenti.
7. **Footer duplicato** in ogni pagina (si potrebbe estrarre un `includes/footer.php`).

---

© 2025 Sport Lab
