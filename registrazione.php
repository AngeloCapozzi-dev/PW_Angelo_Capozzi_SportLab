<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cognome = $_POST['cognome'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $conferma_password = $_POST['conferma_password'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $data_nascita = $_POST['data_nascita'] ?? '';

    if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($conferma_password)) {
        $error = 'Tutti i campi sono obbligatori';
    } elseif ($password !== $conferma_password) {
        $error = 'Le password non coincidono';
    } else {
        try {
            // Verifica se l'email esiste già
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM utenti WHERE Email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Email già registrata';
            } else {
                // Inserisci il nuovo utente
                $stmt = $pdo->prepare("INSERT INTO utenti (Nome, Cognome, Email, Password, Telefono, Data_Nascita, Data_Iscrizione, Attivo) VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 1)");
                $stmt->execute([$nome, $cognome, $email, password_hash($password, PASSWORD_DEFAULT), $telefono, $data_nascita]);
                $success = 'Registrazione completata con successo! Ora puoi effettuare il login.';
            }
        } catch(PDOException $e) {
            $error = 'Errore durante la registrazione: ' . $e->getMessage();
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
    <title>Registrazione - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link rel="stylesheet" href="stili/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="auth-page">
        <div class="auth-container">
            <h2>Registrazione</h2>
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
            
            <form method="POST" action="registrazione.php" class="auth-form">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="cognome">Cognome</label>
                    <input type="text" id="cognome" name="cognome" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="conferma_password">Conferma Password</label>
                    <input type="password" id="conferma_password" name="conferma_password" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Telefono</label>
                    <input type="tel" id="telefono" name="telefono">
                </div>
                
                <div class="form-group">
                    <label for="data_nascita">Data di Nascita</label>
                    <input type="date" id="data_nascita" name="data_nascita">
                </div>
                
                <button type="submit" class="btn btn-primary">Registrati</button>
            </form>
            
            <p class="auth-links">
                Hai già un account? <a href="login.php">Accedi</a>
            </p>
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
</body>
</html> 