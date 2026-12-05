<?php
    // Connesione al database (Mamp usa "root" come user di default, e "root" come password

    $servername = "localhost";
    $username = "root";
    $password = "root";
    $dbname = "sportlab";
    
    //Creazione connessione
    $conn = new mysqli($servername, $username, $password, $dbname);

    //Controllo connessione
    if ($conn->connect_error) {
        die("Connessione fallita:". $conn->connect_error);
    }
    //Query per ottenere i dati dei corsi
    $sql_corsi = "SELECT Tipo_corso, Descrizione, Data_corsi, Ora_Inizio, Ora_Fine, Numero_Max_Partecipanti FROM sportlab.corsi";
    $result_corsi = $conn->query($sql_corsi);

    //Query per ottenere i dati degli eventi
    $sql_eventi = "SELECT Tipo_evento, Descrizione, Data_eventi, Ora_Inizio, Ora_Fine, Numero_Max_Partecipanti FROM sportlab.eventi";
    $result_eventi = $conn->query($sql_eventi);

?>                                                                                            


<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="logo">
                <h1>Sport Lab</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="corsi.php">Corsi</a></li>
                <li><a href="eventi.php">Eventi</a></li>
                <li><a href="prenotazioni.php">Prenotazioni</a></li>
                <li><a href="contatti.php">Contatti</a></li>
            </ul>
            <div class="auth-buttons">
                    <a href="login.php" class="btn btn-login">Abbonamenti</a>
                    <a href="registrazione.php" class="btn btn-register">Servizi</a>
            </div>
        </nav>
    </header>

    <main>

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
                    <img class="img_attrezzatura" src="immagini/Weight.png">
                    <h3>Attrezzature Moderne</h3>
                    <p>Strutture all'avanguardia per il tuo allenamento</p>
                </div>

                <div class="feature-card">
                    <i class="Info_utenti"></i>
                    <img class="img_utenti" src="immagini/user-profile-icon.png">
                    <h3>Istruttori Qualificati</h3>
                    <p>Staff professionale al tuo servizio</p>
                </div>

                <div class="feature-card">
                    <i class="Info_calendario"></i>
                    <img class="img_calendario" src="immagini/calendar-icon.png">
                    <h3>Orari Flessibili</h3>
                    <p>Aperti tutti i giorni per le tue esigenze</p>
                </div>

            </div>

        </div>

        <div class="corsi-in-evidenza">
            <h2>Corsi in evidenza</h2>
            <div class="corsi-grid">

                <?php if ($result_corsi && $result_corsi->num_rows > 0): ?>
                    
                    <?php while ($row = $result_corsi->fetch_assoc()): ?>
                        <div class="item-card">
                            <h3><?php echo htmlspecialchars($row['Tipo_corso']); ?></h3>
                            <p class="descrizione_corsi"><?php echo htmlspecialchars($row['Descrizione']); ?></p>
                            <p class="data_corsi">Data corso: <?php echo htmlspecialchars($row['Data_corsi']); ?></p>
                            <p class="inizio_corso">Ora inizio: <?php echo htmlspecialchars($row['Ora_Inizio']); ?></p>
                            <p class="fine_corso">Ora fine: <?php echo htmlspecialchars($row['Ora_Fine']); ?></p>
                            <p class="N_partecipanti_corsi">Posti a disposizione: <?php echo htmlspecialchars($row['Numero_Max_Partecipanti']); ?></p>


                        </div>
                    <?php endwhile; ?>
                    
                <?php else: ?>
                    <p>
                        Nessun corso disponibile.
                    </p>
                <?php endif; ?>

            </div>
        </div>

        <div class="eventi-prossimi">
            <h2>Eventi in evidenza</h2>
            <div class="eventi-grid">

                <?php if ($result_eventi && $result_eventi->num_rows > 0): ?>
                        
                        <?php while ($row = $result_eventi->fetch_assoc()): ?>
                            <div class="item-card">
                                <h3><?php echo htmlspecialchars($row['Tipo_evento']); ?></h3>
                                <p class="descrizione_eventi"><?php echo htmlspecialchars($row['Descrizione']); ?></p>
                                <p class="data_eventi">Data evento: <?php echo htmlspecialchars($row['Data_eventi']); ?></p>
                                <p class="inizio_evento">Ora inizio: <?php echo htmlspecialchars($row['Ora_Inizio']); ?></p>
                                <p class="fine_evento">Ora fine: <?php echo htmlspecialchars($row['Ora_Fine']); ?></p>
                                <p class="N_partecipanti_eventi">Posti a disposizione: <?php echo htmlspecialchars($row['Numero_Max_Partecipanti']); ?> </p>


                            </div>
                        <?php endwhile; ?>
                        
                <?php else: ?>
                    <p>
                        Nessun evento disponibile.
                    </p>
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

</body>
</html> 