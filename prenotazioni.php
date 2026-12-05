<?php
session_start();
require_once 'config/database.php';

// Verifica se l'utente è loggato
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Recupera tutti gli spazi disponibili
try {
    $stmt = $pdo->query("SELECT * FROM spazi WHERE Attivo = 1 ORDER BY Nome");
    $spazi = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = 'Errore nel recupero degli spazi: ' . $e->getMessage();
    $spazi = [];
}

// Gestione della prenotazione
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $spazio_id = $_POST['spazio'] ?? '';
    $data = $_POST['data'] ?? '';
    $ora_inizio = $_POST['ora_inizio'] ?? '';
    $ora_fine = $_POST['ora_fine'] ?? '';

    if (empty($spazio_id) || empty($data) || empty($ora_inizio) || empty($ora_fine)) {
        $error = 'Tutti i campi sono obbligatori';
    } else {
        try {
            // Verifica se lo spazio è disponibile
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM prenotazioni_spazi 
                WHERE ID_Spazio = ? 
                AND Data = ? 
                AND ((Ora_Inizio <= ? AND Ora_Fine > ?) 
                OR (Ora_Inizio < ? AND Ora_Fine >= ?) 
                OR (Ora_Inizio >= ? AND Ora_Fine <= ?))
                AND Stato IN ('Confermata', 'In Attesa')
            ");
            $stmt->execute([
                $spazio_id, $data, 
                $ora_inizio, $ora_inizio,
                $ora_fine, $ora_fine,
                $ora_inizio, $ora_fine
            ]);

            if ($stmt->fetchColumn() > 0) {
                $error = 'Lo spazio non è disponibile per l\'orario selezionato';
            } else {
                // Recupera il prezzo orario dello spazio
                $stmt = $pdo->prepare("SELECT Prezzo_Ora FROM spazi WHERE ID_Spazio = ?");
                $stmt->execute([$spazio_id]);
                $spazio = $stmt->fetch();
                
                // Calcola la durata in ore
                $inizio = new DateTime($ora_inizio);
                $fine = new DateTime($ora_fine);
                $durata = $inizio->diff($fine);
                $ore = $durata->h + ($durata->i / 60);
                
                // Calcola l'importo totale
                $importo_totale = $ore * $spazio['Prezzo_Ora'];

                // Inserisci la prenotazione
                $stmt = $pdo->prepare("
                    INSERT INTO prenotazioni_spazi (
                        ID_Utente, ID_Spazio, Data, Ora_Inizio, Ora_Fine, 
                        Data_Prenotazione, Stato, Importo_Totale
                    ) VALUES (?, ?, ?, ?, ?, NOW(), 'In Attesa', ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'], 
                    $spazio_id, 
                    $data, 
                    $ora_inizio, 
                    $ora_fine,
                    $importo_totale
                ]);
                
                $success = 'Prenotazione effettuata con successo!';
            }
        } catch(PDOException $e) {
            $error = 'Errore durante la prenotazione: ' . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenotazioni - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="prenotazioni-page">
        <section class="page-header">
            <h1>Prenota uno Spazio</h1>
            <p>Seleziona lo spazio e l'orario desiderato</p>
        </section>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="prenotazioni-container">
            <section class="spazi-disponibili">
                <h2>Spazi Disponibili</h2>
                <div class="spazi-grid">
                    <?php foreach ($spazi as $spazio): ?>
                        <div class="spazio-card">
                            <div class="spazio-image">
                                <img src="<?php echo htmlspecialchars($spazio['Immagine'] ?? 'images/spazi/default.jpg'); ?>" alt="<?php echo htmlspecialchars($spazio['Nome']); ?>">
                            </div>
                            <div class="spazio-info">
                                <h3><?php echo htmlspecialchars($spazio['Nome']); ?></h3>
                                <p class="spazio-descrizione"><?php echo htmlspecialchars($spazio['Descrizione']); ?></p>
                                <div class="spazio-dettagli">
                                    <p><i class="fas fa-users"></i> Capacità: <?php echo htmlspecialchars($spazio['Capacita']); ?> persone</p>
                                    <p><i class="fas fa-euro-sign"></i> <?php echo htmlspecialchars($spazio['Prezzo_Ora']); ?> all'ora</p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="prenotazione-form">
                <h2>Effettua una Prenotazione</h2>
                <form method="POST" action="prenotazioni.php" id="prenotazioneForm">
                    <div class="form-group">
                        <label for="spazio">Spazio</label>
                        <select id="spazio" name="spazio" required>
                            <option value="">Seleziona uno spazio</option>
                            <?php foreach ($spazi as $spazio): ?>
                                <option value="<?php echo $spazio['ID_Spazio']; ?>">
                                    <?php echo htmlspecialchars($spazio['Nome']); ?> - 
                                    <?php echo htmlspecialchars($spazio['Prezzo_Ora']); ?>€/ora
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="ora_inizio">Ora Inizio</label>
                        <input type="time" id="ora_inizio" name="ora_inizio" required min="07:00" max="22:00">
                    </div>

                    <div class="form-group">
                        <label for="ora_fine">Ora Fine</label>
                        <input type="time" id="ora_fine" name="ora_fine" required min="07:00" max="22:00">
                    </div>

                    <button type="submit" class="btn btn-primary">Prenota</button>
                </form>
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Sport Lab</h3>
                <p>Il tuo centro sportivo di fiducia</p>
            </div>
            <div class="footer-section">
                <h3>Contatti</h3>
                <p>Email: info@sportlab.it</p>
                <p>Tel: +39 123 456 7890</p>
            </div>
            <div class="footer-section">
                <h3>Orari</h3>
                <p>Lun-Ven: 7:00 - 22:00</p>
                <p>Sab-Dom: 8:00 - 20:00</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Sport Lab. Tutti i diritti riservati.</p>
        </div>
    </footer>

    <script src="js/menu.js"></script>
    <script>
        document.getElementById('prenotazioneForm').addEventListener('submit', function(e) {
            const oraInizio = document.getElementById('ora_inizio').value;
            const oraFine = document.getElementById('ora_fine').value;
            
            if (oraInizio >= oraFine) {
                e.preventDefault();
                alert('L\'ora di fine deve essere successiva all\'ora di inizio');
            }
        });
    </script>
</body>
</html> 