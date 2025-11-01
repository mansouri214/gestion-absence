<?php
require 'db.php';

$filiere = $_POST['filiere'] ?? '';
$groupe = $_POST['groupe'] ?? '';
$annee = $_POST['annee'] ?? '';

$query = "
    SELECT e.id, e.cne, e.nom, e.prenom 
    FROM etudiant e
    WHERE e.filiere = ? AND e.groupe = ? AND e.annee = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$filiere, $groupe, $annee]);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($etudiants) > 0) {
    echo "<form id='form-absence'>";
    echo "<table class='table table-bordered'>";
    echo "<thead><tr><th>CNE</th><th>Nom</th><th>Prénom</th><th>Absent</th></tr></thead><tbody>";

    foreach ($etudiants as $etudiant) {
        echo "<tr>
                <td>{$etudiant['cne']}</td>
                <td>{$etudiant['nom']}</td>
                <td>{$etudiant['prenom']}</td>
                <td><input type='checkbox' name='absents[]' value='{$etudiant['id']}'></td>
              </tr>";
    }

    echo "</tbody></table>";
    echo "<button type='button' id='enregistrer-absence' class='btn btn-success'>Enregistrer</button>";
    echo "</form>";
} else {
    echo "<p class='alert alert-warning'>Aucun étudiant trouvé.</p>";
}
?>
