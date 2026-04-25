<?php
include("includes/db.php");

$id = $_GET['id'];

if(isset($_POST['update'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $id_filiere = $_POST['id_filiere'];

    $sql = "UPDATE etudiants 
            SET nom='$nom', prenom='$prenom', id_filiere='$id_filiere'
            WHERE matricule='$id'";

    $conn->query($sql);
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM etudiants WHERE matricule=$id");
$data = $result->fetch_assoc();
?>

<form method="POST">
    <input type="text" name="nom" value="<?= $data['nom'] ?>">
    <input type="text" name="prenom" value="<?= $data['prenom'] ?>">

    <select name="id_filiere">
        <?php
        $filieres = $conn->query("SELECT * FROM filieres");
        while($f = $filieres->fetch_assoc()){
            $selected = ($f['id'] == $data['id_filiere']) ? "selected" : "";
            echo "<option value='{$f['id']}' $selected>{$f['nom']}</option>";
        }
        ?>
    </select>

    <button name="update">Modifier</button>
</form>