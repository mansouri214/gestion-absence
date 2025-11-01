<?php
require 'db.php';

$search = isset($_POST['search']) ? trim($_POST['search']) : "";

$sql = "
    SELECT a.id, e.cne, e.nom, e.prenom, m.nom_module, p.nom AS nom_prof, p.prenom AS prenom_prof, 
           a.date_absence, a.crn_horaire, a.type_absence, a.motif_justification, a.statut_justification
    FROM absence a
    INNER JOIN etudiant e ON a.id_etudiant = e.id
    INNER JOIN module m ON a.module_id = m.id
    INNER JOIN professeur p ON a.professeur_id = p.id
    WHERE e.nom LIKE :search OR e.prenom LIKE :search
    ORDER BY a.date_absence DESC
";

$query = $pdo->prepare($sql);
$query->execute(['search' => "%$search%"]);
$absences = $query->fetchAll(PDO::FETCH_ASSOC);

if (count($absences) > 0) {
    foreach ($absences as $absence) {
        $isDisabled = in_array(strtolower($absence['statut_justification']), ['validé', 'refusé']);
        ?>
        <tr>
            <td><?= htmlspecialchars($absence['cne']) ?></td>
            <td><?= htmlspecialchars($absence['nom']) ?></td>
            <td><?= htmlspecialchars($absence['prenom']) ?></td>
            <td><?= htmlspecialchars($absence['nom_module']) ?></td>
            <td><?= htmlspecialchars($absence['nom_prof']) . ' ' . htmlspecialchars($absence['prenom_prof']) ?></td>
            <td><?= htmlspecialchars($absence['date_absence']) ?></td>
            <td><?= htmlspecialchars($absence['crn_horaire']) ?></td>
            <td><?= htmlspecialchars($absence['type_absence']) ?></td>
            <td>
                <input type="text" id="motif_<?= $absence['id'] ?>" value="<?= htmlspecialchars($absence['motif_justification']) ?>" class="form-control" disabled>
                <button type="button" class="btn btn-warning btn-sm mt-1 modifier-btn" data-id="<?= $absence['id'] ?>" id="modifier_<?= $absence['id'] ?>">Modifier</button>
                <button type="button" class="btn btn-success btn-sm mt-1 enregistrer-btn" data-id="<?= $absence['id'] ?>" id="enregistrer_<?= $absence['id'] ?>" style="display:none;">Enregistrer</button>
            </td>
            <td>
                <?php if ($absence['type_absence'] == "Justifiée") : ?>

                    <!-- Affichage badge de statut s’il existe -->
                    <?php if ($absence['statut_justification'] == 'validé') : ?>
                        <span class="badge bg-success">✔ Validé</span>
                    <?php elseif ($absence['statut_justification'] == 'refusé') : ?>
                        <span class="badge bg-danger">❌ Refusé</span>
                    <?php endif; ?>

                    <!-- Si pas encore traité, afficher boutons -->
                    <?php if (!$isDisabled) : ?>
                        <button class="btn btn-outline-success btn-sm valider-absence" data-id="<?= $absence['id'] ?>">✅</button>
                        <button class="btn btn-outline-danger btn-sm rejeter-absence" data-id="<?= $absence['id'] ?>">❌</button>
                    <?php endif; ?>

                <?php elseif (!empty($absence['motif_justification'])) : ?>
                    <button class="btn btn-outline-success btn-sm valider-absence" data-id="<?= $absence['id'] ?>">✅</button>
                    <button class="btn btn-outline-danger btn-sm rejeter-absence" data-id="<?= $absence['id'] ?>">❌</button>
                <?php else : ?>
                    <span class="text-danger">Non justifiée</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="10" class="text-center text-danger">Aucune absence trouvée</td></tr>';
}
?>
