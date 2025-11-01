<?php
session_start();
require 'db.php';

// Vérification si la requête est bien envoyée en POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Accès non autorisé.");
}

// Vérification des champs obligatoires
if (!isset($_POST['professeur_id'], $_POST['module_id'], $_POST['date_absence'], $_POST['crn_horaire'], $_POST['absent'])) {
    die("Erreur : Données manquantes.");
}

$professeur_id = $_POST['professeur_id'];
$module_id = $_POST['module_id'];
$date_absence = $_POST['date_absence'];
$crn_horaire = $_POST['crn_horaire'];
$absences = $_POST['absent']; // Tableau des étudiants absents
$motifs = isset($_POST['motif_justification']) ? $_POST['motif_justification'] : [];

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO absence (id_etudiant, crn_horaire, type_absence, module_id, professeur_id, date_absence, motif_justification)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmtNotif = $pdo->prepare("INSERT INTO notification (id_etudiant, message, statut) VALUES (?, ?, 'non_lu')");

    foreach ($absences as $etudiant_id => $val) {
        $motif = isset($motifs[$etudiant_id]) ? trim($motifs[$etudiant_id]) : null;
        $type_absence = "Non justifiée"; // Par défaut

        if (!empty($motif)) {
            $type_absence = "Justifiée";
        }

        // 🔹 Insérer l'absence
        $stmt->execute([$etudiant_id, $crn_horaire, $type_absence, $module_id, $professeur_id, $date_absence, $motif]);

        // 🔹 Vérifier le nombre d'absences non justifiées
        $stmtCount = $pdo->prepare("
            SELECT COUNT(*) FROM absence 
            WHERE id_etudiant = ? AND type_absence = 'Non justifiée'
        ");
        $stmtCount->execute([$etudiant_id]);
        $nbrAbsences = $stmtCount->fetchColumn();

        // 🔹 Si l'étudiant dépasse 2 absences non justifiées, envoyer une notification
        if ($nbrAbsences > 2) {
            // Récupérer le nom et prénom de l’étudiant
            $stmtEtudiant = $pdo->prepare("SELECT nom, prenom FROM etudiant WHERE id = ?");
            $stmtEtudiant->execute([$etudiant_id]);
            $etudiant = $stmtEtudiant->fetch(PDO::FETCH_ASSOC);

            if ($etudiant) {
                $nom_complet = $etudiant['prenom'] . " " . $etudiant['nom'];
            } else {
                $nom_complet = "Étudiant inconnu";
            }

            // 🔹 Insérer la notification avec le nom et prénom
            $message = "L'étudiant $nom_complet a dépassé 2 absences non justifiées. Une justification est requise.";
            $stmtNotif->execute([$etudiant_id, $message]);
        }
    }

    $pdo->commit();
    echo "<script>alert('Absences enregistrées avec succès !'); window.location.href='marquer_absence.php';</script>";
} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur lors de l'enregistrement : " . $e->getMessage());
}
?>
