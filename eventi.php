<?php
session_start();
require_once 'config/database.php';

// Recupera tutti gli eventi attivi
try {
    $stmt = $pdo->query("SELECT * FROM eventi WHERE Data >= CURDATE() ORDER BY Data ASC");
    $eventi = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = 'Errore nel recupero degli eventi: ' . $e->getMessage();
    $eventi = [];
}

require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventi - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="eventi-page">
        <section class="page-header">
            <h1>Prossimi Eventi</h1>
            <p>Scopri tutti gli eventi in programma presso Sport Lab</p>
        </section>

        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <section class="eventi-grid">
            <?php foreach ($eventi as $evento): ?>
                <div class="evento-card">
                    <div class="evento-image">
                        <img src="<?php echo htmlspecialchars($evento['Immagine'] ?? 'images/eventi/default.jpg'); ?>" alt="<?php echo htmlspecialchars($evento['Nome']); ?>">
                    </div>
                    <div class="evento-info">
                        <h3><?php echo htmlspecialchars($evento['Nome']); ?></h3>
                        <p class="evento-descrizione"><?php echo htmlspecialchars($evento['Descrizione']); ?></p>
                        <div class="evento-dettagli">
                            <p><i class="fas fa-calendar"></i> <?php echo date('d/m/Y', strtotime($evento['Data'])); ?></p>
                            <p><i class="fas fa-clock"></i> <?php echo date('H:i', strtotime($evento['Ora_Inizio'])); ?> - <?php echo date('H:i', strtotime($evento['Ora_Fine'])); ?></p>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($evento['Luogo']); ?></p>
                            <p><i class="fas fa-euro-sign"></i> <?php echo htmlspecialchars($evento['Prezzo']); ?></p>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="iscrizione_evento.php?id=<?php echo $evento['ID_Evento']; ?>" class="btn btn-primary">Partecipa</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Accedi per partecipare</a>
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