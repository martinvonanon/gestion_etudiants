<?php include("includes/db.php"); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h2>Ajouter un étudiant</h2>

<form action="traitement.php" method="POST">

    <!-- NOM -->
    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required><br>

    <!-- PRENOM -->
    <label for="prenom">Prénom :</label><br>
    <input type="text" id="prenom" name="prenom" required><br>

    <!-- FILIERE -->
    <label for="id_filiere">Filière :</label><br>
    <select name="id_filiere" id="id_filiere" required>
        <option value="">-- Choisir une filière --</option>

        <?php
        $result = $conn->query("SELECT * FROM filieres");
        while($row = $result->fetch_assoc()){
            echo "<option value='".$row['id']."'>".$row['nom']."</option>";
        }
        ?>
    </select><br><br>

    <!-- BOUTON -->
    <button type="submit">Ajouter l'étudiant</button>

</form>

<?php
// Message de confirmation
if(isset($_GET['msg'])){
    echo "<p style='color: green;'>Étudiant ajouté avec succès !</p>";
}
?>

<h2>Liste des étudiants</h2>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Filière</th>
    <th>Actions</th>
</tr>

<?php
$sql = "SELECT e.*, f.nom AS filiere 
        FROM etudiants e 
        JOIN filieres f ON e.id_filiere = f.id";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['nom']}</td>
        <td>{$row['prenom']}</td>
        <td>{$row['filiere']}</td>
        <td>
            <a href='update.php?id={$row['matricule']}'>Modifier</a>
            <a href='delete.php?id={$row['matricule']}'
               onclick=\"return confirm('Supprimer cet étudiant ?')\">Supprimer</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>