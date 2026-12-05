<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <nav class="navbar">
        <div class="logo">
            <h1>Sport Lab</h1>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
            <li><a href="corsi.php" <?php echo basename($_SERVER['PHP_SELF']) == 'corsi.php' ? 'class="active"' : ''; ?>>Corsi</a></li>
            <li><a href="eventi.php" <?php echo basename($_SERVER['PHP_SELF']) == 'eventi.php' ? 'class="active"' : ''; ?>>Eventi</a></li>
            <li><a href="prenotazioni.php" <?php echo basename($_SERVER['PHP_SELF']) == 'prenotazioni.php' ? 'class="active"' : ''; ?>>Prenotazioni</a></li>
            <li><a href="contatti.php" <?php echo basename($_SERVER['PHP_SELF']) == 'contatti.php' ? 'class="active"' : ''; ?>>Contatti</a></li>
        </ul>
        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-menu">
                    <a href="profilo.php" class="btn btn-login">
                        <i class="fas fa-user"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Profilo'); ?>
                    </a>
                    <a href="logout.php" class="btn btn-register">Esci</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Accedi</a>
                <a href="registrazione.php" class="btn btn-register">Registrati</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<style>
.user-menu {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.user-menu .btn-login {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-menu .btn-login i {
    font-size: 1.1rem;
}

@media (max-width: 768px) {
    .user-menu {
        flex-direction: column;
        width: 100%;
    }
    
    .user-menu .btn {
        width: 100%;
        text-align: center;
    }
}
</style> 