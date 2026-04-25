<?php
include("includes/db.php");

$id = $_GET['id'];

$conn->query("DELETE FROM etudiants WHERE matricule=$id");

header("Location: index.php");
?>