<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$rapports = $pdo->query("SELECT r.*, c.nom as chantier_nom FROM rapports r JOIN chantiers c ON r.chantier_id = c.id ORDER BY r.date_rapport DESC")->fetchAll();
?>

<h2>Liste des rapports</h2>

<div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Chantier</th><th>Titre</th><th>Date rapport</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rapports as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['chantier_nom']) ?></td>
                <td><?= htmlspecialchars($r['titre']) ?></td>
                <td><?= $r['date_rapport'] ?></td>
                <td>
                    <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>