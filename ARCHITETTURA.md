# Documento Architetturale — Sport Lab

> Documento di riferimento sull'architettura del progetto **Sport Lab**.
> Descrive struttura, componenti, flussi, modello dati e criticità tecniche rilevate
> direttamente dal codice sorgente. Per le istruzioni operative vedi [README.md](README.md).

---

## 1. Scopo e contesto

Sport Lab è un'applicazione web **monolitica** per la gestione di un centro sportivo.
Il sistema serve tre tipologie di utenti:

- **Ospite** — consulta contenuti pubblici (home, corsi, eventi, contatti).
- **Utente autenticato** — prenota spazi, si iscrive ai corsi, gestisce il profilo.
- **Amministratore** (implicito) — non esiste un pannello dedicato nell'applicazione
  attuale; i dati sono gestiti direttamente sul database.

L'obiettivo funzionale è un sito integrato che unisca vetrina, area riservata e
prenotazioni in un'unica base di codice PHP.

---

## 2. Panoramica del sistema

Il sistema adotta un'architettura **server-side rendering** con PHP: ogni pagina è uno
script che combina logica, accesso ai dati e markup HTML. L'accesso ai dati è centralizzato
in `config/`, l'header è condiviso in `includes/`. La parte dinamica lato client è limitata
a due endpoint AJAX opzionali e a piccoli script di interazione.

```
┌───────────────────────────────────────────────┐
│                    Browser                    │
│   HTML  ·  CSS  ·  JavaScript (fetch)         │
└───────────────┬───────────────────────────────┘
                │ HTTP (GET / POST)
┌───────────────▼───────────────────────────────┐
│              Server Web (Apache)              │
│                                               │
│   ┌───────────────────────────────────────┐   │
│   │        Applicazione PHP (Pages)       │   │
│   │  index · corsi · eventi · contatti    │   │
│   │  prenotazioni · login · registrazione │   │
│   │  profilo · logout                     │   │
│   └───┬──────────────┬──────────────┬──────┘   │
│       │              │              │          │
│  ┌────▼─────┐  ┌─────▼──────┐  ┌────▼───────┐  │
│  │includes/ │  │  API JSON  │  │ Sessione   │  │
│  │header.php│  │ api/get_*  │  │ PHP ($_SE  │  │
│  │(header)  │  │            │  │ SSION)     │  │
│  └──────────┘  └─────┬──────┘  └────────────┘  │
│                      │                         │
│         ┌────────────▼─────────────────┐       │
│         │  Data Access (PDO)           │       │
│         │  config/database.php         │       │
│         │  config/queries.php          │       │
│         └────────────┬─────────────────┘       │
└──────────────────────┼─────────────────────────┘
                       │
┌──────────────────────▼─────────────────────────┐
│             MySQL  ·  schema `sportlab`        │
└────────────────────────────────────────────────┘
```

---

## 3. Architettura a livelli

L'applicazione non è formalmente stratificata (niente MVC completo), ma il codice è
riconducibile a tre livelli logici, ora **separati in cartelle dedicate**:

| Livello | Responsabilità | Collocazione nel progetto |
|---------|----------------|---------------------------|
| **Presentazione (View)** | Markup HTML, CSS, interazioni JS | [stili/stile.css](stili/stile.css), [stili/header.css](stili/header.css), [js/](js), blocchi HTML delle pagine |
| **Applicazione / Logica (Controller)** | Gestione richieste, validazione input, sessioni, redirect | Parte iniziale delle pagine `.php` (`if ($_SERVER['REQUEST_METHOD'] === 'POST')`, ecc.) |
| **Accesso ai dati (Model)** | Connessione e query SQL | [config/database.php](config/database.php) (connessione), [config/queries.php](config/queries.php) (query) |

### 3.1 Pattern ricorrente delle pagine

Tutte le pagine seguono lo stesso schema sequenziale:

```
1. session_start()                       → avvia la sessione
2. require_once 'config/database.php'    → ottiene $pdo
3. (eventuale) require_once 'config/queries.php' → funzioni query riutilizzabili
4. (eventuale) controllo login           → redirect a login.php se non autenticato
5. elaborazione richiesta POST           → validazione + query + messaggi
6. require_once 'includes/header.php'    → header condiviso (unico punto)
7. markup HTML (mixed PHP/HTML)          → output dei dati con htmlspecialchars()
8. footer + <script>                     → chiusura pagina
```

