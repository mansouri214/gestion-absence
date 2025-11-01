<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['absence_id'], $_POST['action'])) {
    $absenceId = $_POST['absence_id'];
    $action = $_POST['action'];

    // 🔎 Vérification des données reçues
    error_log("Action reçue: $action pour l'absence ID: $absenceId");

    if ($action == "valider") {
        $updateQuery = $pdo->prepare("UPDATE absence SET type_absence = 'Justifiée', statut_justification = 'validé' WHERE id = ?");
        if ($updateQuery->execute([$absenceId])) {
            echo "Absence justifiée et statut validé.";
        } else {
            echo "Erreur lors de la validation.";
        }
    } elseif ($action == "rejeter") {
        $updateQuery = $pdo->prepare("UPDATE absence SET type_absence = 'Non justifiée', statut_justification = 'refusé' WHERE id = ?");
        if ($updateQuery->execute([$absenceId])) {
            echo "Absence non justifiée et statut refusé.";
        } else {
            echo "Erreur lors du rejet.";
        }
    }
} else {
    echo "Données manquantes.";
}
?>
