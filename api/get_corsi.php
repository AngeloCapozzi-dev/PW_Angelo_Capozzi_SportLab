<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT c.*, i.Nome AS NomeIstruttore, i.Cognome AS CognomeIstruttore
        FROM corsi c
        LEFT JOIN istruttori i ON c.ID_Istruttore = i.ID_Istruttore
        ORDER BY c.Data_corsi ASC, c.Ora_Inizio ASC
        LIMIT 6
    ");

    $corsi = $stmt->fetchAll();

    // Formatta i dati per la visualizzazione
    $corsiFormattati = array_map(function($corso) {
        return [
            'id' => $corso['ID_Corso'],
            'nome' => $corso['Tipo_corso'],
            'descrizione' => $corso['Descrizione'],
            'istruttore' => $corso['NomeIstruttore'] ? $corso['NomeIstruttore'] . ' ' . $corso['CognomeIstruttore'] : 'Non assegnato',
            'data_inizio' => $corso['Data_corsi'] ? date('d/m/Y', strtotime($corso['Data_corsi'])) : 'Da definire'
        ];
    }, $corsi);

    echo json_encode(['success' => true, 'data' => $corsiFormattati]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
