<?php
session_start();
require 'db.php';

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['user_id'];

// Vérifier si l'absence existe
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Erreur : Absence introuvable.";
    exit();
}

$absence_id = $_GET['id'];

// Vérifier si l'absence appartient à l'étudiant
$stmt = $pdo->prepare("SELECT id_etudiant FROM absence WHERE id = ?");
$stmt->execute([$absence_id]);
$absence = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$absence || $absence['id_etudiant'] != $_SESSION['user_id']) {
    echo "Erreur : Absence non valide.";
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $justification = trim($_POST['justification']);

    if (!empty($justification)) {
        $updateQuery = $pdo->prepare("UPDATE absence SET motif_justification = ?, status_justification = 'En attente' WHERE id = ?");
        $updateQuery->execute([$justification, $absence_id]);

        // 🔔 Notifier l'administrateur
        $notifQuery = $pdo->prepare("INSERT INTO notification (id_user, message, statut) VALUES (?, ?, 'non lu')");
        $notifQuery->execute([1, "Un étudiant a soumis une justification d'absence."]);

        header("Location: consulter_absences.php");
        exit();
    } else {
        $error = "Veuillez entrer un motif de justification.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Justifier Absence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">Justifier mon absence</h2>

    <?php if (isset($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="justification" class="form-label">Motif de justification :</label>
            <textarea name="justification" id="justification" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Soumettre</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
