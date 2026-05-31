<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$chantiers = $pdo->query("SELECT * FROM chantiers ORDER BY date_debut DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des chantiers</h2>
    <a href="add.php" class="btn btn-success">+ Nouveau chantier</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Nom</th><th>Lieu</th><th>Dates</th><th>Budget</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($chantiers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['lieu']) ?></td>
                <td><?= $c['date_debut'] ?> → <?= $c['date_fin'] ?? '...' ?></td>
                <td><?= number_format($c['budget'], 2) ?> DH</td>
                <td>
                    <?php
                    $badge = '';
                    if($c['statut'] == 'en_cours') $badge = 'warning';
                    elseif($c['statut'] == 'termine') $badge = 'success';
                    elseif($c['statut'] == 'annule') $badge = 'danger';
                    else $badge = 'secondary';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= $c['statut'] ?></span>
                </td>
                <td>
                    <a href="details.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-info">Voir</a>
                    <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>