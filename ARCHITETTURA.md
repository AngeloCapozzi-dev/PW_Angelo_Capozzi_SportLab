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
script autonomo che combina logica, accesso ai dati e markup HTML. La parte dinamica lato
client è limitata a due endpoint AJAX opzionali e a piccoli script di interazione.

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
│   └───────┬───────────────────┬───────────┘   │
│           │                   │               │
│   ┌───────▼────────┐  ┌───────▼───────────┐   │
│   │  API JSON      │  │  Sessione PHP     │   │
│   │  api/get_*.php │  │  ($_SESSION)      │   │
│   └───────┬────────┘  └───────────────────┘   │
│           │                                   │
│   ┌───────▼───────────────────────────────┐   │
│   │   Data Access  (PDO / mysqli)         │   │
│   │   config/database.php  +  inline      │   │
│   └───────┬───────────────────────────────┘   │
└───────────┼───────────────────────────────────┘
            │
┌───────────▼───────────────────────────────────┐
│             MySQL  ·  schema `sportlab`       │
└───────────────────────────────────────────────┘
```

---

## 3. Architettura a livelli

L'applicazione non è formalmente stratificata, ma il codice è riconducibile a tre livelli
logici che in molte pagine coesistono nello stesso file.

| Livello | Responsabilità | Collocazione nel progetto |
|---------|----------------|---------------------------|
| **Presentazione (View)** | Markup HTML, CSS, interazioni JS | [stili/stile.css](stili/stile.css), [js/](js), blocchi HTML delle pagine, [header.php](header.php) |
| **Applicazione / Logica (Controller)** | Gestione richieste, validazione input, sessioni, redirect | Parte iniziale delle pagine `.php` (`if ($_SERVER['REQUEST_METHOD'] === 'POST')`, ecc.) |
| **Accesso ai dati (Model)** | Query SQL e connessione al database | [config/database.php](config/database.php), query inline nelle pagine, [api/](api) |

### 3.1 Pattern ricorrente delle pagine

Quasi tutte le pagine seguono lo stesso schema sequenziale:

```
1. session_start()                     → avvia la sessione
2. require_once 'config/database.php'  → ottiene $pdo
3. (eventuale) controllo login          → redirect a login.php se non autenticato
4. elaborazione richiesta POST          → validazione + query + messaggi
5. require_once 'includes/header.php'   → header condiviso
6. markup HTML (mixed PHP/HTML)         → output dei dati con htmlspecialchars()
7. footer + <script>                    → chiusura pagina
```

Questo schema è **duplicato** in ogni pagina: non esiste un front-controller né un sistema
di routing unico.

---

## 4. Componenti principali

### 4.1 Configurazione e accesso ai dati

- [config/database.php](config/database.php) crea una connessione **PDO** condivisa (`$pdo`)
  con `ERRMODE_EXCEPTION` e `FETCH_ASSOC`. È il punto di accesso standard usato dalla
  maggior parte delle pagine e dagli endpoint API.
- [index.php](index.php) **non** usa PDO: apre una connessione **mysqli** indipendente con
  credenziali duplicate inline. È l'unica pagina con questa eccezione.

### 4.2 Componenti condivisi

- [header.php](header.php) — header + navigazione, avvia la sessione se assente e mostra
  il menu utente/ospite in base a `$_SESSION['user_id']`.
- [js/menu.js](js/menu.js) — evidenziazione del link attivo, smooth scroll interno,
  toggle della navbar in base allo scroll.
- [stili/stile.css](stili/stile.css) — foglio di stile principale (tema scuro navbar
  `#1a1a1a`, accento rosso `#ff4d4d`, font Roboto, layout responsive).

### 4.3 Endpoint API (JSON)

| Endpoint | Metodo | Output |
|----------|--------|--------|
| [api/get_corsi.php](api/get_corsi.php) | GET | Ultimi 6 corsi attivi con istruttore, data e costo, formattati in JSON |
| [api/get_eventi.php](api/get_eventi.php) | GET | Prossimi 4 eventi con istruttore, spazio, orari e costo, formattati in JSON |

I consumatori lato client sono [js/carica-corsi.js](js/carica-corsi.js) e
[js/carica-eventi.js](js/carica-eventi.js), che popolano dinamicamente i contenitori
`#corsi-container` e `#eventi-container`.

### 4.4 Gestione delle sessioni

- Avvio con `session_start()` in [header.php](header.php) e nelle pagine che lo richiedono.
- Variabili di sessione usate: `$_SESSION['user_id']` e `$_SESSION['user_name']`.
- [logout.php](logout.php) svuota `$_SESSION`, elimina il cookie di sessione e chiama
  `session_destroy()`.

