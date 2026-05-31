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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photo = $chantier['photo_principale'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $uploadDir = '../uploads/photos/';
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photo);
    }

    $sql = "UPDATE chantiers SET nom=?, lieu=?, date_debut=?, date_fin=?, budget=?, statut=?, description=?, photo_principale=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom'], $_POST['lieu'], $_POST['date_debut'],
        $_POST['date_fin'] ?: null, $_POST['budget'], $_POST['statut'],
        $_POST['description'], $photo, $id
    ]);
    header('Location: list.php');
    exit;
}
?>

<h2>Modifier le chantier</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($chantier['nom']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Lieu</label>
            <input type="text" name="lieu" class="form-control" value="<?= htmlspecialchars($chantier['lieu']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Date début</label>
            <input type="date" name="date_debut" class="form-control" value="<?= $chantier['date_debut'] ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control" value="<?= $chantier['date_fin'] ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Budget</label>
            <input type="number" step="0.01" name="budget" class="form-control" value="<?= $chantier['budget'] ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-control">
                <option value="en_attente" <?= $chantier['statut'] == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                <option value="en_cours" <?= $chantier['statut'] == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                <option value="termine" <?= $chantier['statut'] == 'termine' ? 'selected' : '' ?>>Terminé</option>
                <option value="annule" <?= $chantier['statut'] == 'annule' ? 'selected' : '' ?>>Annulé</option>
            </select>
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($chantier['description']) ?></textarea>
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Nouvelle photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>
        <?php if($chantier['photo_principale']): ?>
        <div class="col-12 mb-3">
            <img src="../uploads/photos/<?= $chantier['photo_principale'] ?>" width="150" class="img-thumbnail">
        </div>
        <?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="list.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>