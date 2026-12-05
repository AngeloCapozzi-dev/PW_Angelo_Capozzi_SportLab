<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT c.*, i.Nome as NomeIstruttore, i.Cognome as CognomeIstruttore 
        FROM corsi c 
        JOIN istruttori i ON c.ID_Istruttore = i.ID_Istruttore 
        WHERE c.Attivo = 1 
        ORDER BY c.Data_Inizio ASC 
        LIMIT 6
    ");
    
    $corsi = $stmt->fetchAll();
    
    // Formatta i dati per la visualizzazione
    $corsiFormattati = array_map(function($corso) {
        return [
            'id' => $corso['ID_Corso'],
            'nome' => $corso['Nome'],
            'descrizione' => $corso['Descrizione'],
            'istruttore' => $corso['NomeIstruttore'] . ' ' . $corso['CognomeIstruttore'],
            'data_inizio' => date('d/m/Y', strtotime($corso['Data_Inizio'])),
            'costo' => number_format($corso['Costo'], 2, ',', '.') . ' €'
        ];
    }, $corsi);
    
    echo json_encode(['success' => true, 'data' => $corsiFormattati]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?> 