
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
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "rh");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Vérifier si un id a été passé dans l’URL (modifier.php?id=2)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sécurisation de l'id

    // Si le formulaire est soumis (méthode POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Récupérer et sécuriser les valeurs du formulaire
        $nom = $_POST['nom'] ?? '';
        $post_nom = $_POST['post_nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $agRole = $_POST['agRole'] ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $adresse = $_POST['adresse'] ?? '';
        $ville_naissance = $_POST['ville_naissance'] ?? '';
        $nombre_enfants = intval($_POST['nombre_enfants'] ?? 0);

        // Préparer la requête SQL pour éviter les injections
        $stmt = $conn->prepare("UPDATE agents SET nom=?, post_nom=?, prenom=?, agRole=?, telephone=?, adresse=?, ville_naissance=?, nombre_enfants=? WHERE id=?");
        $stmt->bind_param("sssssssii", $nom, $post_nom, $prenom, $agRole, $telephone, $adresse, $ville_naissance, $nombre_enfants, $id);

        // Exécuter la requête et afficher le résultat
        if ($stmt->execute()) {
            echo "<p>✅ Informations mises à jour avec succès !</p>";
            echo "<a href='agent.php'>⬅ Retour à la liste</a>";
        } else {
            echo "<p>Erreur lors de la mise à jour : " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    } else {
        // Récupérer les infos actuelles de l’agent pour les afficher dans le formulaire
        $stmt = $conn->prepare("SELECT * FROM agents WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            ?>
            <!-- Formulaire de modification pré-rempli avec les infos actuelles -->
            <h2>Modifier l’agent : <?php echo htmlspecialchars($row['nom'] . " " . $row['prenom']); ?></h2>
            <form method="post">
                <label>Nom :</label><br>
                <input type="text" name="nom" value="<?php echo htmlspecialchars($row['nom']); ?>" required><br><br>

                <label>Post-nom :</label><br>
                <input type="text" name="post_nom" value="<?php echo htmlspecialchars($row['post_nom']); ?>"><br><br>

                <label>Prénom :</label><br>
                <input type="text" name="prenom" value="<?php echo htmlspecialchars($row['prenom']); ?>" required><br><br>

                <label>Rôle :</label><br>
                <input type="text" name="agRole" value="<?php echo htmlspecialchars($row['agRole']); ?>" required><br><br>

                <label>Téléphone :</label><br>
                <input type="text" name="telephone" value="<?php echo htmlspecialchars($row['telephone']); ?>"><br><br>

                <label>Adresse :</label><br>
                <input type="text" name="adresse" value="<?php echo htmlspecialchars($row['adresse']); ?>"><br><br>

                <label>Ville de naissance :</label><br>
                <input type="text" name="ville_naissance" value="<?php echo htmlspecialchars($row['ville_naissance']); ?>"><br><br>

                <label>Nombre d’enfants :</label><br>
                <input type="number" name="nombre_enfants" value="<?php echo htmlspecialchars($row['nombre_enfants']); ?>"><br><br>

                <input type="submit" value="Mettre à jour">
            </form>
            <?php
        } else {
            echo "<p>Aucun agent trouvé avec cet ID.</p>";
        }
        $stmt->close();
    }
} else {
    echo "<p>Aucun ID spécifié.</p>";
    echo "<a href='agent.php'>⬅ Retour à la liste</a>";
}

// Fermer la connexion
$conn->close();

// Inclure le pied de page
include '../LEAD/footer.php';
?>