---

## 5. Flussi applicativi

### 5.1 Autenticazione

```
POST login.php
   └─ query: SELECT * FROM utenti WHERE Email = ?
        ├─ trovato  → $_SESSION['user_id'], $_SESSION['user_name']  → redirect index.php
        └─ assente  → messaggio di errore
```

> Nel codice attuale il controllo si ferma all'esistenza dell'email: **la password non viene
> verificata** con `password_verify()`. Vedi §8.

### 5.2 Prenotazione di uno spazio

```
POST prenotazioni.php
   ├─ validazione campi
   ├─ controllo disponibilità su prenotazioni_spazi (overlap orario + Stato in 'Confermata'/'In Attesa')
   ├─ lettura Prezzo_Ora da spazi
   ├─ calcolo importo = durata_ore × Prezzo_Ora
   └─ INSERT in prenotazioni_spazi (Stato = 'In Attesa')
```

La prenotazione viene poi mostrata in [profilo.php](profilo.php), che però legge dalla
tabella `prenotazioni` (non da `prenotazioni_spazi`). Vedi §8.

### 5.3 Registrazione

```
POST registrazione.php
   ├─ validazione campi + confronto password
   ├─ controllo unicità email (SELECT COUNT(*) FROM utenti WHERE Email = ?)
   └─ INSERT utenti (Password = password_hash(...), Data_Iscrizione = CURDATE(), Attivo = 1)
```

---

## 6. Modello dati

Schema logico ricostruito dalle query presenti nel codice (chiavi esterne dedotte dalle
`JOIN`). Non esistono migrazioni o file `.sql` nel repository: lo schema va creato a mano.

```
utenti (ID_Utente PK)
   │
   ├──< iscrizioni_corsi >── corsi (ID_Corso PK) ──> istruttori (ID_Istruttore PK)
   │
   ├──< prenotazioni ─────────> spazi (ID_Spazio PK)
   └──< prenotazioni_spazi ───> spazi

eventi (ID_Evento PK) ──> istruttori (ID_Istruttore PK, nullable)
                      └──> spazi (ID_Spazio PK)

messaggi (autonoma, dal form contatti)
```

### 6.1 Entità

| Entità | Ruolo | Note |
|--------|-------|------|
| `utenti` | Account e anagrafica | Password cifrata, flag `Attivo` |
| `istruttori` | Anagrafica istruttori | Collegata a corsi ed eventi |
| `spazi` | Spazi prenotabili | Prezzo orario, capacità, flag `Attivo` |
| `corsi` | Corsi erogati | Istruttore, prezzo, posti disponibili, flag `Attivo` |
| `eventi` | Eventi | Data, orari, luogo, spazio e istruttore opzionali |
| `prenotazioni` | Storico prenotazioni (lettura) | Tabella letta in [profilo.php](profilo.php) |
| `prenotazioni_spazi` | Prenotazioni (scrittura) | Tabella scritta in [prenotazioni.php](prenotazioni.php) |
| `iscrizioni_corsi` | Iscrizioni utente-corso | Letta nel profilo |
| `messaggi` | Messaggi dal form contatti | Scritta in [contatti.php](contatti.php) |

### 6.2 Disallineamenti sullo schema

Il modello dati **non è coerente** tra le pagine: la stessa entità è letta con nomi di
colonna diversi a seconda del file.

| Concetto | [index.php](index.php) | Altre pagine / API |
|----------|------------------------|--------------------|
| Nome corso | `Tipo_corso` | `Nome` |
| Data corso | `Data_corsi` | `Data_Inizio` |
| Posti corso | `Numero_Max_Partecipanti` | `Posti_Disponibili` |
| Nome evento | `Tipo_evento` | `Nome` |
| Data evento | `Data_eventi` | `Data` |

Questo indica l'esistenza di **due versioni dello schema** o di tabelle legacy non allineate.

---

## 7. Frontend e design system

- **CSS:** due fogli quasi equivalenti — [stili/stile.css](stili/stile.css) (usato) e
  [stilif/stile1.css](stilif/stile1.css) (variante/backup). Non c'è versionamento dei token
  di design (colori/spazi ripetuti inline).
- **Responsive:** presenti media query (es. `max-width: 768px` per il menu).
- **Icone:** Font Awesome via CDN. **Font:** Roboto via Google Fonts.
- **Interattività:** JavaScript vanilla; solo i corsi/eventi possono essere caricati via AJAX,
  il resto è renderizzato server-side.

---

## 8. Sicurezza

