<?php
/**
 * config/queries.php
 * Funzioni di accesso ai dati (query SQL) condivise tra le pagine.
 * Richiede una connessione PDO attiva ($pdo) definita in config/database.php.
 */

/**
 * Restituisce tutti i corsi ordina per data e ora di inizio.
 */
function getCorsi(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM corsi ORDER BY Data_corsi ASC, Ora_Inizio ASC");
    return $stmt->fetchAll();
}

/**
 * Restituisce tutti gli eventi ordinati per data e ora di inizio.
 */
function getEventi(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM eventi ORDER BY Data_eventi ASC, Ora_Inizio ASC");
    return $stmt->fetchAll();
}

/**
 * Restituisce tutti gli spazi prenotabili ordinati per nome.
 */
function getSpazi(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM spazi ORDER BY Nome ASC");
    return $stmt->fetchAll();
}

/**
 * Restituisce le prenotazioni di uno specifico utente.
 */
function getPrenotazioniUtente(PDO $pdo, int $idUtente): array
{
    $stmt = $pdo->prepare("
        SELECT p.*, s.Nome AS NomeSpazio, s.Descrizione AS DescrizioneSpazio
        FROM prenotazioni_spazi p
        JOIN spazi s ON p.ID_Spazio = s.ID_Spazio
        WHERE p.ID_Utente = ?
        ORDER BY p.Data DESC, p.Ora_Inizio DESC
    ");
    $stmt->execute([$idUtente]);
    return $stmt->fetchAll();
}

/**
 * Restituisce le iscrizioni ai corsi di uno specifico utente.
 */
function getIscrizioniUtente(PDO $pdo, int $idUtente): array
{
    $stmt = $pdo->prepare("
        SELECT ic.*, c.Tipo_corso AS NomeCorso, c.Descrizione AS DescrizioneCorso,
               i.Nome AS NomeIstruttore, i.Cognome AS CognomeIstruttore
        FROM iscrizioni_corsi ic
        JOIN corsi c ON ic.ID_Corso = c.ID_Corso
        LEFT JOIN istruttori i ON c.ID_Istruttore = i.ID_Istruttore
        WHERE ic.ID_Utente = ?
        ORDER BY c.Data_corsi DESC
    ");
    $stmt->execute([$idUtente]);
    return $stmt->fetchAll();
}
