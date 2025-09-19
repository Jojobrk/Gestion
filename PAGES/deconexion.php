<?php
// Inclusion de l'en-tête et du menu
include '../LEAD/header.php';
include '../LEAD/menu.php';

// Démarrer la session
session_start();

// Déconnexion : suppression de la session utilisateur
if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
    $message = "Vous avez été déconnecté avec succès.";
} else {
    $message = "Vous n'étiez pas connecté.";
}
?>

<main class="container" style="max-width:400px;margin:40px auto;padding:24px;background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
    <h1>Déconnexion</h1>
    <p style="color:green;font-weight:bold;">
        <?= $message ?>
    </p>
    <a href="connexion.php" class="btn"><i class="bi bi-box-arrow-in-right"></i> Veuillez vous connecter pour acceder aux informations</a>
</main>

<?php
include '../LEAD/footer.php';
?>