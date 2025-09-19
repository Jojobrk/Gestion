<?php
// Inclusion de l'en-tête et du menu
include '../LEAD/header.php';
include '../LEAD/menu.php';

// Démarrer la session
session_start();


// Message d'état
$message = "";

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user'])) {
    $message = "Vous êtes déjà connecté en tant que " . htmlspecialchars($_SESSION['user']) . ".";
} else {
    // Traitement du formulaire de connexion
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Exemple simple : login = admin, mot de passe = 1234
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        if ($login === 'admin' && $password === '1234') {
            $admin_id = 0; // ID unique pour l'admin
            $_SESSION['user'] = $login;
            $_SESSION['user_id'] = $admin_id; // Stocker l'ID en session
            $message = "Connexion réussie ! Bienvenue " . htmlspecialchars($login) . ".";
        } else {
            $message = "Identifiants incorrects.";
        }
    }
}
?>

<main class="maim">
    <h1>Connexion</h1>
    <!-- Affichage du message d'état -->
    <p style="color:<?= isset($_SESSION['user']) ? 'green' : 'red' ?>;font-weight:bold;">
        <?= $message ?>
    </p>
    <?php if (!isset($_SESSION['user'])): ?>
    <!-- Formulaire de connexion -->
    <form method="post">
        <label for="login">Nom d'utilisateur :</label>
        <input type="text" name="login" id="login" required>
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>
        <input type="submit" value="Se connecter">
    </form>
    <?php else: ?>
    <a href="deconexion.php" class="btn"><i class="bi bi-box-arrow-right"></i> Se déconnecter</a>
    <?php endif; ?>
</main>

<?php
include '../LEAD/footer.php';
?>