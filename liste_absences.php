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

// 🔹 Récupérer l'ID du professeur
$stmtProf = $pdo->prepare("SELECT id FROM professeur WHERE id_user = ?");
$stmtProf->execute([$id_user]);
$professeur = $stmtProf->fetch(PDO::FETCH_ASSOC);

if (!$professeur) {
    echo "Erreur : Professeur non trouvé.";
    exit();
}

$professeur_id = $professeur['id'];

// 🔹 Récupérer les modules du professeur
$modulesQuery = $pdo->prepare("
    SELECT m.id, m.nom_module 
    FROM module m
    INNER JOIN professeur_module pm ON m.id = pm.module_id
    WHERE pm.professeur_id = ?
");
$modulesQuery->execute([$professeur_id]);
$modules = $modulesQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Récupérer tous les groupes pour le filtre
$groupesQuery = $pdo->query("SELECT id, nom FROM groupe");
$groupes = $groupesQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Récupérer toutes les années pour le filtre
$anneesQuery = $pdo->query("SELECT DISTINCT annee FROM etudiant ORDER BY annee DESC");
$annees = $anneesQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Récupérer les absences avec jointures pour afficher les détails
$query = "
    SELECT a.id, e.cne, e.nom, e.prenom, m.nom_module, f.nom AS filiere, g.nom AS groupe, 
           e.annee, a.date_absence, a.crn_horaire, a.type_absence, a.motif_justification
    FROM absence a
    INNER JOIN etudiant e ON a.id_etudiant = e.id
    INNER JOIN module m ON a.module_id = m.id
    INNER JOIN filiere f ON e.filiere = f.id
    INNER JOIN groupe g ON e.groupe = g.id
    WHERE a.professeur_id = ?
";

$params = [$professeur_id];

// 🔍 Ajouter des filtres si des valeurs sont envoyées en GET
if (!empty($_GET['module'])) {
    $query .= " AND a.module_id = ?";
    $params[] = $_GET['module'];
}

if (!empty($_GET['date_absence'])) {
    $query .= " AND a.date_absence = ?";
    $params[] = $_GET['date_absence'];
}

if (!empty($_GET['groupe'])) {
    $query .= " AND g.id = ?";
    $params[] = $_GET['groupe'];
}

if (!empty($_GET['annee'])) {
    $query .= " AND e.annee = ?";
    $params[] = $_GET['annee'];
}

$query .= " ORDER BY a.date_absence DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$absences = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Absences</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 + Custom CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .card-header-custom {
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        .filter-form .form-select, .filter-form .form-control {
            border-radius: 0.5rem;
        }
        .badge-success {
            background-color: #28a745 !important;
        }
        .badge-danger {
            background-color: #dc3545 !important;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Card principale -->
            <div class="card card-custom">
                <div class="card-header card-header-custom text-center">
                    <h3 class="mb-0">Liste des Absences</h3>
                </div>

                <div class="card-body">

                    <!-- 🔹 Formulaire de filtre -->
                    <form method="GET" class="filter-form mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <select name="module" class="form-select">
                                    <option value="">-- Module --</option>
                                    <?php foreach ($modules as $module) : ?>
                                        <option value="<?= $module['id'] ?>" <?= (isset($_GET['module']) && $_GET['module'] == $module['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($module['nom_module']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <input type="date" name="date_absence" class="form-control" value="<?= $_GET['date_absence'] ?? '' ?>" placeholder="Date">
                            </div>

                            <div class="col-md-3">
                                <select name="groupe" class="form-select">
                                    <option value="">-- Groupe --</option>
                                    <?php foreach ($groupes as $groupe) : ?>
                                        <option value="<?= $groupe['id'] ?>" <?= (isset($_GET['groupe']) && $_GET['groupe'] == $groupe['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($groupe['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="annee" class="form-select">
                                    <option value="">-- Année --</option>
                                    <?php foreach ($annees as $annee) : ?>
                                        <option value="<?= $annee['annee'] ?>" <?= (isset($_GET['annee']) && $_GET['annee'] == $annee['annee']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($annee['annee']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary mt-2 w-100">Appliquer les filtres</button>
                            </div>
                        </div>
                    </form>

                    <!-- 🔹 Table des absences -->
                    <?php if (!empty($absences)) : ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>CNE</th>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Module</th>
                                        <th>Filière</th>
                                        <th>Groupe</th>
                                        <th>Année</th>
                                        <th>Date</th>
                                        <th>Heure</th>
                                        <th>Type</th>
                                        <th>Motif</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($absences as $absence) : ?>
                                        <tr>
                                            <td><?= htmlspecialchars($absence['cne']) ?></td>
                                            <td><?= htmlspecialchars($absence['nom']) ?></td>
                                            <td><?= htmlspecialchars($absence['prenom']) ?></td>
                                            <td><?= htmlspecialchars($absence['nom_module']) ?></td>
                                            <td><?= htmlspecialchars($absence['filiere']) ?></td>
                                            <td><?= htmlspecialchars($absence['groupe']) ?></td>
                                            <td><?= htmlspecialchars($absence['annee']) ?></td>
                                            <td><?= htmlspecialchars($absence['date_absence']) ?></td>
                                            <td><?= htmlspecialchars($absence['crn_horaire']) ?></td>
                                            <td>
                                                <?php if ($absence['type_absence'] == 'justifiée') : ?>
                                                    <span class="badge bg-success">Justifiée</span>
                                                <?php else : ?>
                                                    <span class="badge bg-danger">Non justifiée</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($absence['motif_justification'] ?: 'N/A') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="alert alert-warning text-center">
                            Aucune absence trouvée.
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php include 'includes/footer.php'; ?>