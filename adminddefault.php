<?php
require 'db.php';

// Vérifier s'il y a déjà un admin
$stmt = $pdo->query("SELECT COUNT(*) FROM utilisateur WHERE type = 'admin'");
$adminCount = $stmt->fetchColumn();

if ($adminCount == 0) {
    $login = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT); // Mot de passe sécurisé

    $stmt = $pdo->prepare("INSERT INTO utilisateur (login, password, type) VALUES (?, ?, 'admin')");
    $stmt->execute([$login, $password]);

    echo "Admin initial créé avec succès !";
} else {
    echo "Un admin existe déjà.";
}
?>
