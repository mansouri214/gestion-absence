<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: gestion_utilisateurs.php?error=unauthorized");
    exit();
}

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: gestion_utilisateurs.php?error=missing_id");
    exit();
}

$id = intval($_GET['id']);

// Vérifier si l'utilisateur existe
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
$stmt->execute([$id]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    header("Location: gestion_utilisateurs.php?error=notfound");
    exit();
}

try {
    $pdo->beginTransaction();

    // Supprimer les références dans les autres tables
    $pdo->prepare("DELETE FROM administrateur WHERE id_user = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM etudiant WHERE id_user = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM professeur WHERE id_user = ?")->execute([$id]);

    // Supprimer l'utilisateur
    $pdo->prepare("DELETE FROM utilisateur WHERE id = ?")->execute([$id]);

    $pdo->commit();
    header("Location: utilisateurs.php?success=supprimé");
    exit();
} catch (Exception $e) {
    $pdo->rollBack();
    header("Location: utilisateurs.php?error=delete_failed");
    exit();
}
?>
