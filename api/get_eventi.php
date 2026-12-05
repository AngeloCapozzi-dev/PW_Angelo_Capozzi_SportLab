<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT e.*, i.Nome as NomeIstruttore, i.Cognome as CognomeIstruttore, s.Nome as NomeSpazio
        FROM eventi e 
        LEFT JOIN istruttori i ON e.ID_Istruttore = i.ID_Istruttore 
        JOIN spazi s ON e.ID_Spazio = s.ID_Spazio 
        WHERE e.Data >= CURDATE()
        ORDER BY e.Data ASC, e.Ora_Inizio ASC 
        LIMIT 4
    ");
    
    $eventi = $stmt->fetchAll();
    
    // Formatta i dati per la visualizzazione
    $eventiFormattati = array_map(function($evento) {
        return [
            'id' => $evento['ID_Evento'],
            'nome' => $evento['Nome'],
            'descrizione' => $evento['Descrizione'],
            'data' => date('d/m/Y', strtotime($evento['Data'])),
            'ora_inizio' => date('H:i', strtotime($evento['Ora_Inizio'])),
            'ora_fine' => date('H:i', strtotime($evento['Ora_Fine'])),
            'istruttore' => $evento['NomeIstruttore'] ? $evento['NomeIstruttore'] . ' ' . $evento['CognomeIstruttore'] : 'Non assegnato',
            'spazio' => $evento['NomeSpazio'],
            'costo' => $evento['Costo_Partecipazione'] ? number_format($evento['Costo_Partecipazione'], 2, ',', '.') . ' €' : 'Gratuito'
        ];
    }, $eventi);
    
    echo json_encode(['success' => true, 'data' => $eventiFormattati]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?> 