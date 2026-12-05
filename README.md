# Sport Lab

Sito web gestionale per un centro sportivo, sviluppato in **PHP** con database **MySQL/MariaDB**.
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
| Home | Pagina iniziale con sezione hero, punti di forza, corsi ed eventi in evidenza letti direttamente dal database | [index.php](index.php) |
| Corsi | Elenco dei corsi attivi con dettagli, durata, prezzo e posti disponibili | [corsi.php](corsi.php) |
| Eventi | Elenco dei prossimi eventi (data >= oggi) con luogo, orari e prezzo | [eventi.php](eventi.php) |
| Prenotazioni | Prenotazione di uno spazio con controllo di disponibilità e calcolo automatico del prezzo | [prenotazioni.php](prenotazioni.php) |
| Contatti | Form di contatto con salvataggio del messaggio a database e mappa Google Maps | [contatti.php](contatti.php) |
| Registrazione | Creazione nuovo utente con validazione email univoca e password cifrata | [registrazione.php](registrazione.php) |
| Login | Autenticazione utente tramite email e avvio della sessione | [login.php](login.php) |
| Logout | Distruzione della sessione e redirect al login | [logout.php](logout.php) |
| Profilo | Area riservata: modifica dati personali, cambio password, storico prenotazioni e iscrizioni ai corsi | [profilo.php](profilo.php) |

Navigazione condivisa con evidenziazione della pagina attiva e menu utente/ospite in [header.php](header.php).

---

## Stack tecnologico

- **Backend:** PHP (PDO e mysqli), sessioni native PHP
- **Database:** MySQL / MariaDB (schema `sportlab`)
- **Frontend:** HTML5, CSS3, JavaScript vanilla (fetch API)
- **Librerie esterne (via CDN):** Font Awesome 6, Google Fonts (Roboto)
- **Ambiente di sviluppo di riferimento:** MAMP (user `root`, password `root`)

---

## Struttura del progetto

```
SportLab/
├── api/                     # Endpoint JSON (AJAX)
│   ├── get_corsi.php        # Ultimi 6 corsi attivi in JSON
│   └── get_eventi.php       # Prossimi 4 eventi in JSON
├── config/
│   └── database.php         # Connessione PDO al database ($pdo)
├── immagini/                # Immagini statiche del sito
├── js/
│   ├── carica-corsi.js      # Caricamento dinamico corsi (fetch)
│   ├── carica-eventi.js     # Caricamento dinamico eventi (fetch)
│   └── menu.js              # Menu, link attivo, smooth scroll, navbar scroll
├── stili/
│   └── stile.css            # Foglio di stile principale
├── stilif/
│   └── stile1.css           # Variante/backup del foglio di stile
├── header.php               # Header e navigazione riutilizzabili
├── index.php                # Home page (connessione mysqli diretta)
├── index2.php               # Variante della home con header condiviso
├── corsi.php                # Pagina corsi
├── eventi.php               # Pagina eventi
├── prenotazioni.php         # Pagina prenotazione spazi
├── contatti.php             # Pagina contatti
├── login.php                # Login utente
├── registrazione.php        # Registrazione utente
├── logout.php               # Logout utente
├── profilo.php              # Area profilo utente
└── profilo.html             # Vecchia versione statica del profilo (non utilizzata)
```

---

## Requisiti

- PHP 7.4 o superiore con estensione **PDO MySQL** e **mysqli**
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

5. Aprire nel browser la URL del progetto, ad esempio `http://localhost/SportLab/`.

---

## Configurazione del database

La connessione PDO è definita in [config/database.php](config/database.php):

```php
$host = 'localhost';
$dbname = 'sportlab';
$username = 'root';
$password = 'root';
```

L'home page [index.php](index.php) apre invece una propria connessione con **mysqli** e le stesse
credenziali definite inline.

### Tabelle utilizzate dal codice

Le tabelle sotto riportate sono quelle referenziate dalle query presenti nel codice sorgente:

| Tabella | Utilizzo | Colonne principali utilizzate |
|---------|----------|-------------------------------|
| `utenti` | Account e profilo | `ID_Utente`, `Nome`, `Cognome`, `Email`, `Password`, `Telefono`, `Data_Nascita`, `Data_Iscrizione`, `Attivo` |
| `corsi` | Corsi del centro | `ID_Corso`, `Nome`, `Descrizione`, `Durata`, `Prezzo`, `Costo`, `Posti_Disponibili`, `Data_Inizio`, `ID_Istruttore`, `Immagine`, `Attivo` |
| `eventi` | Eventi | `ID_Evento`, `Nome`, `Descrizione`, `Data`, `Ora_Inizio`, `Ora_Fine`, `Luogo`, `Prezzo`, `Costo_Partecipazione`, `ID_Istruttore`, `ID_Spazio`, `Immagine` |
| `istruttori` | Anagrafica istruttori | `ID_Istruttore`, `Nome`, `Cognome` |
| `spazi` | Spazi prenotabili | `ID_Spazio`, `Nome`, `Descrizione`, `Capacita`, `Prezzo_Ora`, `Immagine`, `Attivo` |
| `prenotazioni` | Prenotazioni lette nel profilo | `ID_Prenotazione`, `ID_Utente`, `ID_Spazio`, `Data`, `Ora_Inizio`, `Ora_Fine`, `Stato`, `Note` |
| `prenotazioni_spazi` | Prenotazioni create/verificate in fase di booking | `ID_Utente`, `ID_Spazio`, `Data`, `Ora_Inizio`, `Ora_Fine`, `Stato`, `Importo_Totale` |
| `iscrizioni_corsi` | Iscrizioni dell'utente ai corsi | `ID_Utente`, `ID_Corso`, `Data_Iscrizione` |
| `messaggi` | Messaggi dal form contatti | `Nome`, `Email`, `Oggetto`, `Messaggio`, `Data_Invio` |

> Nota: `index.php` legge i corsi dalle colonne `Tipo_corso`, `Data_corsi`, `Numero_Max_Partecipanti`
> e gli eventi da `Tipo_evento`, `Data_eventi`, `Numero_Max_Partecipanti`, mentre le altre pagine
> usano `Nome`, `Data`, `Posti_Disponibili`, ecc. Questo disallineamento è descritto in
> [Limiti noti](#limiti-noti-e-debito-tecnico).

---

## Utilizzo

- **Visitatore:** naviga Home, Corsi, Eventi e Contatti; per prenotare o iscriversi viene
  reindirizzato al login.
- **Utente registrato:** effettua il login, prenota gli spazi dal calendario di
  [prenotazioni.php](prenotazioni.php) e gestisce i propri dati in [profilo.php](profilo.php).

---

## Sicurezza

- Le password vengono cifrate alla registrazione con `password_hash()`.
- Le query su `utenti`, `prenotazioni` e `iscrizioni_corsi` usano **prepared statement PDO**.
- L'output testuale passa da `htmlspecialchars()` per mitigare XSS.

Punti aperti di sicurezza sono elencati nella sezione seguente.

---

## Limiti noti e debito tecnico

1. **Inclusione header errata:** le pagine `corsi.php`, `eventi.php`, `contatti.php`,
   `login.php`, `registrazione.php`, `prenotazioni.php` e `index2.php` includono
   `includes/header.php`, ma il file si trova nella root come [header.php](header.php)
   (la cartella `includes/` non esiste). Serve correggere il percorso di `require_once`.
2. **Login non verifica la password:** [login.php](login.php) controlla solo l'esistenza
   dell'email e non esegue `password_verify()`, pur avendo le password cifrate. Da correggere.
3. **Due tabelle di prenotazione:** [prenotazioni.php](prenotazioni.php) scrive su
   `prenotazioni_spazi`, mentre [profilo.php](profilo.php) legge da `prenotazioni`. Le due
   devono essere unificate.
4. **Doppia modalità di connessione:** convivenza tra PDO ([config/database.php](config/database.php))
   e mysqli diretto in [index.php](index.php). Andrebbe uniformata su PDO.
5. **Colonne disallineate tra pagine** (`Tipo_corso` vs `Nome`, `Data_corsi` vs `Data`, ecc.).
6. **File e pagine mancanti:** sono referenziate ma assenti `iscrizione_corso.php` e
   `iscrizione_evento.php`; le immagini dei corsi/eventi puntano a `images/...` mentre la
   cartella presente è `immagini/`.
7. **Assenza di protezione CSRF** sui form POST.
8. **File non più utilizzati:** [profilo.html](profilo.html) e [stilif/stile1.css](stilif/stile1.css).
9. **Credenziali in chiaro** nel file di configurazione.
10. **Nessun file `.gitignore`**: al momento vengono versionati tutti i file presenti.

---

© 2025 Sport Lab