L'header non è più duplicato: è definito **solo** in [includes/header.php](includes/header.php).

---

## 4. Componenti principali

### 4.1 Configurazione e accesso ai dati

- [config/database.php](config/database.php) crea una connessione **PDO** condivisa (`$pdo`)
  con `ERRMODE_EXCEPTION` e `FETCH_ASSOC`. È l'**unico** punto di connessione del progetto
  (nessuna connessione `mysqli` o duplicata inline). Include la porta MAMP `8889`.
- [config/queries.php](config/queries.php) raccoglie le **query SQL riutilizzabili** come
  funzioni che ricevono `$pdo`:

  | Funzione | Descrizione |
  |----------|-------------|
  | `getCorsi(PDO $pdo)` | Tutti i corsi, ordinati per `Data_corsi`, `Ora_Inizio` |
  | `getEventi(PDO $pdo)` | Tutti gli eventi, ordinati per `Data_eventi`, `Ora_Inizio` |
  | `getSpazi(PDO $pdo)` | Tutti gli spazi, ordinati per `Nome` |
  | `getPrenotazioniUtente(PDO $pdo, int $idUtente)` | Prenotazioni di un utente (JOIN `spazi`) |
  | `getIscrizioniUtente(PDO $pdo, int $idUtente)` | Iscrizioni ai corsi di un utente (JOIN `corsi`, `istruttori`) |

### 4.2 Componenti condivisi

- [includes/header.php](includes/header.php) — **unico header del sito**. Avvia la sessione
  se assente e mostra il menu utente/ospite in base a `$_SESSION['user_id']`. Evidenzia la
  pagina attiva tramite `basename($_SERVER['PHP_SELF'])`.
- [stili/header.css](stili/header.css) — stile **dedicato all'header e ai bottoni**
  (`.navbar`, `.logo`, `.nav-links`, `.auth-buttons`, `.user-menu`, `.btn*`) con le relative
  media query. Estratto da `stile.css` per tenere separato lo stile dell'header fisso.
- [stili/stile.css](stili/stile.css) — foglio di stile principale (tema scuro, accento
  rosso `#ff4d4d`, font Roboto, layout responsive) per tutto il resto del sito.
- [js/menu.js](js/menu.js) — evidenziazione del link attivo, smooth scroll interno,
  toggle della navbar in base allo scroll.

### 4.3 Endpoint API (JSON)

| Endpoint | Metodo | Output |
|----------|--------|--------|
| [api/get_corsi.php](api/get_corsi.php) | GET | Primi 6 corsi con istruttore e data (senza prezzo: corsi gratuiti con abbonamento) |
| [api/get_eventi.php](api/get_eventi.php) | GET | Primi 4 eventi con istruttore, spazio, orari e costo |

I consumatori lato client sono [js/carica-corsi.js](js/carica-corsi.js) e
[js/carica-eventi.js](js/carica-eventi.js), che popolano dinamicamente i contenitori
`#corsi-container` e `#eventi-container`.

### 4.4 Gestione delle sessioni

- Avvio con `session_start()` in [includes/header.php](includes/header.php) e nelle pagine.
- Variabili di sessione usate: `$_SESSION['user_id']` e `$_SESSION['user_name']`.
- [logout.php](logout.php) svuota `$_SESSION`, elimina il cookie di sessione e chiama
  `session_destroy()`.

---

## 5. Flussi applicativi

### 5.1 Autenticazione

```
POST login.php
   └─ query: SELECT * FROM utenti WHERE Email = ?
        ├─ trovato e password_verify() OK → $_SESSION['user_id'/'user_name'] → redirect index.php
        └─ assente / password errata      → messaggio "Email o password non validi"
```

La password viene verificata con `password_verify()` contro l'hash salvato a registrazione.

### 5.2 Prenotazione di uno spazio

```
POST prenotazioni.php
   ├─ controllo login (altrimenti redirect a login.php)
   ├─ validazione campi
   ├─ controllo disponibilità: overlap orario su prenotazioni_spazi
   ├─ lettura Costo_Orario da spazi
   ├─ calcolo importo = durata_ore × Costo_Orario
   └─ INSERT in prenotazioni_spazi (Data_Prenotazione = NOW(), Importo_Totale)
```

La prenotazione viene poi mostrata in [profilo.php](profilo.php) tramite
`getPrenotazioniUtente()` (JOIN con `spazi`).

### 5.3 Registrazione

