<?php
include '../LEAD/header.php';
include '../LEAD/menu.php';
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: connexion.php');
    exit;
}

// Initialiser les infos (en vrai, récupérez depuis la BDD)
$nomComplet = $_SESSION['nom_complet'] ?? 'Administrateur Principal';
$email = $_SESSION['email'] ?? 'admin@monsite.com';

// Traitement du formulaire
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomComplet = $_POST['nom_complet'] ?? $nomComplet;
    $email = $_POST['email'] ?? $email;
    // Enregistrer en session (remplacer par BDD en prod)
    $_SESSION['nom_complet'] = $nomComplet;
    $_SESSION['email'] = $email;
    $message = "Informations modifiées avec succès.";
}
?>

<main>
    <div class="main">
        <h1><i class="bi bi-pencil-fill"></i> Modifier mes infos</h1>
        <?php if ($message): ?>
            <p style="color:green;font-weight:bold;"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="post">
            <label for="nom_complet">Nom complet :</label>
            <input type="text" name="nom_complet" id="nom_complet" value="<?= htmlspecialchars($nomComplet) ?>" required>
            <label for="email">Email :</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>
            <input type="submit" value="Enregistrer">
        </form>
        <a href="infoperso.php" class="btn" style="margin-top:20px;"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</main>

<?php
include '../LEAD/footer.php';
?>