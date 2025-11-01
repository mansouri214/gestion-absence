<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    echo "Accès interdit.";
    exit();
}

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    echo "ID étudiant manquant.";
    exit();
}

$id = intval($_GET['id']);

// Supprimer l'étudiant
$stmt = $pdo->prepare("DELETE FROM etudiant WHERE id = ?");
if ($stmt->execute([$id])) {
    header("Location: gestion_etudiants.php?success=supprimé");
} else {
    echo "Erreur lors de la suppression.";
}
