<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Gestion photo
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $uploadDir = '../uploads/photos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photo);
    }

    $sql = "INSERT INTO chantiers (nom, lieu, date_debut, date_fin, budget, statut, description, photo_principale) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom'], $_POST['lieu'], $_POST['date_debut'],
        $_POST['date_fin'] ?: null, $_POST['budget'], $_POST['statut'],
        $_POST['description'], $photo
    ]);
    header('Location: list.php');
    exit;
}
?>

<h2>Ajouter un chantier</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nom du chantier *</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Lieu *</label>
            <input type="text" name="lieu" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Date début *</label>
            <input type="date" name="date_debut" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Budget (DH)</label>
            <input type="number" step="0.01" name="budget" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-control">
                <option value="en_attente">En attente</option>
                <option value="en_cours">En cours</option>
                <option value="termine">Terminé</option>
                <option value="annule">Annulé</option>
            </select>
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Photo principale</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="list.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>