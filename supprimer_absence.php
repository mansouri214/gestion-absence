<?php
session_start();
require 'db.php';
require 'includes/header.php';
// Vérifier si l'utilisateur est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de l'absence est bien envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_absence'])) {
    $id_absence = $_POST['id_absence'];

    // Supprimer l'absence de la base de données
    $stmt = $pdo->prepare("DELETE FROM absence WHERE id = ?");
    if ($stmt->execute([$id_absence])) {
        $_SESSION['message'] = "Absence supprimée avec succès.";
    } else {
        $_SESSION['message'] = "Erreur lors de la suppression.";
    }
}

header("Location: gerer_absences.php");
exit();
