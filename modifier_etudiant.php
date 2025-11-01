<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de l'étudiant est passé
if (!isset($_GET['id'])) {
    echo "ID étudiant manquant.";
    exit();
}

$id = intval($_GET['id']);

// Récupérer les informations de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si l'étudiant existe
if (!$etudiant) {
    echo "Étudiant non trouvé.";
    exit();
}

// Récupérer les filières et groupes pour les afficher dans le formulaire
$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$groupes = $pdo->query("SELECT * FROM groupe ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center text-warning">Modifier l'étudiant</h2>

    <form action="traitement_modifier.php" method="POST">
        <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= $etudiant['nom'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= $etudiant['prenom'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $etudiant['email'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="<?= $etudiant['telephone'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Filière</label>
            <select name="filiere" class="form-select">
                <?php foreach ($filieres as $filiere): ?>
                    <option value="<?= $filiere['id'] ?>" <?= ($etudiant['filiere'] == $filiere['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($filiere['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Groupe</label>
            <select name="groupe" class="form-select">
                <?php foreach ($groupes as $groupe): ?>
                    <option value="<?= $groupe['id'] ?>" <?= ($etudiant['groupe'] == $groupe['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($groupe['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-warning w-100">Modifier</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
