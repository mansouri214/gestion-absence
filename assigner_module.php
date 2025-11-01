<?php
session_start();
require 'db.php';
require 'includes/header.php';
// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Récupérer la liste des professeurs
$professeurs = $pdo->query("SELECT id, nom, prenom FROM professeur")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des modules
$modules = $pdo->query("SELECT id, nom_module FROM module")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $professeur_id = $_POST['professeur_id'];
    $module_id = $_POST['module_id'];

    // Vérifier si l'affectation existe déjà
    $stmt = $pdo->prepare("SELECT * FROM professeur_module WHERE professeur_id = ? AND module_id = ?");
    $stmt->execute([$professeur_id, $module_id]);
    if ($stmt->rowCount() == 0) {
        // Assigner le module au professeur
        $stmt = $pdo->prepare("INSERT INTO professeur_module (professeur_id, module_id) VALUES (?, ?)");
        $stmt->execute([$professeur_id, $module_id]);
        $message = "Module assigné avec succès.";
    } else {
        $message = "Ce professeur est déjà assigné à ce module.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Assigner un module à un professeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Assigner un Module à un Professeur</h2>

    <?php if (isset($message)) { echo "<div class='alert alert-info'>$message</div>"; } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Professeur</label>
            <select name="professeur_id" class="form-select" required>
                <option value="">Sélectionner un professeur</option>
                <?php foreach ($professeurs as $prof) { ?>
                    <option value="<?= $prof['id'] ?>"><?= $prof['nom'] . " " . $prof['prenom'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Module</label>
            <select name="module_id" class="form-select" required>
                <option value="">Sélectionner un module</option>
                <?php foreach ($modules as $mod) { ?>
                    <option value="<?= $mod['id'] ?>"><?= $mod['nom_module'] ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Assigner</button>
        <a href="dashboard.php" class="btn btn-secondary">Retour</a>
    </form>
</div>
</body>
</html>
<?php include 'includes/footer.php'; ?>