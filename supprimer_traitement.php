<?php
require "connexion.php";
// Recuperation du matricule
$matricule = $_POST["matricule"];
// Protection de la donnee
$matricule = mysqli_real_escape_string($connexion, $matricule);
// Requete de suppression
$sql = "DELETE FROM etudiant WHERE matricule = '$matricule'";
// Execution
if (mysqli_query($connexion, $sql)) {
    if (mysqli_affected_rows($connexion) > 0) {
        echo "Etudiant supprime avec succes !";
    } else {
        echo "Aucun etudiant trouve avec ce matricule.";
    }
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>