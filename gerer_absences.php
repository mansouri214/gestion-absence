<?php
session_start();
require 'db.php';
require 'includes/header.php';

// Vérifier si l'utilisateur est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 🔹 Suppression de toutes les absences
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_all_absences'])) {
    $deleteAllQuery = $pdo->prepare("DELETE FROM absence");
    $deleteAllQuery->execute();
    header("Location: gerer_absences.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gérer les absences</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .table th {
      background-color: #0d6efd;
      color: white;
    }
    .badge-action {
      cursor: pointer;
    }
    .card-header h4 {
      margin: 0;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
      <h4>Gérer les absences</h4>
      <form method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer toutes les absences ?');">
        <button type="submit" name="delete_all_absences" class="btn btn-danger btn-sm">
          <i class="bi bi-trash3-fill"></i> Supprimer toutes
        </button>
      </form>
    </div>
    <div class="card-body">

      <div class="mb-3">
        <input type="text" id="search" class="form-control" placeholder="🔎 Rechercher un étudiant par nom ou prénom">
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead>
            <tr>
              <th>CNE</th>
              <th>Nom</th>
              <th>Prénom</th>
              <th>Module</th>
              <th>Professeur</th>
              <th>Date</th>
              <th>Heure</th>
              <th>Type</th>
              <th>Motif</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="absence-list">
            <?php include 'rechercher_absences.php'; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS + Icons -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- AJAX Search + Events JS (inchangé) -->
<script>
$(document).ready(function() {
    $("#search").on("keyup", function() {
        var search = $(this).val();
        $.post("rechercher_absences.php", {search: search}, function(data) {
            $("#absence-list").html(data);
            attacherEvenements();
        });
    });

    function attacherEvenements() {
        $(".modifier-btn").click(function() {
            var id = $(this).data("id");
            $("#motif_" + id).prop("disabled", false);
            $("#modifier_" + id).hide();
            $("#enregistrer_" + id).show();
        });

        $(".enregistrer-btn").click(function() {
            var id = $(this).data("id");
            var motif = $("#motif_" + id).val();
            $.post("modifier_absence.php", {absence_id: id, motif_justification: motif}, function() {
                $("#motif_" + id).prop("disabled", true);
                $("#modifier_" + id).show();
                $("#enregistrer_" + id).hide();
            });
        });

        $(".valider-absence").click(function() {
            var id = $(this).data("id");
            $.post("valider_absence.php", {absence_id: id, action: "valider"}, function(resp) {
                alert(resp);
                location.reload();
            });
        });

        $(".rejeter-absence").click(function() {
            var id = $(this).data("id");
            $.post("valider_absence.php", {absence_id: id, action: "rejeter"}, function(resp) {
                alert(resp);
                location.reload();
            });
        });
    }

    attacherEvenements();
});
</script>

</body>
</html>





















<?php include 'includes/footer.php'; ?>