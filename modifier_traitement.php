<?php
require "connexion.php";
// Recuperation des donnees
$matricule = $_POST["matricule"];
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$date_naissance = $_POST["date_naissance"];
$email = $_POST["email"];
$id_filiere = (int) $_POST["id_filiere"];
$id_niveau = (int) $_POST["id_niveau"];
// Protection des donnees
$matricule = mysqli_real_escape_string($connexion, $matricule);
$nom = mysqli_real_escape_string($connexion, $nom);
$prenom = mysqli_real_escape_string($connexion, $prenom);
$date_naissance = mysqli_real_escape_string($connexion, $date_naissance);
$email = mysqli_real_escape_string($connexion, $email);
// Requete de modification
$sql = "UPDATE etudiant SET
        nom = '$nom',
        prenom = '$prenom',
        date_naissance = '$date_naissance',
        email = '$email',
        id_filiere = $id_filiere,
        id_niveau = $id_niveau
        WHERE matricule = '$matricule'";
// Execution
if (mysqli_query($connexion, $sql)) {
    if (mysqli_affected_rows($connexion) > 0) {
        echo "Etudiant modifie avec succes !";
    } else {
        echo "Aucune modification effectuee ou matricule introuvable.";
    }
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>