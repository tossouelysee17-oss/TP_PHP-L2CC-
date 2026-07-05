<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

if (!isset($_GET["id"])) {
    die("Publication introuvable.");
}

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM publications WHERE id = ? AND etudiant_id = ?");

$stmt->execute([$id, $_SESSION["user_id"]]);

$publication = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$publication) {
    die("Accès interdit.");
}

$delete = $pdo->prepare("DELETE FROM publications WHERE id = ?");

$delete->execute([$id]);

header("Location: posts.php");
exit;
?>