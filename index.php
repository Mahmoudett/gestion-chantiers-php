<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Bienvenue sur Chantier Management</h1>
        <p class="col-md-8 fs-4">Gérez efficacement vos chantiers et leurs rapports photo.</p>
        <a href="chantiers/list.php" class="btn btn-primary btn-lg">Voir les chantiers</a>
        <a href="rapports/list.php" class="btn btn-success btn-lg">Voir les rapports</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>