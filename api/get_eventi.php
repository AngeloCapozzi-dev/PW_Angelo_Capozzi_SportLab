<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT e.*, i.Nome AS NomeIstruttore, i.Cognome AS CognomeIstruttore, s.Nome AS NomeSpazio
        FROM eventi e
        LEFT JOIN istruttori i ON e.ID_Istruttore = i.ID_Istruttore
        LEFT JOIN spazi s ON e.ID_Spazio = s.ID_Spazio
        ORDER BY e.Data_eventi ASC, e.Ora_Inizio ASC
        LIMIT 4
    ");

    $eventi = $stmt->fetchAll();

    // Formatta i dati per la visualizzazione
    $eventiFormattati = array_map(function($evento) {
        return [
            'id' => $evento['ID_Evento'],
            'nome' => $evento['Tipo_evento'],
            'descrizione' => $evento['Descrizione'],
            'data' => date('d/m/Y', strtotime($evento['Data_eventi'])),
            'ora_inizio' => date('H:i', strtotime($evento['Ora_Inizio'])),
            'ora_fine' => date('H:i', strtotime($evento['Ora_Fine'])),
            'istruttore' => $evento['NomeIstruttore'] ? $evento['NomeIstruttore'] . ' ' . $evento['CognomeIstruttore'] : 'Non assegnato',
            'spazio' => $evento['NomeSpazio'] ?? 'Non assegnato',
            'costo' => $evento['Costo_Partecipazione'] ? number_format((float)$evento['Costo_Partecipazione'], 2, ',', '.') . ' €' : 'Gratuito'
        ];
    }, $eventi);

    echo json_encode(['success' => true, 'data' => $eventiFormattati]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
