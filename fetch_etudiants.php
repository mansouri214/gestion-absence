<?php
require 'db.php';

$filiere = $_POST['filiere'] ?? '';
$groupe = $_POST['groupe'] ?? '';
$annees=$_POST['annee'] ?? '';
$query = "
    SELECT e.id, e.cne, e.nom, e.prenom, e.email, e.telephone, e.annee,
           f.nom AS nom_filiere, g.nom AS nom_groupe
    FROM etudiant e
    LEFT JOIN filiere f ON e.filiere = f.id
    LEFT JOIN groupe g ON e.groupe = g.id
    WHERE (:filiere = '' OR e.filiere = :filiere) 
    AND (:groupe = '' OR e.groupe = :groupe)
    AND (:annee = '' OR e.annee = :annee)

";


$stmt = $pdo->prepare($query);
$stmt->execute(['filiere' => $filiere, 'groupe' => $groupe, 'annee'=> $annees]);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($etudiants as $etudiant) {
    echo "<tr>
            <td>{$etudiant['id']}</td>
            <td>{$etudiant['cne']}</td>
            <td>{$etudiant['nom']}</td>
            <td>{$etudiant['prenom']}</td>
            <td>{$etudiant['email']}</td>
            <td>{$etudiant['telephone']}</td>
            <td>{$etudiant['nom_filiere']}</td>
            <td>{$etudiant['nom_groupe']}</td>
            <td>{$etudiant['annee']}</td> <!-- ici -->
            <td>
                <a href='modifier_etudiant.php?id={$etudiant['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                <button class='btn btn-danger btn-sm' onclick='supprimerEtudiant({$etudiant['id']})'>Supprimer</button>
            </td>
         </tr>";
}

?>
