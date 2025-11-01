<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require 'db.php';
require 'includes/header.php';

// Statistiques
$stmt = $pdo->query("SELECT COUNT(*) AS total_absences FROM absence");
$totalAbsences = $stmt->fetch(PDO::FETCH_ASSOC)['total_absences'];

$stmt = $pdo->query("SELECT COUNT(*) AS absences_justifiees FROM absence WHERE type_absence = 'justifiée'");
$absencesJustifiees = $stmt->fetch(PDO::FETCH_ASSOC)['absences_justifiees'];

$stmt = $pdo->query("SELECT COUNT(*) AS absences_non_justifiees FROM absence WHERE type_absence = 'non justifiée'");
$absencesNonJustifiees = $stmt->fetch(PDO::FETCH_ASSOC)['absences_non_justifiees'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistiques des Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <h2 class="text-center mb-5 text-primary">📊 Statistiques des Absences</h2>

    <div class="row justify-content-center g-4">
        <!-- Total des absences -->
        <div class="col-md-4">
            <div class="card card-custom text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Total des Absences</h5>
                    <p class="stat-number text-primary"><?= $totalAbsences ?></p>
                </div>
            </div>
        </div>

        <!-- Absences justifiées -->
        <div class="col-md-4">
            <div class="card card-custom text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title text-success">Absences Justifiées</h5>
                    <p class="stat-number text-success"><?= $absencesJustifiees ?></p>
                </div>
            </div>
        </div>

        <!-- Absences non justifiées -->
        <div class="col-md-4">
            <div class="card card-custom text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title text-danger">Absences Non Justifiées</h5>
                    <p class="stat-number text-danger"><?= $absencesNonJustifiees ?></p>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'includes/footer.php'; ?>
