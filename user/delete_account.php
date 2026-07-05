<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"] ?? "";
    $confirm_delete = $_POST["confirm_delete"] ?? "";

    // Validation
    if (empty($password)) {
        $error = "Le mot de passe est obligatoire.";
    } elseif ($confirm_delete !== "OUI") {
        $error = "Vous devez confirmer la suppression en tapant OUI.";
    } else {
        // Récupérer le mot de passe actuel
        $stmt = $pdo->prepare("SELECT mot_de_passe FROM etudiants WHERE id = ?");
        $stmt->execute([$_SESSION["user_id"]]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier le mot de passe
        if (!password_verify($password, $user["mot_de_passe"])) {
            $error = "Le mot de passe est incorrect.";
        } else {
            try {
                // Début de transaction
                $pdo->beginTransaction();

                // Supprimer d'abord les publications
                $delete_posts = $pdo->prepare("DELETE FROM publications WHERE etudiant_id = ?");
                $delete_posts->execute([$_SESSION["user_id"]]);

                // Supprimer le compte
                $delete_user = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
                $delete_user->execute([$_SESSION["user_id"]]);

                // Valider la transaction
                $pdo->commit();

                // Détruire la session
                session_destroy();

                $success = "Compte supprimé avec succès. Redirection en cours...";
                header("refresh:2;url=../auth/login.php");
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "Erreur lors de la suppression du compte.";
            }
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-body p-4">
                <h2 class="card-title text-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i>Supprimer mon compte</h2>
                
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Attention !</strong> Cette action est irréversible. Tous vos données et publications seront supprimés définitivement.
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo esc($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo esc($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" onsubmit="return confirm('Êtes-vous vraiment sûr ?');">
                    <div class="mb-3">
                        <label for="password" class="form-label">Entrez votre mot de passe pour confirmer</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_delete" class="form-label">Tapez <strong>OUI</strong> pour confirmer la suppression</label>
                        <input type="text" class="form-control" id="confirm_delete" name="confirm_delete" 
                               placeholder="OUI" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger d-inline-flex align-items-center"><i class="bi bi-trash3-fill me-2"></i> Supprimer définitivement</button>
                        <a href="dashboard.php" class="btn btn-secondary d-inline-flex align-items-center">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
