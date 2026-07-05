<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

$message = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");

    if (empty($titre) || empty($contenu)) {
        $message = "⚠️ Tous les champs sont obligatoires.";
    } else {
        try {
            // Insérer la nouvelle publication liée à l'étudiant connecté
            $stmt = $pdo->prepare("INSERT INTO publications (etudiant_id, titre, contenu, date_creation) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$_SESSION["user_id"], $titre, $contenu]);

            $message = "✅ Publication ajoutée avec succès !";
            echo "<script>setTimeout(function() { window.location.href = 'posts.php'; }, 2000);</script>";
        } catch (PDOException $e) {
            $message = "❌ Erreur lors de la création.";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="card-title mb-4"><i class="bi bi-plus-circle me-2 text-primary"></i>Créer une publication</h2>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo strpos($message, '✅') !== false ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre de la publication</label>
                        <input type="text" class="form-control" id="titre" name="titre" 
                               value="<?php echo isset($_POST['titre']) ? esc($_POST['titre']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="contenu" class="form-label">Contenu</label>
                        <textarea name="contenu" id="contenu" class="form-control" rows="8" required><?php echo isset($_POST['contenu']) ? esc($_POST['contenu']) : ''; ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg d-inline-flex align-items-center"><i class="bi bi-send-fill me-2"></i> Publier</button>
                        <a href="posts.php" class="btn btn-secondary btn-lg d-inline-flex align-items-center">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
