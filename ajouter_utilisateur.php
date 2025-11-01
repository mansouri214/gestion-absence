<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
} 

require 'db.php';
require 'includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'] ?? null;
    $login = $_POST['login'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $type = $_POST['type'];

    $pdo->beginTransaction();
    try {
        // Insérer dans `utilisateur`
        $stmt = $pdo->prepare("INSERT INTO utilisateur (login, password, type) VALUES (?, ?, ?)");
        $stmt->execute([$login, $mot_de_passe, $type]);
        $user_id = $pdo->lastInsertId();

        // Si c'est un administrateur, insérer dans `administrateur`
        if ($type === 'admin') {
            $stmt = $pdo->prepare("INSERT INTO administrateur (id_user, nom, prenom, email, telephone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $nom, $prenom, $email, $telephone]);
        } 
        // Si c'est un professeur, insérer dans `professeur`
        elseif ($type === 'professeur') {
            $stmt = $pdo->prepare("INSERT INTO professeur (id_user, nom, prenom,email,telephone) VALUES (?, ?, ?,?,?)");
            $stmt->execute([$user_id, $nom, $prenom,$email,$telephone]);
        }

        $pdo->commit();
        header("Location: utilisateurs.php");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur : " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Ajouter un Utilisateur</h2>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Login</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select" required>
                <option value="admin">Admin</option>
                <option value="professeur">Professeur</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" name="telephone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'includes/footer.php'; ?>
