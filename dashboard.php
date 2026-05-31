<?php
require_once 'config/database.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Statistiques
$totalChantiers = $pdo->query("SELECT COUNT(*) FROM chantiers")->fetchColumn();
$chantiersEncours = $pdo->query("SELECT COUNT(*) FROM chantiers WHERE statut = 'en_cours'")->fetchColumn();
$totalRapports = $pdo->query("SELECT COUNT(*) FROM rapports")->fetchColumn();
$budgetTotal = $pdo->query("SELECT SUM(budget) FROM chantiers")->fetchColumn();
?>

<h2 class="mb-4">Tableau de bord</h2>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Chantiers</h5>
                <p class="card-text fs-1"><?= $totalChantiers ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">En cours</h5>
                <p class="card-text fs-1"><?= $chantiersEncours ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Rapports</h5>
                <p class="card-text fs-1"><?= $totalRapports ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Budget total</h5>
                <p class="card-text fs-1"><?= number_format($budgetTotal, 0, ',', ' ') ?> DH</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>