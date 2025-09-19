<?php
include '../LEAD/header.php';
include '../LEAD/menu.php';

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté et est admin
$isAdmin = isset($_SESSION['user']) && $_SESSION['user'] === 'admin';
?>

<main >
    <div class="main" >
        <h1><i class="bi bi-person-circle"></i> Informations personnelles</h1>
    <?php if ($isAdmin): ?>
        <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong> ! Voici vos informations personnelles :</p>
        
            <p><strong>Nom complet :</strong> <?= htmlspecialchars($_SESSION['nom_complet'] ?? 'Administrateur Principal') ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['email'] ?? 'admin@exemple.com') ?></p>
            <p><strong>Rôle :</strong> <?= htmlspecialchars($_SESSION['role'] ?? 'Super Administrateur') ?></p>
            <p><strong>Dernière connexion :</strong> <?= date('d/m/Y H:i') ?></p>
        
        <a href="modiadmin.php?id=<?= isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '' ?>" class="btn" style="margin-top:20px;">
            <i class="bi bi-pencil-fill"></i> Modifier mes infos
        </a>
    <?php else: ?>
        <p style="color:#c0392b;font-weight:bold;">Accès réservé à l'administrateur. Veuillez vous connecter.</p>
        <a href="connexion.php" class="btn" style="margin-top:10px;"><i class="bi bi-box-arrow-in-right"></i> Se connecter</a>
    <?php endif; ?>
    </div>
</main>

<?php
include '../LEAD/footer.php';
?>