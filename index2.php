<?php
require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Lab - Il tuo centro sportivo</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>Benvenuto in Sport Lab</h2>
                <p>Il tuo centro sportivo di fiducia</p>
                <a href="corsi.php" class="btn btn-primary">Scopri i nostri corsi</a>
            </div>
        </section>

        <section class="features">
            <div class="feature-card">
                <i class="fas fa-dumbbell"></i>
                <h3>Attrezzature Moderne</h3>
                <p>Strutture all'avanguardia per il tuo allenamento</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h3>Istruttori Qualificati</h3>
                <p>Staff professionale al tuo servizio</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Orari Flessibili</h3>
                <p>Aperti tutti i giorni per le tue esigenze</p>
            </div>
        </section>

        <section class="corsi-in-evidenza">
            <h2>Corsi in Evidenza</h2>
            <div class="corsi-grid">
                <!-- I corsi verranno caricati dinamicamente -->
            </div>
        </section>

        <section class="eventi-prossimi">
            <h2>Prossimi Eventi</h2>
            <div class="eventi-grid">
                <!-- Gli eventi verranno caricati dinamicamente -->
            </div>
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