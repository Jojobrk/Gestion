<?php
// Inclure l'en-tête et le menu
include '../LEAD/header.php';
include '../LEAD/menu.php';

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "rh");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Vérifier si le formulaire est soumis (méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les valeurs envoyées par le formulaire
    $nom = $_POST['nom'];
    $post_nom = $_POST['post_nom'];
    $prenom = $_POST['prenom'];
    $agRole = $_POST['agRole'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
    $ville_naissance = $_POST['ville_naissance'];
    $nombre_enfants = intval($_POST['nombre_enfants']); // on force en nombre entier

    // Requête SQL pour insérer un nouvel agent
    $sql = "INSERT INTO agents (nom, post_nom, prenom,agRole, telephone, adresse, ville_naissance, nombre_enfants) 
            VALUES ('$nom', '$post_nom', '$prenom', '$agRole', '$telephone', '$adresse', '$ville_naissance', $nombre_enfants)";

    // Vérification si l’insertion s’est bien passée
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Nouvel agent ajouté avec succès !</p>";
        echo "<a href='agent.php'>⬅ Retour à la liste</a>";
    } else {
        echo "<p>❌ Erreur : " . $conn->error . "</p>";
    }
} else {
    // Si le formulaire n’a pas encore été soumis, on l’affiche
    ?>
    
    <h2>Ajouter un nouvel agent RH</h2>

    <form method="post">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Post-nom :</label><br>
        <input type="text" name="post_nom"><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Rôle :</label><br>
        <input type="text" name="agRole" required><br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone"><br><br>

        <label>Adresse :</label><br>
        <input type="text" name="adresse"><br><br>

        <label>Ville de naissance :</label><br>
        <input type="text" name="ville_naissance"><br><br>

        <label>Nombre d’enfants :</label><br>
        <input type="number" name="nombre_enfants" value="0"><br><br>

        <input type="submit" value="Ajouter">
    </form>

    <?php
}

// Fermer la connexion
$conn->close();

// Inclure le pied de page
include '../LEAD/footer.php';
?>
