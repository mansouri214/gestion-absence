<?php
session_start();
require 'db.php';

// Vérifier que l'admin est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    die("Accès non autorisé.");
}

// Vérifier que l'ID de l'absence est bien envoyé
if (!isset($_POST['absence_id'], $_POST['action'])) {
    die("Données invalides.");
}

$absence_id = $_POST['absence_id'];
$action = $_POST['action']; // 'valider' ou 'refuser'

try {
    $pdo->beginTransaction();

    // Récupérer l'absence et l'étudiant concerné
    $stmt = $pdo->prepare("
        SELECT a.id_etudiant, a.motif_justification, e.nom, e.prenom
        FROM absence a
        INNER JOIN etudiant e ON a.id_etudiant = e.id
        WHERE a.id = ?
    ");
    $stmt->execute([$absence_id]);
    $absence = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$absence) {
        throw new Exception("Absence non trouvée.");
    }

    $etudiant_id = $absence['id_etudiant'];
    $nom_complet = $absence['prenom'] . " " . $absence['nom'];

    // Mettre à jour le statut de la justification
    $nouveau_statut = ($action === 'valider') ? 'validé' : 'refusé';
    $stmtUpdate = $pdo->prepare("UPDATE absence SET statut_justification = ? WHERE id = ?");
    $stmtUpdate->execute([$nouveau_statut, $absence_id]);

    // Insérer une notification
    $stmtNotif = $pdo->prepare("INSERT INTO notification (id_etudiant, message, statut) VALUES (?, ?, 'non_lu')");

    if ($action === 'valider') {
        $message = "La justification de l'étudiant $nom_complet a été validée.";
    } else {
        $message = "La justification de l'étudiant $nom_complet a été refusée.";
    }

    $stmtNotif->execute([$etudiant_id, $message]);

    $pdo->commit();
    echo "<script>alert('Justification mise à jour avec succès.'); window.location.href='dashboard.php';</script>";
} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur : " . $e->getMessage());
}
?>
