<?php
include("includes/db.php");

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$id_filiere = $_POST['id_filiere'];

$sql = "INSERT INTO etudiants (nom, prenom, id_filiere)
        VALUES ('$nom', '$prenom', '$id_filiere')";

$conn->query($sql);

header("Location: index.php?msg=ok");
?>