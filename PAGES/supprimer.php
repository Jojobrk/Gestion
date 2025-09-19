<?php
// Inclure l'en-tête et le menu
include '../LEAD/header.php';
include '../LEAD/menu.php';
// Démarrer la session
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    echo '<p style="color:#c0392b;font-weight:bold;">Accès réservé à l\'administrateur. Veuillez vous connecter.</p>';
    echo '<a href="connexion.php" class="btn" style="margin-top:10px;">Se connecter</a>';
    exit();
}

// Vérifier si un "id" a été passé dans l'URL (ex: supprimer.php?id=3)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // On force à un entier pour éviter les injections SQL

    // Si le formulaire de confirmation est soumis
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'oui') {
        // Connexion à la base de données
        $conn = new mysqli("localhost", "root", "", "rh");

        // Vérification de la connexion
        if ($conn->connect_error) {
            die("Erreur de connexion : " . $conn->connect_error);
        }

        // Requête pour supprimer un agent avec l'id reçu
        $sql = "DELETE FROM agents WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            echo "<p>L'agent avec l'ID <b>$id</b> a été supprimé avec succès.</p>";
            echo "<a href='agent.php'>⬅ Retour à la liste</a>";
        } else {
            echo "<p>Erreur lors de la suppression : " . $conn->error . "</p>";
        }

        // Fermer la connexion
        $conn->close();
    } elseif (isset($_POST['confirm']) && $_POST['confirm'] === 'non') {
        echo "<p>Suppression annulée.</p>";
        echo "<a href='agent.php'>⬅ Retour à la liste</a>";
    } else {
        // Afficher le formulaire de confirmation
        ?>
        <h3 style="color:#c0392b;">Êtes-vous sûr de vouloir supprimer l'agent avec l'ID <b><?php echo $id; ?></b> ?</h3>
        <form method="post">
            <button type="submit" name="confirm" value="oui" class="confirm-btn yes">✅ Oui, supprimer</button>
            <button type="submit" name="confirm" value="non" class="confirm-btn no">❌ Non, annuler</button>
        </form>
        <?php
    }
} else {
    echo "<p>Aucun ID spécifié pour la suppression.</p>";
    echo "<a href='agent.php'>⬅ Retour à la liste</a>";
}

// Inclure le pied de page
include '../LEAD/footer.php';
?>
