<?php
session_start();
require 'db.php';
require 'includes/header.php';

// Vérifier si l'utilisateur est un étudiant
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['user_id'];

// Récupérer l'ID de l'étudiant correspondant à l'id_user
$stmtEtudiant = $pdo->prepare("SELECT id, nom, prenom FROM etudiant WHERE id_user = ?");
$stmtEtudiant->execute([$id_user]);
$etudiant = $stmtEtudiant->fetch(PDO::FETCH_ASSOC);


if (!$etudiant) {
    echo "Erreur : Étudiant non trouvé.";
    exit();
}

$etudiant_id = $etudiant['id'];

// Soumission de justification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['absence_id'], $_POST['motif_justification'])) {
    $absence_id = $_POST['absence_id'];
    $motif_justification = trim($_POST['motif_justification']);

    if (!empty($motif_justification)) {
        $updateQuery = $pdo->prepare("UPDATE absence SET motif_justification = ?, statut_justification = 'en attente' WHERE id = ? AND id_etudiant = ?");
        $updateQuery->execute([$motif_justification, $absence_id, $etudiant_id]);
        $nom_complet = $etudiant['prenom'] . ' ' . $etudiant['nom'];

        // Envoyer une notification à l'administrateur et au professeur
        $message = "L'étudiant $nom_complet a soumis une justification pour une absence.";
        $insertNotification = $pdo->prepare("INSERT INTO notification (id_etudiant, message) VALUES (?, ?)");
        $insertNotification->execute([$etudiant_id, $message]);
    }
}

// Récupérer les absences de l'étudiant
$absencesQuery = $pdo->prepare("
    SELECT a.id, a.date_absence, a.crn_horaire, a.type_absence, 
           a.motif_justification, a.statut_justification, 
           m.nom_module, p.nom AS nom_prof, p.prenom AS prenom_prof,
           (SELECT COUNT(*) FROM absence WHERE id_etudiant = ?) AS total_absences
    FROM absence a
    INNER JOIN module m ON a.module_id = m.id
    INNER JOIN professeur p ON a.professeur_id = p.id
    WHERE a.id_etudiant = ?
    ORDER BY a.date_absence DESC
");
$absencesQuery->execute([$etudiant_id, $etudiant_id]);
$absences = $absencesQuery->fetchAll(PDO::FETCH_ASSOC);
$total_absences = $absences[0]['total_absences'] ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        .badge-status {
            font-size: 0.85em;
            padding: 0.5em 0.7em;
        }
        .table thead th {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Mes Absences</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Module</th>
                            <th>Professeur</th>
                            <th>Type</th>
                            <th>Motif</th>
                            <th>Statut</th>
                            <th>Justifier</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($absences)) : ?>
                        <?php foreach ($absences as $absence) : ?>
                            <tr>
                                <td><?= htmlspecialchars($absence['date_absence']) ?></td>
                                <td><?= htmlspecialchars($absence['crn_horaire']) ?></td>
                                <td><?= htmlspecialchars($absence['nom_module']) ?></td>
                                <td><?= htmlspecialchars($absence['nom_prof'] . ' ' . $absence['prenom_prof']) ?></td>
                                <td><?= htmlspecialchars($absence['type_absence']) ?></td>
                                <td><?= $absence['motif_justification'] ? htmlspecialchars($absence['motif_justification']) : '<span class="text-muted">Aucun</span>' ?></td>
                                <td>
                                    <?php
                                        $statut = $absence['statut_justification'];
                                        if ($statut === 'en attente') {
                                            echo '<span class="badge bg-warning text-dark badge-status">En attente</span>';
                                        } elseif ($statut === 'validé') {
                                            echo '<span class="badge bg-success badge-status">Validé</span>';
                                        } elseif ($statut === 'refusé') {
                                            echo '<span class="badge bg-danger badge-status">Refusé</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary badge-status">Non soumis</span>';
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($total_absences > 2 && empty($absence['motif_justification'])) : ?>
                                        <form method="POST" class="d-flex" action="">
                                            <input type="hidden" name="absence_id" value="<?= $absence['id'] ?>">
                                            <input type="text" name="motif_justification" class="form-control form-control-sm me-2" placeholder="Motif..." required>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Envoyer</button>
                                        </form>
                                    <?php else : ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Aucune absence enregistrée</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'includes/footer.php'; ?>