### Controlli presenti

- Hash delle password con `password_hash()` alla registrazione.
- Prepared statement PDO per le query parametriche su `utenti`, `prenotazioni`, `iscrizioni_corsi`.
- Escaping dell'output con `htmlspecialchars()`.
- Controllo di autenticazione su [profilo.php](profilo.php) e [prenotazioni.php](prenotazioni.php).

### Criticità

| # | Problema | Impatto |
|---|----------|---------|
| S1 | Il login non esegue `password_verify()`: basta conoscere un'email per accedere | **Critico** |
| S2 | Nessuna protezione CSRF sui form di login, registrazione, prenotazione e contatto | Alto |
| S3 | Credenziali DB in chiaro nel file di configurazione | Medio |
| S4 | Messaggi di errore PDO mostrati all'utente (information disclosure) | Medio |
| S5 | `index.php` costruisce le query in modo non parametrico | Medio |
| S6 | Nessun rate limiting / blocco tentativi di login | Basso |

---

## 9. Debito tecnico e raccomandazioni

### Priorità alta

1. **Correggere l'inclusione dell'header** — allineare `require_once 'includes/header.php'`
   al percorso reale [header.php](header.php); attualmente le pagine che lo includono
   falliscono con errore fatale.
2. **Verificare la password nel login** con `password_verify()` (S1).
3. **Unificare le tabelle di prenotazione** (`prenotazioni` vs `prenotazioni_spazi`).
4. **Allineare lo schema** delle colonne tra [index.php](index.php) e le altre pagine.

### Priorità media

5. Uniformare l'accesso ai dati su **PDO**, eliminando la connessione mysqli di `index.php`.
6. Creare la cartella `includes/` (o spostare i partial) e un **layout unico** con header e
   footer condivisi, per rimuovere la duplicazione del footer in ogni pagina.
7. Aggiungere **token CSRF** ai form.
8. Esternalizzare le credenziali (variabili d'ambiente / file non versionato) e aggiungere
   un **`.gitignore`**.
9. Rimuovere i file obsoleti: [profilo.html](profilo.html), [stilif/stile1.css](stilif/stile1.css),
   [index2.php](index2.php).

### Priorità bassa

10. Aggiungere lo schema SQL (migrazioni o `schema.sql`) per riproducibilità.
11. Consolidare i due fogli di stile in un unico file con variabili CSS.
12. Introdurre un **front-controller** e un routing centralizzato per ridurre la duplicazione.

---

## 10. Evoluzione proposta

Evoluzione incrementale mantenendo il monolite PHP, senza riscritture:

1. **Fase 1 — Stabilizzazione:** fix §9.1–§9.4, layout condiviso, `.gitignore`, schema SQL.
2. **Fase 2 — Coerenza:** accesso dati unico (PDO), model condivisi, gestione errori
   centralizzata.
3. **Fase 3 — Sicurezza:** CSRF, hashing verificato end-to-end, logging, credenziali
   fuori dal codice.
4. **Fase 4 — Estensione:** pannello amministrativo, completamento pagine mancanti
   (`iscrizione_corso.php`, `iscrizione_evento.php`), API REST complete.

---

## 11. Mappa file → responsabilità

| File | Livello | Responsabilità |
|------|---------|----------------|
| [config/database.php](config/database.php) | Data | Connessione PDO condivisa |
| [header.php](header.php) | View | Header e navigazione riutilizzabili |
| [index.php](index.php) | Controller+View+Data | Home con query mysqli inline |
| [index2.php](index2.php) | Controller+View | Variante home con header condiviso |
| [corsi.php](corsi.php) | Controller+View | Elenco corsi attivi |
| [eventi.php](eventi.php) | Controller+View | Elenco eventi futuri |
| [prenotazioni.php](prenotazioni.php) | Controller+View | Prenotazione spazi |
| [contatti.php](contatti.php) | Controller+View | Form contatti + salvataggio messaggi |
| [login.php](login.php) | Controller+View | Autenticazione |
| [registrazione.php](registrazione.php) | Controller+View | Creazione account |
| [logout.php](logout.php) | Controller | Distruzione sessione |
| [profilo.php](profilo.php) | Controller+View | Area riservata utente |
| [api/get_corsi.php](api/get_corsi.php) | Data/API | Corsi in JSON |
| [api/get_eventi.php](api/get_eventi.php) | Data/API | Eventi in JSON |
| [js/*.js](js) | View | Interazioni e caricamenti dinamici |
| [stili/stile.css](stili/stile.css) | View | Stile principale |

---

© 2025 Sport Lab
