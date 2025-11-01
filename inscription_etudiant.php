<?php
session_start();
require 'db.php';

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Récupérer les filières et groupes
$filiereStmt = $pdo->query("SELECT * FROM filiere ORDER BY nom");
$filieres = $filiereStmt->fetchAll(PDO::FETCH_ASSOC);

$groupeStmt = $pdo->query("SELECT * FROM groupe ORDER BY nom");
$groupes = $groupeStmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cin = htmlspecialchars(trim($_POST['cin']));
    $cne = htmlspecialchars(trim($_POST['cne']));
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $date_naissance = $_POST['date_naissance'];
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $lieu_naissance = htmlspecialchars(trim($_POST['lieu_naissance']));
    $telephone = htmlspecialchars(trim($_POST['telephone']));
    $email = htmlspecialchars(trim($_POST['email']));
    $filiere_id = intval($_POST['filiere']);
    $groupe_id = intval($_POST['groupe']);
    $annee = intval($_POST['annee']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérification d'unicité (CIN, CNE, email, téléphone)
    $checkStmt = $pdo->prepare("SELECT * FROM etudiant WHERE cin = ? OR cne = ? OR email = ? OR telephone = ?");
    $checkStmt->execute([$cin, $cne, $email, $telephone]);
    $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $message = "Erreur : CIN, CNE, email ou téléphone déjà utilisé.";
    } else {
        try {
            $pdo->beginTransaction();

            // Insérer dans utilisateur
            $stmt = $pdo->prepare("INSERT INTO utilisateur (login, password, type) VALUES (?, ?, 'etudiant')");
            $stmt->execute([$email, $password]);
            $id_user = $pdo->lastInsertId();

            // Insérer dans etudiant
            $stmt = $pdo->prepare("INSERT INTO etudiant (id_user, cin, cne, nom, prenom, date_naissance, adresse, lieu_naissance, telephone, email, filiere, groupe, annee) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_user, $cin, $cne, $nom, $prenom, $date_naissance, $adresse, $lieu_naissance, $telephone, $email, $filiere_id, $groupe_id, $annee]);

            $pdo->commit();
            $message = "Étudiant inscrit avec succès !";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    }
    $password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    $message = "Les mots de passe ne correspondent pas.";
} elseif (strlen($password) < 6) { 
    $message = "Le mot de passe doit contenir au moins 6 caractères.";
} else {
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Ensuite, utilise $password_hashed dans l'insertion SQL
}

}

?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center text-primary fw-bold mb-4">
        <i class="bi bi-person-plus"></i> Inscription d'un étudiant
    </h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php endif; ?>

    <div class="card shadow p-4">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-credit-card-2-front"></i> CIN</label>
                    <input type="text" name="cin" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-hash"></i> CNE</label>
                    <input type="text" name="cne" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label"><i class="bi bi-key"></i> Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label"><i class="bi bi-key"></i> Confirmer le mot de passe</label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>
</div>

                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-telephone"></i> Téléphone</label>
                    <input type="text" name="telephone" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-person"></i> Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="bi bi-person"></i> Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="bi bi-house"></i> Adresse</label>
                <input type="text" name="adresse" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="bi bi-geo-alt"></i> Lieu de naissance</label>
                <input type="text" name="lieu_naissance" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="bi bi-calendar"></i> Date de naissance</label>
                <input type="date" name="date_naissance" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-journal"></i> Filière</label>
                    <select name="filiere" class="form-select" required>
                        <option value="">Sélectionner une filière</option>
                        <?php foreach ($filieres as $filiere): ?>
                            <option value="<?= $filiere['id'] ?>"><?= htmlspecialchars($filiere['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-people"></i> Groupe</label>
                    <select name="groupe" class="form-select" required>
                        <option value="">Sélectionner un groupe</option>
                        <?php foreach ($groupes as $groupe): ?>
                            <option value="<?= $groupe['id'] ?>"><?= htmlspecialchars($groupe['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-calendar"></i> Année</label>
                    <input type="number" name="annee" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">
                <i class="bi bi-check-lg"></i> Inscrire
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
