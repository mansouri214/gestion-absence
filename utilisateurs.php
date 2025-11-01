<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require 'db.php';
require 'includes/header.php';

// Récupérer les utilisateurs
$stmt = $pdo->query("
    SELECT utilisateur.id, utilisateur.login, utilisateur.type,
           administrateur.email AS admin_email,
           professeur.email AS prof_email,
           etudiant.email AS etud_email,
           COALESCE(administrateur.nom, professeur.nom, etudiant.nom) AS nom,
           COALESCE(administrateur.prenom, professeur.prenom, etudiant.prenom) AS prenom
    FROM utilisateur
    LEFT JOIN administrateur ON utilisateur.id = administrateur.id_user
    LEFT JOIN professeur ON utilisateur.id = professeur.id_user
    LEFT JOIN etudiant ON utilisateur.id = etudiant.id_user
    WHERE utilisateur.id != " . $_SESSION['user_id']
);
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Assigner la bonne valeur d'email
foreach ($utilisateurs as &$user) {
    $user['email'] = $user['admin_email'] ?? $user['prof_email'] ?? $user['etud_email'] ?? '';
}
unset($user);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .card-header-custom {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            text-align: center;
        }
        .btn-custom {
            border-radius: 0.5rem;
        }
        .btn-add {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
        }
        .table thead th {
            vertical-align: middle;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h3 class="mb-0">Gestion des Utilisateurs</h3>
                </div>

                <div class="card-body">

                    <div class="text-end mb-4">
                        <a href="ajouter_utilisateur.php" class="btn btn-add btn-custom">
                            + Ajouter un utilisateur
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Login</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= htmlspecialchars($user['login']) ?></td>
                                        <td><?= htmlspecialchars($user['nom']) ?></td>
                                        <td><?= htmlspecialchars($user['prenom']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <span class="badge bg-info text-dark"><?= ucfirst($user['type']) ?></span>
                                        </td>
                                        <td>
                                            <a href="modifier_utilisateur.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm btn-custom">Modifier</a>
                                            <a href="supprimer_utilisateur.php?id=<?= $user['id'] ?>" 
                                               class="btn btn-danger btn-sm btn-custom"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                                Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (empty($utilisateurs)): ?>
                        <div class="alert alert-warning text-center mt-4">
                            Aucun utilisateur trouvé.
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include 'includes/footer.php'; ?>
