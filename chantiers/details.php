<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM chantiers WHERE id = ?");
$stmt->execute([$id]);
$chantier = $stmt->fetch();

if (!$chantier) {
    header('Location: list.php');
    exit;
}

$rapports = $pdo->prepare("SELECT * FROM rapports WHERE chantier_id = ? ORDER BY date_rapport DESC");
$rapports->execute([$id]);
?>

<h2>Détails du chantier</h2>

<div class="card mb-4">
    <div class="card-body">
        <h3><?= htmlspecialchars($chantier['nom']) ?></h3>
        <div class="row mt-3">
            <div class="col-md-6">
                <p><strong>📍 Lieu :</strong> <?= htmlspecialchars($chantier['lieu']) ?></p>
                <p><strong>📅 Période :</strong> <?= $chantier['date_debut'] ?> → <?= $chantier['date_fin'] ?? 'En cours' ?></p>
                <p><strong>💰 Budget :</strong> <?= number_format($chantier['budget'], 2) ?> DH</p>
                <p><strong>⚙️ Statut :</strong> <span class="badge bg-info"><?= $chantier['statut'] ?></span></p>
            </div>
            <div class="col-md-6">
                <?php if($chantier['photo_principale']): ?>
                    <img src="../uploads/photos/<?= $chantier['photo_principale'] ?>" class="img-fluid rounded" width="250">
                <?php endif; ?>
            </div>
        </div>
        <p><strong>📝 Description :</strong><br><?= nl2br(htmlspecialchars($chantier['description'])) ?></p>
    </div>
</div>

<h3 class="mb-3">📸 Rapports associés</h3>
<a href="../rapports/add.php?chantier_id=<?= $id ?>" class="btn btn-primary mb-3">+ Ajouter un rapport</a>

<div class="row">
    <?php foreach($rapports as $r): ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <?php if($r['fichier_photo']): ?>
                <img src="../uploads/photos/<?= $r['fichier_photo'] ?>" class="card-img-top" style="height:200px; object-fit:cover;">
            <?php endif; ?>
            <div class="card-body">
                <h5><?= htmlspecialchars($r['titre']) ?></h5>
                <p><?= htmlspecialchars($r['description']) ?></p>
                <small class="text-muted">Date : <?= $r['date_rapport'] ?></small>
                <br>
                <a href="../rapports/delete.php?id=<?= $r['id'] ?>&chantier_id=<?= $id ?>" class="btn btn-sm btn-danger mt-2" onclick="return confirm('Supprimer ce rapport ?')">Supprimer</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>