```
POST registrazione.php
   ├─ validazione campi + confronto password
   ├─ controllo unicità email (SELECT COUNT(*) FROM utenti WHERE Email = ?)
   └─ INSERT utenti (Password = password_hash(...), Data_Iscrizione = CURDATE(), Attivo = 1)
```

### 5.4 Iscrizione ai corsi

I corsi risultano **gratuiti con abbonamento**: nelle pagine e nelle API il prezzo non
viene mostrato (si paga singolarmente solo senza abbonamento). Le iscrizioni sono lette
in [profilo.php](profilo.php) tramite `getIscrizioniUtente()`.

---

## 6. Modello dati

Schema effettivo ricostruito interrogando il database `sportlab` (MySQL porta 8889).

```
utenti (ID_Utente PK)
   ├──< iscrizioni_corsi >── corsi (ID_Corso PK) ──> istruttori (ID_Istruttore PK)
   ├──< prenotazioni_spazi >── spazi (ID_Spazio PK)
   ├──< partecipazioni_eventi >── eventi (ID_Evento PK)
   ├──< abbonamenti
   └──< segnalazioni

corsi  ──> istruttori (ID_Istruttore), spazi (ID_Spazio)
eventi ──> istruttori (ID_Istruttore), spazi (ID_Spazio)
```

### 6.1 Entità e colonne reali

| Tabella | Colonne principali | Note |
|---------|--------------------|------|
| `utenti` | `ID_Utente`, `Nome`, `Cognome`, `Email`, `Password`, `Telefono`, `Data_Nascita`, `Data_Iscrizione`, `Attivo` | Password cifrata con `password_hash()` |
| `corsi` | `ID_Corso`, `Tipo_corso`, `Descrizione`, `Data_corsi`, `Ora_Inizio`, `Ora_Fine`, `Numero_Max_Partecipanti`, `ID_Istruttore`, `ID_Spazio`, `Costo` | Nessuna colonna `Attivo`/`Nome` |
| `eventi` | `ID_Evento`, `Tipo_evento`, `Descrizione`, `Data_eventi`, `Ora_Inizio`, `Ora_Fine`, `Numero_Max_Partecipanti`, `ID_Istruttore`, `ID_Spazio`, `Costo_Partecipazione` | Nessuna colonna `Nome`/`Data`/`Luogo` |
| `istruttori` | `ID_Istruttore`, `Nome`, `Cognome`, `Email`, `Telefono`, `Specializzazione`, `Data_Assunzione`, `Attivo` | Collegata a corsi ed eventi |
| `spazi` | `ID_Spazio`, `Nome`, `Capienza`, `Descrizione`, `Costo_Orario` | Nessuna colonna `Attivo`/`Capacita`/`Prezzo_Ora` |
| `prenotazioni_spazi` | `ID_Prenotazione`, `ID_Utente`, `ID_Spazio`, `Data`, `Ora_Inizio`, `Ora_Fine`, `Data_Prenotazione`, `Importo_Totale` | Unica tabella prenotazioni (nessuna `Stato`) |
| `iscrizioni_corsi` | `ID_Iscrizione`, `ID_Utente`, `ID_Corso`, `Data_Iscrizione` | |
| `partecipazioni_eventi` | `ID_Partecipazione`, `ID_Utente`, `ID_Evento`, `Data_Prenotazione` | |
| `abbonamenti` | `ID_Abbonamento`, `ID_Utente`, `Data_Inizio`, `Data_Fine`, `Costo`, `Tipo_abbonamento` | |
| `segnalazioni` | `ID_Segnalazione`, `ID_Utente`, `Titolo`, `Descrizione`, `Data_Invio`, `Risposta`, `Stato`, `Data_Risposta`, `ID_Responsabile` | |

> Non esistono nello schema le tabelle `prenotazioni` (solo `prenotazioni_spazi`) e
> `messaggi`. Vedi §8.

---

## 7. Frontend e design system

- **CSS:** [stili/stile.css](stili/stile.css) per il layout generale e
  [stili/header.css](stili/header.css) per header e bottoni. Non c'è versionamento dei token
  di design (colori/spazi ripetuti).
- **Responsive:** presenti media query (es. `max-width: 768px` per il menu) in `header.css`.
- **Icone:** Font Awesome via CDN. **Font:** Roboto via Google Fonts.
- **Interattività:** JavaScript vanilla; corsi/eventi possono essere caricati via AJAX,
  il resto è renderizzato server-side.

