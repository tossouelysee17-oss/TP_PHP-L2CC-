<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

// Vérifier la présence de l'identifiant de la publication
if (!isset($_GET["id"])) {
    die("Publication introuvable.");
}

$id = $_GET["id"];

// Récupérer la publication uniquement si elle appartient à l'étudiant connecté
$stmt = $pdo->prepare("SELECT * FROM publications WHERE id = ? AND etudiant_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);

$publication = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$publication) {
    die("Accès interdit.");
}

$message = "";

// Traitement de la modification lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");

    if (empty($titre) || empty($contenu)) {
        $message = "⚠️ Tous les champs sont obligatoires.";
    } else {

        // Mettre à jour les informations en base de données
        $update = $pdo->prepare("UPDATE publications SET titre = ?, contenu = ? WHERE id = ?");

        $update->execute([$titre, $contenu, $id]);

        $message = "✅ Publication modifiée avec succès !";

        echo "<script>setTimeout(function() { window.location.href = 'posts.php'; }, 2000);</script>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="card-title mb-4"><i class="bi bi-pencil me-2 text-primary"></i>Modifier la publication</h2>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo strpos($message, '✅') !== false ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text"
                               class="form-control"
                               id="titre"
                               name="titre"
                               value="<?php echo esc($publication["titre"]); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="contenu" class="form-label">Contenu</label>
                        <textarea class="form-control" id="contenu" name="contenu" rows="8" required><?php echo esc($publication["contenu"]); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg d-inline-flex align-items-center"><i class="bi bi-floppy-fill me-2"></i> Modifier</button>
                        <a href="posts.php" class="btn btn-secondary btn-lg d-inline-flex align-items-center">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
