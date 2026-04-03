<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Lycée</title>
    <link rel="stylesheet" href="../Asset/css/style.css">
</head>
<body>
    <header class="header">
        <div class="header-left">Site name</div>
        <nav class="header-right"><a href="../index.php" class="btn-connexion">Accueil</a></nav>
    </header>

    <main class="main-content">
        <div class="login-card" style="max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="text-align: center;">Connexion</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <p style="color: red; text-align: center;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
            <?php endif; ?>

            <form action="../back-end/connexion.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                <input type="email" name="email" placeholder="Email" required style="padding: 10px;">
                <input type="password" name="password" placeholder="Mot de passe" required style="padding: 10px;">
                <button type="submit" class="btn-connexion" style="border: none; cursor: pointer;">Se connecter</button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>© 2026 - Lycée | Tous droits réservés</p>
    </footer>
</body>
</html>