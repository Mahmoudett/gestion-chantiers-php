<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

$chantier_id = $_GET['chantier_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $uploadDir = '../uploads/photos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photo);
    }

    $sql = "INSERT INTO rapports (chantier_id, titre, description, fichier_photo, date_rapport) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['chantier_id'], $_POST['titre'], $_POST['description'], $photo, $_POST['date_rapport']]);
    header("Location: ../chantiers/details.php?id=" . $_POST['chantier_id']);
    exit;
}

$chantiers = $pdo->query("SELECT id, nom FROM chantiers ORDER BY nom")->fetchAll();
?>

<h2>Ajouter un rapport</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Chantier *</label>
        <select name="chantier_id" class="form-control" required>
            <option value="">Sélectionner un chantier</option>
            <?php foreach($chantiers as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($c['id'] == $chantier_id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Titre *</label>
        <input type="text" name="titre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Photo *</label>
        <input type="file" name="photo" class="form-control" accept="image/*" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Date du rapport *</label>
        <input type="date" name="date_rapport" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Ajouter</button>
    <a href="../chantiers/list.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>