---

## 8. Sicurezza

### Controlli presenti

- Hash delle password con `password_hash()` alla registrazione.
- Verifica della password al login con `password_verify()`.
- Prepared statement PDO per le query parametriche (`utenti`, `prenotazioni_spazi`,
  `iscrizioni_corsi`, login, registrazione).
- Escaping dell'output con `htmlspecialchars()`.
- Controllo di autenticazione su [profilo.php](profilo.php) e [prenotazioni.php](prenotazioni.php).

### Criticità residue

| # | Problema | Impatto |
|---|----------|---------|
| S1 | Nessuna protezione CSRF sui form di login, registrazione, prenotazione e contatto | Alto |
| S2 | Credenziali DB in chiaro nel file di configurazione | Medio |
| S3 | Messaggi di errore PDO mostrati all'utente (information disclosure) | Medio |
| S4 | Tabella `messaggi` assente: il form di [contatti.php](contatti.php) fallisce in POST | Medio |
| S5 | Nessun rate limiting / blocco tentativi di login | Basso |

---

## 9. Debito tecnico e raccomandazioni

### Priorità alta

1. **Creare la tabella `messaggi`** (o rimuovere il salvataggio in contatti.php): il form di
   contatto esegue `INSERT INTO messaggi (...)` su una tabella inesistente.
2. **Completare le pagine mancanti** `iscrizione_corso.php` e `iscrizione_evento.php`,
   referenziate da [corsi.php](corsi.php) e [eventi.php](eventi.php).
3. **Aggiungere token CSRF** ai form (S1).
4. **Esternalizzare le credenziali** del database e aggiungere un **`.gitignore`**.

### Priorità media

5. Documentare lo schema con un file `schema.sql` per riproducibilità.
6. Ridurre la duplicazione del **footer**, oggi ripetuto in ogni pagina (estrarre un
   partial `includes/footer.php` come fatto per l'header).
7. Gestione centralizzata degli errori (non mostrare i messaggi PDO all'utente).

### Priorità bassa

8. Consolidare i fogli di stile con variabili CSS condivise.
9. Introdurre un **front-controller** e un routing centralizzato per ridurre la duplicazione.

---

## 10. Evoluzione proposta

Evoluzione incrementale mantenendo il monolite PHP, senza riscritture:

1. **Fase 1 — Stabilizzazione:** §9.1–§9.4, partial del footer, schema SQL, `.gitignore`.
2. **Fase 2 — Coerenza:** pagine di iscrizione mancanti, gestione errori centralizzata.
3. **Fase 3 — Sicurezza:** CSRF, logging, credenziali fuori dal codice.
4. **Fase 4 — Estensione:** pannello amministrativo, API REST complete.

---

## 11. Mappa file → responsabilità

| File | Livello | Responsabilità |
|------|---------|----------------|
| [config/database.php](config/database.php) | Data | Connessione PDO unica (porta 8889) |
| [config/queries.php](config/queries.php) | Data | Funzioni query riutilizzabili |
| [includes/header.php](includes/header.php) | View | Header e navigazione condivisi (unico) |
| [index.php](index.php) | Controller+View | Home: corsi/eventi in evidenza via `config/queries.php` |
| [corsi.php](corsi.php) | Controller+View | Elenco corsi (gratuiti con abbonamento) |
| [eventi.php](eventi.php) | Controller+View | Elenco eventi |
| [prenotazioni.php](prenotazioni.php) | Controller+View | Prenotazione spazi |
| [contatti.php](contatti.php) | Controller+View | Form contatti + salvataggio messaggi |
| [login.php](login.php) | Controller+View | Autenticazione con `password_verify()` |
| [registrazione.php](registrazione.php) | Controller+View | Creazione account |
| [logout.php](logout.php) | Controller | Distruzione sessione |
| [profilo.php](profilo.php) | Controller+View | Area riservata (dati, password, prenotazioni, iscrizioni) |
| [api/get_corsi.php](api/get_corsi.php) | Data/API | Corsi in JSON |
| [api/get_eventi.php](api/get_eventi.php) | Data/API | Eventi in JSON |
| [js/*.js](js) | View | Interazioni e caricamenti dinamici |
| [stili/stile.css](stili/stile.css) | View | Stile generale |
| [stili/header.css](stili/header.css) | View | Stile header e bottoni |

---

© 2025 Sport Lab
