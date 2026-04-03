<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] !== 'intervenant') {
    header('Location: ../front-end/form-connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Animateur</title>
    <link rel="stylesheet" href="../css/style_intervenant.css">
</head>
<body>
    <header class="header">
        <div class="header-left">Intervenant</div>
        <nav class="header-nav">
            <a href="#">Mes Cours</a>
            <a href="#">Appels</a>
        </nav>
        <div class="header-right">
            <a href="../back-end/deconnexion.php" class="btn-deconnexion">Déconnecter</a>
        </div>
    </header>

    <main class="main-content">
        <h1>Bonjour, <?php echo $_SESSION['nom']; ?></h1>
    </main>

    <footer class="footer">
        © 2026 - Lycée | Intervenants Extérieurs
    </footer>
</body>
</html>