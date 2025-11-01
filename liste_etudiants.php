<?php
session_start();
require 'db.php';

// Vérification admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Récupérer les étudiants
$stmt = $pdo->query("
    SELECT e.id, e.cin, e.cne, e.nom, e.prenom, e.email, e.telephone, 
           f.nom AS filiere, g.nom AS groupe, e.annee
    FROM etudiant e
    LEFT JOIN filiere f ON e.filiere = f.id
    LEFT JOIN groupe g ON e.groupe = g.id
    ORDER BY e.nom ASC
");
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des Étudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-action {
            margin: 0 2px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="text-center text-primary mb-5 fw-bold">
        <i class="bi bi-people-fill"></i> Gestion des Étudiants
    </h2>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>CIN</th>
                        <th>CNE</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Filière</th>
                        <th>Groupe</th>
                        <th>Année</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><?= htmlspecialchars($etudiant['cin']) ?></td>
                            <td><?= htmlspecialchars($etudiant['cne']) ?></td>
                            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['email']) ?></td>
                            <td><?= htmlspecialchars($etudiant['telephone']) ?></td>
                            <td><?= htmlspecialchars($etudiant['filiere']) ?></td>
                            <td><?= htmlspecialchars($etudiant['groupe']) ?></td>
                            <td><?= htmlspecialchars($etudiant['annee']) ?></td>
                            <td>
                                <a href="modifier_etudiant.php?id=<?= $etudiant['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="supprimer_etudiant.php?id=<?= $etudiant['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'includes/footer.php'; ?>
