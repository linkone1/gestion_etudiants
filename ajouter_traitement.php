<?php
    // ajouter_traitement.php
    require "connexion.php";
 
    $matricule = $_POST["matricule"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $date_naissance = $_POST["date_naissance"];
    $email = $_POST["email"];
    $id_filiere =(int) $_POST["id_filiere"];
    $id_niveau = (int) $_POST["id_niveau"];
 
    $matricule = mysqli_real_escape_string($connexion, $matricule);
    $nom = mysqli_real_escape_string($connexion, $nom);
 $prenom = mysqli_real_escape_string($connexion, $prenom);
 $date_naissance = mysqli_real_escape_string($connexion, $date_naissance);
 $email = mysqli_real_escape_string($connexion, $email);
 // Requete SQL
 $sql = "INSERT INTO etudiant
 (matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau)
 VALUES
 ('$matricule', '$nom', '$prenom', '$date_naissance', '$email', $id_filiere, $id_niveau)";
 // Execution
 if (mysqli_query($connexion, $sql)) {
    echo "Etudiant ajoute avec succes !";
 } else {
    echo "Erreur : " . mysqli_error($connexion);
 }
?>
