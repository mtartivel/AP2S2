<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header('Location: ../front-end/form-connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Espace - Élève</title>
    <link rel="stylesheet" href="../css/style_eleve.css">
</head>
<body>
    <header class="header">
        <div class="header-left">Espace Élève</div>
        <nav class="header-nav">
            <a href="#">Mes Inscriptions</a>
            <a href="#">Animations</a>
        </nav>
        <div class="header-right">
            <span><?php echo $_SESSION['prenom'] . " " . $_SESSION['nom']; ?></span>
            <a href="../back-end/deconnexion.php" class="btn-deconnexion">Déconnecter</a>
        </div>
    </header>

    <main class="main-content">
        <h1>Bonjour, <?php echo $_SESSION['prenom']; ?> !</h1>
        <p>Prêt pour tes activités du jour ?</p>
    </main>

    <footer class="footer">
        © 2026 - Lycée | Vie Lycéenne
    </footer>
</body>
</html>