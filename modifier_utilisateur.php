<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    echo "ID utilisateur manquant.";
    exit();
}

$id = intval($_GET['id']);

// Récupérer les infos de l'utilisateur
$stmt = $pdo->prepare("SELECT id, login FROM utilisateur WHERE id = ?");
$stmt->execute([$id]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    echo "Utilisateur non trouvé.";
    exit();
}

$message = '';

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = htmlspecialchars(trim($_POST['login']));
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    try {
        $pdo->beginTransaction();
        
        // Mettre à jour le login
        $stmt = $pdo->prepare("UPDATE utilisateur SET login = ? WHERE id = ?");
        $stmt->execute([$login, $id]);

        // Mettre à jour le mot de passe si changé
        if ($password) {
            $stmt = $pdo->prepare("UPDATE utilisateur SET password = ? WHERE id = ?");
            $stmt->execute([$password, $id]);
        }

        $pdo->commit();
        $message = "Utilisateur mis à jour avec succès.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center">Modifier l'utilisateur</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Login</label>
                    <input type="text" name="login" class="form-control" value="<?= htmlspecialchars($utilisateur['login']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary w-100">Modifier</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
