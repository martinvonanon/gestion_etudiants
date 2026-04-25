<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gestion_etudiants";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>