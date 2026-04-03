<?php
session_start();

// Vérification de sécurité : seul le statut 4 (Administrateur) peut accéder
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) {
    header('Location: ../front-end/form-connexion.php');
    exit();
}

// Connexion à la base pour charger les statuts (nécessaire pour ton foreach)
require_once '../back-end/base.php';

try {
    $query = $pdo->query("SELECT * FROM statut");
    $statut = $query->fetchAll();
} catch (PDOException $e) {
    $statut = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Role - Administrateur</title>
    <link rel="stylesheet" href="../css/style_admin.css">
	
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

    <header class="header">
        <div class="header-left">Administrateur</div>

        <div class="header-right">
            <a href="../back-end/deconnexion.php" class="btn-deconnexion">Déconnecter</a>
        </div>
    </header>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="m-0">Administrateur</h1>

            <div id="bouton" class="d-flex gap-2">
                <button class="btn btn-outline-primary" type="button">Importer</button>
                <button type="button" class="btn btn-outline-primary" disabled data-bs-toggle="button">Nettoyage</button>
                <button class="btn btn-outline-primary" type="button">Ajouter un compte</button>
            </div>
        </div>

        <div id="bouton" class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Statuts
            </button>
            <ul class="dropdown-menu">
                <?php foreach ($statut as $cat): ?>
                    <li>
                        <a class="dropdown-item" href="../front-end/page.php?id=<?= $cat['ID'] ?>">
                            <?= htmlspecialchars($cat['libelle']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>