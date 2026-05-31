<?php
require_once '../config/database.php';
$id = $_GET['id'];
$chantier_id = $_GET['chantier_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM rapports WHERE id = ?");
$stmt->execute([$id]);

if($chantier_id) {
    header("Location: ../chantiers/details.php?id=$chantier_id");
} else {
    header("Location: list.php");
}
?>