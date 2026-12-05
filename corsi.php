<?php
session_start();
require_once 'config/database.php';

// Recupera tutti i corsi attivi
try {
    $stmt = $pdo->query("SELECT * FROM corsi WHERE Attivo = 1 ORDER BY Nome");
    $corsi = $stmt->fetchAll();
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
            <?php foreach ($corsi as $corso): ?>
                <div class="corso-card">
                    <div class="corso-image">
                        <img src="<?php echo htmlspecialchars($corso['Immagine'] ?? 'images/corsi/default.jpg'); ?>" alt="<?php echo htmlspecialchars($corso['Nome']); ?>">
                    </div>
                    <div class="corso-info">
                        <h3><?php echo htmlspecialchars($corso['Nome']); ?></h3>
                        <p class="corso-descrizione"><?php echo htmlspecialchars($corso['Descrizione']); ?></p>
                        <div class="corso-dettagli">
                            <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($corso['Durata']); ?> minuti</p>
                            <p><i class="fas fa-euro-sign"></i> <?php echo htmlspecialchars($corso['Prezzo']); ?> al mese</p>
                            <p><i class="fas fa-user-friends"></i> <?php echo htmlspecialchars($corso['Posti_Disponibili']); ?> posti disponibili</p>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="iscrizione_corso.php?id=<?php echo $corso['ID_Corso']; ?>" class="btn btn-primary">Iscriviti</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Accedi per iscriverti</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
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