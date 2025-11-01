<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';
require 'includes/header.php';

// Récupérer les infos de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Sécuriser l'affichage
$login = htmlspecialchars($user['login']);
$type = htmlspecialchars($user['type']);

// Récupérer les notifications non lues pour admin et professeur
$notifications = [];
if ($type === 'admin' || $type === 'professeur') {
    $notificationsQuery = $pdo->prepare("SELECT * FROM notification WHERE statut = 'non_lu' ORDER BY date_notification DESC");
    $notificationsQuery->execute();
    $notifications = $notificationsQuery->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .list-group-item {
            border: none;
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
        }
        .list-group-item:hover {
            background-color: #f1f5f9;
        }
        .btn-custom {
            background-color: #4f46e5;
            color: white;
            border-radius: 25px;
            padding: 10px 20px;
            transition: background-color 0.3s;
        }
        .btn-custom:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card shadow-lg p-5 bg-white">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2"><i class="bi bi-person-circle me-2"></i>Bienvenue, <?= $login ?> !</h2>
                <p class="text-muted">Tableau de bord <span class="text-primary"><?= ucfirst($type) ?></span></p>
            </div>
            <hr>

            <!-- Notifications pour admin et professeur -->
            <?php if ($type === 'admin' || $type === 'professeur'): ?>
                <div class="mt-4">
                    <h4 class="mb-3"><i class="bi bi-bell-fill text-warning me-2"></i>Notifications</h4>
                    <ul class="list-group">
                        <?php if (!empty($notifications)) : ?>
                            <?php foreach ($notifications as $notif) : ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($notif['message']) ?>
                                    <a href="marquer_lu.php?id=<?= $notif['id'] ?>" class="btn btn-sm btn-success rounded-pill">Marquer comme lu</a>
                                </li>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <li class="list-group-item text-center text-muted">Aucune nouvelle notification</li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Liens du tableau de bord selon le type d'utilisateur -->
            <div class="mt-5">
                <h4 class="mb-3"><i class="bi bi-grid-fill text-primary me-2"></i>Navigation</h4>
                <div class="list-group">
                    <?php if ($type === 'admin'): ?>
                        <a href="utilisateurs.php" class="list-group-item list-group-item-action"><i class="bi bi-people-fill me-2"></i>Gérer les utilisateurs</a>
                        <a href="assigner_module.php" class="list-group-item list-group-item-action"><i class="bi bi-bookmark-check-fill me-2"></i>Assigner les modules</a>
                        <a href="gerer_absences.php" class="list-group-item list-group-item-action"><i class="bi bi-calendar-check-fill me-2"></i>Gérer les absences</a>
                        <a href="statistiques.php" class="list-group-item list-group-item-action"><i class="bi bi-bar-chart-fill me-2"></i>Voir les statistiques</a>
                        <a href="liste_etudiants.php" class="list-group-item list-group-item-action"><i class="bi bi-journal-text me-2"></i>Voir la liste des étudiants</a>
                        <a href="gestion_etudiants.php" class="list-group-item list-group-item-action"><i class="bi bi-person-lines-fill me-2"></i>Gérer les étudiants</a>

                    <?php elseif ($type === 'professeur'): ?>
                        <a href="marquer_absence.php" class="list-group-item list-group-item-action"><i class="bi bi-pencil-fill me-2"></i>Marquer une absence</a>
                        <a href="liste_absences.php" class="list-group-item list-group-item-action"><i class="bi bi-list-check me-2"></i>Voir les absences</a>

                    <?php elseif ($type === 'etudiant'): ?>
                        <a href="mes_absences.php" class="list-group-item list-group-item-action"><i class="bi bi-eye-fill me-2"></i>Consulter mes absences</a>

                    <?php else: ?>
                        <div class="alert alert-danger text-center">Rôle inconnu.</div>
                        <?php session_destroy(); header("Location: login.php"); exit(); ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-5 text-center">
                <a href="logout.php" class="btn btn-custom"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'includes/footer.php'; ?>
