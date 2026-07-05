<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST["old_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validation
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (strlen($new_password) < 6) {
        $error = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Les nouveaux mots de passe ne correspondent pas.";
    } else {
        // Récupérer le mot de passe actuel
        $stmt = $pdo->prepare("SELECT mot_de_passe FROM etudiants WHERE id = ?");
        $stmt->execute([$_SESSION["user_id"]]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier l'ancien mot de passe
        if (!password_verify($old_password, $user["mot_de_passe"])) {
            $error = "L'ancien mot de passe est incorrect.";
        } else {
            try {
                // Hasher et mettre à jour
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $pdo->prepare("UPDATE etudiants SET mot_de_passe = ? WHERE id = ?");
                $update->execute([$hashed, $_SESSION["user_id"]]);

                $success = "Mot de passe changé avec succès !";
            } catch (PDOException $e) {
                $error = "Erreur lors du changement de mot de passe.";
            }
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="card-title mb-4"><i class="bi bi-shield-lock me-2 text-primary"></i>Changer mon mot de passe</h2>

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

                <form method="POST">
                    <div class="mb-3">
                        <label for="old_password" class="form-label">Ancien mot de passe</label>
                        <input type="password" class="form-control" id="old_password" name="old_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" 
                               minlength="6" required>
                        <small class="text-muted">Minimum 6 caractères</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirmer nouveau mot de passe</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               minlength="6" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center"><i class="bi bi-key me-2"></i> Changer le mot de passe</button>
                        <a href="dashboard.php" class="btn btn-secondary d-inline-flex align-items-center">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
