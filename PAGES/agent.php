<?php
// On inclut le fichier header (contient sûrement le HTML de l'en-tête du site)
include '../LEAD/header.php';

// On inclut le fichier menu (probablement le menu de navigation du site)
include '../LEAD/menu.php';
// Démarrer la session
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    echo '<p style="color:#c0392b;font-weight:bold;">Accès réservé à l\'administrateur. Veuillez vous connecter.</p>';
    echo '<a href="connexion.php" class="btn" style="margin-top:10px;"><i class="bi bi-box-arrow-in-right"></i> Se connecter</a>';
    exit();
}
// --------------------
// Connexion à la base de données MySQL
// --------------------
$conn = new mysqli("localhost", "root", "", "rh");

// Vérifie si la connexion a échoué
if ($conn->connect_error) {
    // Si oui, on arrête le script et on affiche une erreur
    die("Erreur de connexion : " . $conn->connect_error);
}

// --------------------
// Récupération de tous les agents RH dans la table "agents"
// --------------------
$sql = "SELECT * FROM agents";  // Requête SQL
$result = $conn->query($sql);   // Exécution de la requête

// Titre sur la page
echo "<h2>Liste des Agents RH</h2>";

// Vérifie si la requête a retourné au moins une ligne
if ($result->num_rows > 0) {
    // Création du tableau HTML pour afficher les agents
    echo '<table class="agent-table">';
    echo '<thead><tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Post-nom</th>
            <th>Prénom</th>
            <th>Rôle</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Ville de naissance</th>
            <th>Nombre d\'enfants</th>
            <th>Actions</th>
          </tr></thead><tbody>';

    // Boucle sur chaque agent trouvé
    while ($row = $result->fetch_assoc()) {
        // On insère une ligne <tr> avec les données de l'agent et les boutons d'action
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["nom"] . "</td>
            <td>" . $row["post_nom"] . "</td>
            <td>" . $row["prenom"] . "</td>
            <td>" . $row["agRole"] . "</td>
            <td>" . $row["telephone"] . "</td>
            <td>" . $row["adresse"] . "</td>
            <td>" . $row["ville_naissance"] . "</td>
            <td>" . $row["nombre_enfants"] . "</td>
            
            <td>
            <div style='display:flex;gap:4px;'>
                <a href='modifier.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm'>
                    <i class='bi bi-pencil-fill'></i> Modifier
                </a>
                <a href='supprimer.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm'>
                    <i class='bi bi-trash-fill'></i> Supprimer
                </a>
            </div>
            </td>
        </tr>";

    }
    // Bouton pour ajouter un agent (en dehors du tableau)
    echo '<a href="ajouter.php" class="btn"><i class="bi bi-person-plus-fill"></i> Ajouter un agent</a>';
    
    
    echo "</tbody></table>"; // Fermeture du tableau
} else {
    // Si aucun agent trouvé, on affiche un message
    echo '<a href="ajouter.php" class="btn"><i class="bi bi-person-plus-fill"></i> Ajouter un agent</a>';
    echo "<p>Aucun agent trouvé.</p>";
}

// --------------------
// Fermeture de la connexion à la base
// --------------------
$conn->close();

// On inclut le footer (pied de page du site)
include '../LEAD/footer.php';
?>