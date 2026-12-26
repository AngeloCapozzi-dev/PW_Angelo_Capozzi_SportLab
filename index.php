<?php
    // Connessione al database e query centralizzate (cartella config/)
    require_once 'config/database.php';
    require_once 'config/queries.php';

    try {
        $corsi = getCorsi($pdo);
        $eventi = getEventi($pdo);
    } catch (PDOException $e) {
        $errore = 'Errore nel recupero dei dati: ' . $e->getMessage();
        $corsi = [];
        $eventi = [];
    }

    // Header condiviso (includes/header.php)
    require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link rel="stylesheet" href="stili/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <main>

        <?php if (isset($errore)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($errore); ?>
            </div>
        <?php endif; ?>

        <div class="container">
            
            <div class="hero">
                <div class="hero-content">
                    <h1>Benvenuto in Sport Lab</h1>
                    <p>Il tuo centro sportivo di fiducia</p>
                </div>
            </div>
            
            <div class="features">

                <div class="feature-card">
                    <i class="Info_attrezzatura"></i>
                    <img class="img_attrezzatura" src="immagini/Weight.png" alt="Attrezzature moderne">
                    <h3>Attrezzature Moderne</h3>
                    <p>Strutture all'avanguardia per il tuo allenamento</p>
                </div>

                <div class="feature-card">
                    <i class="Info_utenti"></i>
                    <img class="img_utenti" src="immagini/user-profile-icon.png" alt="Istruttori qualificati">
                    <h3>Istruttori Qualificati</h3>
                    <p>Staff professionale al tuo servizio</p>
                </div>

                <div class="feature-card">
                    <i class="Info_calendario"></i>
                    <img class="img_calendario" src="immagini/calendar-icon.png" alt="Orari flessibili">
                    <h3>Orari Flessibili</h3>
                    <p>Aperti tutti i giorni per le tue esigenze</p>
                </div>

            </div>

        </div>

        <div class="corsi-in-evidenza">
            <h2>Corsi in evidenza</h2>
            <div class="corsi-grid">

                <?php if (!empty($corsi)): ?>

                    <?php foreach ($corsi as $corso): ?>
                        <div class="item-card">
                            <h3><?php echo htmlspecialchars($corso['Tipo_corso']); ?></h3>
                            <p class="descrizione_corsi"><?php echo htmlspecialchars($corso['Descrizione']); ?></p>
                            <p class="data_corsi">Data corso: <?php echo htmlspecialchars($corso['Data_corsi']); ?></p>
                            <p class="inizio_corso">Ora inizio: <?php echo htmlspecialchars($corso['Ora_Inizio']); ?></p>
                            <p class="fine_corso">Ora fine: <?php echo htmlspecialchars($corso['Ora_Fine']); ?></p>
                            <p class="N_partecipanti_corsi">Posti a disposizione: <?php echo htmlspecialchars($corso['Numero_Max_Partecipanti']); ?></p>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p>Nessun corso disponibile.</p>
                <?php endif; ?>

            </div>
        </div>

        <div class="eventi-prossimi">
            <h2>Eventi in evidenza</h2>
            <div class="eventi-grid">

                <?php if (!empty($eventi)): ?>

                    <?php foreach ($eventi as $evento): ?>
                        <div class="item-card">
                            <h3><?php echo htmlspecialchars($evento['Tipo_evento']); ?></h3>
                            <p class="descrizione_eventi"><?php echo htmlspecialchars($evento['Descrizione']); ?></p>
                            <p class="data_eventi">Data evento: <?php echo htmlspecialchars($evento['Data_eventi']); ?></p>
                            <p class="inizio_evento">Ora inizio: <?php echo htmlspecialchars($evento['Ora_Inizio']); ?></p>
                            <p class="fine_evento">Ora fine: <?php echo htmlspecialchars($evento['Ora_Fine']); ?></p>
                            <p class="N_partecipanti_eventi">Posti a disposizione: <?php echo htmlspecialchars($evento['Numero_Max_Partecipanti']); ?></p>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p>Nessun evento disponibile.</p>
                <?php endif; ?>

            </div>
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
            <p>&copy; 2025 Sport Lab. Tutti i diritti riservati.</p>
        </div>
    </footer>

    <script src="js/menu.js"></script>
</body>
</html>
