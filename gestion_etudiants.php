<?php
session_start();
require 'db.php';
require 'includes/header.php';

// Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Récupérer les filières et groupes depuis leurs tables dédiées
$filieres = $pdo->query("SELECT id, nom FROM filiere")->fetchAll(PDO::FETCH_ASSOC);
$groupes = $pdo->query("SELECT id, nom FROM groupe")->fetchAll(PDO::FETCH_ASSOC);

// Années (tu peux les générer dynamiquement ou manuellement)
$annees = $pdo->query("SELECT DISTINCT annee FROM etudiant")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center">Gestion des Étudiants</h2>

    <!-- Formulaire de filtrage -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h4>Filtrer les étudiants</h4>
        </div>
        <div class="card-body">
            <form id="filterForm">
                <div class="row">
                    <div class="col-md-4">
                        <label for="filiere" class="form-label">Filière :</label>
                        <select id="filiere" name="filiere" class="form-select">
                            <option value="">Toutes</option>
                            <?php foreach ($filieres as $filiere): ?>
                                <option value="<?= htmlspecialchars($filiere['id']) ?>">
                                    <?= htmlspecialchars($filiere['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="groupe" class="form-label">Groupe :</label>
                        <select id="groupe" name="groupe" class="form-select">
                            <option value="">Tous</option>
                            <?php foreach ($groupes as $groupe): ?>
                                <option value="<?= htmlspecialchars($groupe['id']) ?>">
                                    <?= htmlspecialchars($groupe['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
    <label for="annee" class="form-label">Année :</label>
    <select id="annee" name="annee" class="form-select">
        <option value="">Toutes</option>
        <?php foreach ($annees as $a): ?>
            <option value="<?= htmlspecialchars($a['annee']) ?>"><?= htmlspecialchars($a['annee']) ?></option>
        <?php endforeach; ?>
    </select>
</div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-success w-100" id="filtrerBtn">Filtrer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des étudiants -->
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h4>Liste des étudiants</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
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
                <tbody id="etudiantTable">
                    <!-- Les étudiants seront affichés ici via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("filtrerBtn").addEventListener("click", function () {
    var filiere = document.getElementById("filiere").value;
    var groupe = document.getElementById("groupe").value;
    var annee = document.getElementById("annee").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "fetch_etudiants.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (this.status == 200) {
            document.getElementById("etudiantTable").innerHTML = this.responseText;
        }
    };

    xhr.send("filiere=" + encodeURIComponent(filiere) + 
             "&groupe=" + encodeURIComponent(groupe) + 
             "&annee=" + encodeURIComponent(annee));
});

window.onload = function () {
    document.getElementById("filtrerBtn").click();
};
</script>

<script>
function supprimerEtudiant(id) {
    if (confirm("Voulez-vous vraiment supprimer cet étudiant ?")) {
        window.location.href = "supprimer_etudiant.php?id=" + id;
    }
}
</script>

<?php require 'includes/footer.php'; ?>
