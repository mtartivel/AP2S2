<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header('Location: ../front-end/form-connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Animations</title>
    <link rel="stylesheet" href="../css/style_gestAnimation.css">
</head>
<body>
    <header class="header">
        <div class="header-left">Pôle Animation</div>
        <nav class="header-nav">
            <a href="#">Créer</a>
            <a href="#">Planning</a>
            <a href="#">Salles</a>
        </nav>
        <div class="header-right">
            <a href="../back-end/deconnexion.php" class="btn-deconnexion">Déconnecter</a>
        </div>
    </header>

    <main class="main-content">
        <h1>Tableau de bord - Animations</h1>
    </main>

    <footer class="footer">
        © 2026 - Lycée | Gestion Activités
    </footer>
</body>
</html>