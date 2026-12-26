<?php
session_start();
require_once 'config/database.php';
require_once 'config/queries.php';

// Recupera tutti i corsi
try {
    $corsi = getCorsi($pdo);
} catch(PDOException $e) {
    $error = 'Errore nel recupero dei corsi: ' . $e->getMessage();
    $corsi = [];
}

require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corsi - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link rel="stylesheet" href="stili/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="corsi-page">
        <section class="page-header">
            <h1>I Nostri Corsi</h1>
            <p>Scopri tutti i corsi disponibili presso Sport Lab</p>
        </section>

        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <section class="corsi-grid">
            <?php if (empty($corsi)): ?>
                <p class="no-data">Nessun corso disponibile.</p>
            <?php else: ?>
                <?php foreach ($corsi as $corso): ?>
                    <div class="corso-card">
                        <h3><?php echo htmlspecialchars($corso['Tipo_corso']); ?></h3>
                        <p class="corso-descrizione"><?php echo htmlspecialchars($corso['Descrizione']); ?></p>
                        <div class="corso-dettagli">
                            <p><i class="fas fa-calendar"></i> Data: <?php echo $corso['Data_corsi'] ? date('d/m/Y', strtotime($corso['Data_corsi'])) : 'Da definire'; ?></p>
                            <p><i class="fas fa-clock"></i> Orario: <?php echo $corso['Ora_Inizio'] ? date('H:i', strtotime($corso['Ora_Inizio'])) : '--:--'; ?> - <?php echo $corso['Ora_Fine'] ? date('H:i', strtotime($corso['Ora_Fine'])) : '--:--'; ?></p>
                            <p><i class="fas fa-user-friends"></i> Posti disponibili: <?php echo htmlspecialchars($corso['Numero_Max_Partecipanti']); ?></p>
                            <p><i class="fas fa-euro-sign"></i> Prezzo singolo: <span class="prezzo"><?php echo number_format((float)$corso['Costo'], 2, ',', '.'); ?> €</span></p>
                            <p class="abbonamento"><i class="fas fa-check-circle"></i> Gratuito con abbonamento</p>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="iscrizione_corso.php?id=<?php echo $corso['ID_Corso']; ?>" class="btn btn-primary">Iscriviti</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Accedi per iscriverti</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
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
</body>
</html>
