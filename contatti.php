<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $oggetto = $_POST['oggetto'] ?? '';
    $messaggio = $_POST['messaggio'] ?? '';

    if (empty($nome) || empty($email) || empty($oggetto) || empty($messaggio)) {
        $error = 'Tutti i campi sono obbligatori';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messaggi (Nome, Email, Oggetto, Messaggio, Data_Invio) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$nome, $email, $oggetto, $messaggio]);
            $success = 'Messaggio inviato con successo! Ti risponderemo al più presto.';
        } catch(PDOException $e) {
            $error = 'Errore durante l\'invio del messaggio: ' . $e->getMessage();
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
    <title>Contatti - Sport Lab</title>
    <link rel="stylesheet" href="stili/stile.css">
    <link rel="stylesheet" href="stili/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="contatti-page">
        <section class="page-header">
            <h1>Contattaci</h1>
            <p>Siamo qui per aiutarti. Contattaci per qualsiasi informazione</p>
        </section>

        <div class="contatti-container">
            <div class="contatti-info">
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Indirizzo</h3>
                    <p>Via dello Sport, 123</p>
                    <p>00100 Roma (RM)</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Telefono</h3>
                    <p>+39 123 456 7890</p>
                    <p>Lun-Ven: 9:00-18:00</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>info@sportlab.it</p>
                    <p>supporto@sportlab.it</p>
                </div>
            </div>

            <div class="contatti-form">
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

                <form method="POST" action="contatti.php">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="oggetto">Oggetto</label>
                        <input type="text" id="oggetto" name="oggetto" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="messaggio">Messaggio</label>
                        <textarea id="messaggio" name="messaggio" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Invia Messaggio</button>
                </form>
            </div>
        </div>

        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2969.7141675696!2d12.4922309!3d41.8902102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDUzJzI2LjciTiAxMsKwMjknMzIuMCJF!5e0!3m2!1sit!2sit!4v1234567890"
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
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