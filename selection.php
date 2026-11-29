<?php
require "connexion.php";
$sql = "SELECT
            e.matricule,
            e.nom,
            e.prenom,
            e.date_naissance,
            e.email,
            f.nom_filiere,
            n.nom_niveau
        FROM etudiant e
        INNER JOIN filieres f ON e.id_filiere = f.id
        INNER JOIN niveaux n ON e.id_niveau = n.id";
$resultat = mysqli_query($connexion, $sql);
if (!$resultat) {
    die("Erreur : " . mysqli_error($connexion));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
</head>
<body>
<h2>Liste des étudiants</h2>
<a href="ajout.html">Ajout</a>|
<a href="selection.php">Liste</a>|
<a href="modifier.html">Modifier</a>|
<table border="1" cellpadding="10">
    <tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de naissance</th>
        <th>Email</th>
        <th>Filière</th>
        <th>Niveau</th>
    </tr>
    <?php while ($etudiant = mysqli_fetch_assoc($resultat)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($etudiant['matricule']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['prenom']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['date_naissance']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['nom_filiere']); ?></td>
        <td><?php echo htmlspecialchars($etudiant['nom_niveau']); ?></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>