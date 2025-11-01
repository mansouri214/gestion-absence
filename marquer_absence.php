<?php
session_start();
require 'db.php';
require 'includes/header.php';

// Vérifier si l'utilisateur est un professeur
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'professeur') {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['user_id'];

// 🔹 1. Récupérer l'ID du professeur correspondant à l'id_user
$stmtProf = $pdo->prepare("SELECT id FROM professeur WHERE id_user = ?");
$stmtProf->execute([$id_user]);
$professeur = $stmtProf->fetch(PDO::FETCH_ASSOC);

if (!$professeur) {
    echo "Erreur : Professeur non trouvé.";
    exit();
}

$professeur_id = $professeur['id'];

// 🔹 2. Récupérer les modules assignés au professeur
$modulesQuery = $pdo->prepare("
    SELECT m.id, m.nom_module
    FROM module m
    INNER JOIN professeur_module pm ON m.id = pm.module_id
    WHERE pm.professeur_id = ?
");
$modulesQuery->execute([$professeur_id]);
$modules = $modulesQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 3. Récupérer les filières, groupes et années
$filieres = $pdo->query("SELECT * FROM filiere")->fetchAll(PDO::FETCH_ASSOC);
$groupes = $pdo->query("SELECT * FROM groupe")->fetchAll(PDO::FETCH_ASSOC);
$annees = $pdo->query("SELECT DISTINCT annee FROM etudiant")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 4. Initialiser les étudiants
$etudiants = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['filiere'], $_POST['groupe'], $_POST['module'], $_POST['annee'])) {
    $filiere = $_POST['filiere'];
    $groupe = $_POST['groupe'];
    $module_id = $_POST['module'];
    $annees = $_POST['annee'];

    $stmt = $pdo->prepare("
        SELECT e.id, e.cne, e.nom, e.prenom, e.annee
        FROM etudiant e
        WHERE e.filiere = ? AND e.groupe = ? AND e.annee = ?
    ");
    $stmt->execute([$filiere, $groupe, $annees]);
    $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Marquer les Absences</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icônes Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
        }
        .form-select, .form-control {
            border-radius: 10px;
        }
        .table thead th {
            background-color: #0d6efd;
            color: white;
        }
        .btn-primary, .btn-success {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="text-center mb-4"><i class="bi bi-calendar-x-fill me-2"></i>Marquer les Absences</h2>

            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Module</label>
                    <select name="module" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($modules as $module): ?>
                            <option value="<?= $module['id'] ?>"><?= $module['nom_module'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filière</label>
                    <select name="filiere" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($filieres as $filiere): ?>
                            <option value="<?= $filiere['id'] ?>"><?= $filiere['nom'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Groupe</label>
                    <select name="groupe" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($groupes as $groupe): ?>
                            <option value="<?= $groupe['id'] ?>"><?= $groupe['nom'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Année</label>
                    <select name="annee" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($annees as $a): ?>
                            <option value="<?= htmlspecialchars($a['annee']) ?>"><?= htmlspecialchars($a['annee']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Afficher les Étudiants</button>
                </div>
            </form>

            <?php if (!empty($etudiants)): ?>
                <form method="POST" action="enregistrer_absence.php" class="mt-4">
                    <input type="hidden" name="professeur_id" value="<?= $professeur_id ?>">
                    <input type="hidden" name="module_id" value="<?= $_POST['module'] ?>">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>CNE</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Absent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($etudiants as $etudiant): ?>
                                    <tr>
                                        <td><?= $etudiant['cne'] ?></td>
                                        <td><?= $etudiant['nom'] ?></td>
                                        <td><?= $etudiant['prenom'] ?></td>
                                        <td><input type="date" name="date_absence" class="form-control date-field" required></td>
                                        <td><input type="time" name="crn_horaire" class="form-control time-field" required></td>
                                        <td><input type="checkbox" name="absent[<?= $etudiant['id'] ?>]" value="1"></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle me-1"></i>Enregistrer</button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    $(function() {
        $(".date-field").on("change", function() {
            $(".date-field").val($(this).val());
        });
        $(".time-field").on("change", function() {
            $(".time-field").val($(this).val());
        });
    });
</script>

</body>
</html>
<?php include 'includes/footer.php'; ?>