<?php
session_start();
require 'db.php';
require 'includes/header.php';
// Vérifier si l'utilisateur est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifier si les données sont bien envoyées
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_absence'], $_POST['motif'])) {
    $id_absence = $_POST['id_absence'];
    $motif = trim($_POST['motif']);

    // Mise à jour du motif de justification
    $stmt = $pdo->prepare("UPDATE absence SET motif_justification = ? WHERE id = ?");
    if ($stmt->execute([$motif, $id_absence])) {
        $_SESSION['message'] = "Motif mis à jour avec succès.";
    } else {
        $_SESSION['message'] = "Erreur lors de la mise à jour.";
    }
}

header("Location: gerer_absences.php");
exit();
