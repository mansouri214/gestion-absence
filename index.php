<?php include 'includes/header.php'; ?>
<div class="container mt-5">
    <div class="text-center">
        <h1 class="display-5 fw-bold mb-4">Bienvenue sur la Plateforme de Gestion des Absences</h1>
        <p class="lead mb-5">Utilisez la barre de navigation pour accéder aux différentes fonctionnalités selon votre rôle.</p>
        <img src="assets/images/assiduite.png" alt="Gestion des absences" class="img-fluid" style="max-height: 400px;">
    </div>
 <div class="row mt-5">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100 border-primary">
                <div class="card-body text-center">
                    <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Espace Étudiant</h5>
                    <p class="card-text">Consultez vos absences, soumettez vos justificatifs et suivez leur traitement.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100 border-success">
                <div class="card-body text-center">
                    <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Espace Professeur</h5>
                    <p class="card-text">Marquez les absences des étudiants et suivez les justifications.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100 border-danger">
                <div class="card-body text-center">
                    <i class="fas fa-user-shield fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Espace Administrateur</h5>
                    <p class="card-text">Gérez les utilisateurs, surveillez les absences et modérez les justifications.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
