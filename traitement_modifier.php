<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifier si les données sont envoyées
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telephone = htmlspecialchars(trim($_POST['telephone']));
    $filiere = intval($_POST['filiere']);
    $groupe = intval($_POST['groupe']);

    // Mettre à jour la base de données
    $stmt = $pdo->prepare("UPDATE etudiant SET nom = ?, prenom = ?, email = ?, telephone = ?, filiere = ?, groupe = ? WHERE id = ?");
    if ($stmt->execute([$nom, $prenom, $email, $telephone, $filiere, $groupe, $id])) {
        header("Location: gestion_etudiants.php?success=modifié");
    } else {
        header("Location: modifier_etudiant.php?id=$id&error=modification échouée");
    }
}
//Ce fichier va mettre à jour les informations de l’étudiant.