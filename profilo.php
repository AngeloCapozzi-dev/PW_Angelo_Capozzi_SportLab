<?php
session_start();
require_once 'config/database.php';
require_once 'config/queries.php';

// Verifica se l'utente è loggato
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Recupera i dati dell'utente
try {
    $stmt = $pdo->prepare("SELECT * FROM utenti WHERE ID_Utente = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $utente = $stmt->fetch();

    // Prenotazioni dell'utente (query centralizzata)
    $prenotazioni = getPrenotazioniUtente($pdo, (int) $_SESSION['user_id']);

    // Iscrizioni ai corsi (query centralizzata)
    $iscrizioni = getIscrizioniUtente($pdo, (int) $_SESSION['user_id']);

} catch(PDOException $e) {
    $error = "Errore nel recupero dei dati: " . $e->getMessage();
}

// Gestione aggiornamento profilo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $nome = $_POST['nome'] ?? '';
        $cognome = $_POST['cognome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $data_nascita = $_POST['data_nascita'] ?? '';

        if (empty($nome) || empty($cognome) || empty($email)) {
            $error = 'Nome, cognome ed email sono obbligatori';
        } else {
            try {
                // Verifica se l'email è già in uso da un altro utente
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM utenti WHERE Email = ? AND ID_Utente != ?");
                $stmt->execute([$email, $_SESSION['user_id']]);
                if ($stmt->fetchColumn() > 0) {
                    $error = 'Email già in uso da un altro utente';
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE utenti 
                        SET Nome = ?, Cognome = ?, Email = ?, Telefono = ?, Data_Nascita = ?
                        WHERE ID_Utente = ?
                    ");
                    $stmt->execute([$nome, $cognome, $email, $telefono, $data_nascita, $_SESSION['user_id']]);
                    $success = 'Profilo aggiornato con successo!';
                    
                    // Aggiorna i dati della sessione
                    $_SESSION['user_name'] = $nome . ' ' . $cognome;
                    
                    // Ricarica i dati dell'utente
                    $stmt = $pdo->prepare("SELECT * FROM utenti WHERE ID_Utente = ?");
                    $stmt->execute([$_SESSION['user_id']]);
                    $utente = $stmt->fetch();
                }
            } catch(PDOException $e) {
                $error = 'Errore durante l\'aggiornamento del profilo: ' . $e->getMessage();
            }
        }
    } elseif (isset($_POST['update_password'])) {
        $password_attuale = $_POST['password_attuale'] ?? '';
        $nuova_password = $_POST['nuova_password'] ?? '';
        $conferma_password = $_POST['conferma_password'] ?? '';

        if (empty($password_attuale) || empty($nuova_password) || empty($conferma_password)) {
            $error = 'Tutti i campi sono obbligatori';
        } elseif ($nuova_password !== $conferma_password) {
            $error = 'Le password non coincidono';
        } elseif (!password_verify($password_attuale, $utente['Password'])) {
            $error = 'Password attuale non corretta';
        } else {
            try {
                $hashed_password = password_hash($nuova_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE utenti SET Password = ? WHERE ID_Utente = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                $success = 'Password aggiornata con successo!';
            } catch(PDOException $e) {
                $error = 'Errore durante l\'aggiornamento della password: ' . $e->getMessage();
            }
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
    <title>Profilo - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link rel="stylesheet" href="stili/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="profilo-page">
        <section class="page-header">
            <h1>Il Tuo Profilo</h1>
            <p>Gestisci le tue informazioni personali e le tue attività</p>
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

        <section class="profilo-container">
            <div class="profilo-sidebar">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2><?php echo htmlspecialchars($utente['Nome'] . ' ' . $utente['Cognome']); ?></h2>
                    <p><?php echo htmlspecialchars($utente['Email']); ?></p>
                </div>
                <nav class="profilo-nav">
                    <a href="#informazioni" class="active">Informazioni Personali</a>
                    <a href="#prenotazioni">Le Mie Prenotazioni</a>
                    <a href="#corsi">I Miei Corsi</a>
                    <a href="#password">Cambia Password</a>
                </nav>
            </div>

            <div class="profilo-content">
                <section id="informazioni" class="profilo-section">
                    <h2>Informazioni Personali</h2>
                    <form method="POST" action="profilo.php" class="form">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="form-group">
                            <label for="nome">Nome *</label>
                            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($utente['Nome']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="cognome">Cognome *</label>
                            <input type="text" id="cognome" name="cognome" value="<?php echo htmlspecialchars($utente['Cognome']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($utente['Email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Telefono</label>
                            <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($utente['Telefono'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="data_nascita">Data di Nascita</label>
                            <input type="date" id="data_nascita" name="data_nascita" value="<?php echo htmlspecialchars($utente['Data_Nascita'] ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">Salva Modifiche</button>
                    </form>
                </section>

                <section id="prenotazioni" class="profilo-section">
                    <h2>Le Mie Prenotazioni</h2>
                    <?php if (empty($prenotazioni)): ?>
                        <p class="no-data">Non hai ancora effettuato prenotazioni.</p>
                    <?php else: ?>
                        <div class="prenotazioni-list">
                            <?php foreach ($prenotazioni as $prenotazione): ?>
                                <div class="prenotazione-card">
                                    <div class="prenotazione-header">
                                        <h3><?php echo htmlspecialchars($prenotazione['NomeSpazio']); ?></h3>
                                    </div>
                                    <div class="prenotazione-info">
                                        <p><i class="fas fa-calendar"></i> Data: <?php echo date('d/m/Y', strtotime($prenotazione['Data'])); ?></p>
                                        <p><i class="fas fa-clock"></i> Orario: <?php echo date('H:i', strtotime($prenotazione['Ora_Inizio'])); ?> - <?php echo date('H:i', strtotime($prenotazione['Ora_Fine'])); ?></p>
                                        <p><i class="fas fa-euro-sign"></i> Importo: <?php echo number_format((float)$prenotazione['Importo_Totale'], 2, ',', '.'); ?> €</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <section id="corsi" class="profilo-section">
                    <h2>I Miei Corsi</h2>
                    <?php if (empty($iscrizioni)): ?>
                        <p class="no-data">Non sei iscritto a nessun corso.</p>
                    <?php else: ?>
                        <div class="corsi-list">
                            <?php foreach ($iscrizioni as $iscrizione): ?>
                                <div class="corso-card">
                                    <h3><?php echo htmlspecialchars($iscrizione['NomeCorso']); ?></h3>
                                    <p class="descrizione"><?php echo htmlspecialchars($iscrizione['DescrizioneCorso']); ?></p>
                                    <div class="corso-info">
                                        <p><i class="fas fa-user"></i> Istruttore: <?php echo htmlspecialchars(trim(($iscrizione['NomeIstruttore'] ?? '') . ' ' . ($iscrizione['CognomeIstruttore'] ?? '')) ?: 'Non assegnato'); ?></p>
                                        <p><i class="fas fa-calendar"></i> Data iscrizione: <?php echo date('d/m/Y', strtotime($iscrizione['Data_Iscrizione'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <section id="password" class="profilo-section">
                    <h2>Cambia Password</h2>
                    <form method="POST" action="profilo.php" class="form">
                        <input type="hidden" name="update_password" value="1">
                        
                        <div class="form-group">
                            <label for="password_attuale">Password Attuale *</label>
                            <input type="password" id="password_attuale" name="password_attuale" required>
                        </div>

                        <div class="form-group">
                            <label for="nuova_password">Nuova Password *</label>
                            <input type="password" id="nuova_password" name="nuova_password" required>
                        </div>

                        <div class="form-group">
                            <label for="conferma_password">Conferma Nuova Password *</label>
                            <input type="password" id="conferma_password" name="conferma_password" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Cambia Password</button>
                    </form>
                </section>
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
    <script>
        // Gestione della navigazione del profilo
        document.querySelectorAll('.profilo-nav a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substring(1);
                
                // Aggiorna la classe active
                document.querySelectorAll('.profilo-nav a').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                
                // Mostra la sezione selezionata
                document.querySelectorAll('.profilo-section').forEach(section => {
                    section.style.display = 'none';
                });
                document.getElementById(targetId).style.display = 'block';
            });
        });
    </script>
</body>
</html> 