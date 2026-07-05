<?php
require_once("../config/database.php");

$error = "";
$success = "";

// Traitement de la soumission du formulaire d'inscription
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'email est invalide.";
    } else {
        // Vérifier si l'adresse email est déjà enregistrée
        $check = $pdo->prepare("SELECT id FROM etudiants WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Cet email est déjà utilisé.";
        } else {
            try {
                // Hasher le mot de passe pour la sécurité et enregistrer le profil
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO etudiants(nom, prenom, email, mot_de_passe, date_creation) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$nom, $prenom, $email, $hashed]);

                $success = "Inscription réussie ! Redirection en cours...";
                header("refresh:2;url=login.php");
            } catch (PDOException $e) {
                $error = "Erreur lors de l'inscription. Veuillez réessayer.";
            }
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<!-- Cercles lumineux décoratifs en arrière-plan -->
<div class="auth-bg-blobs">
    <div class="auth-blob blob-1"></div>
    <div class="auth-blob blob-2"></div>
</div>

<div class="row justify-content-center py-5 position-relative" style="z-index: 5;">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">📝 Inscription</h2>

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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" 
                                   value="<?php echo isset($_POST['nom']) ? esc($_POST['nom']) : ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                   value="<?php echo isset($_POST['prenom']) ? esc($_POST['prenom']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? esc($_POST['email']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">🔑 Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               minlength="6" required>
                        <small class="text-muted">Minimum 6 caractères</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm" class="form-label">🔑 Confirmer mot de passe</label>
                        <input type="password" class="form-control" id="confirm" name="confirm" 
                               minlength="6" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">S'inscrire</button>
                </form>

                <div class="text-center">
                    <p class="text-muted">Vous avez déjà un compte ? <a href="login.php" class="text-decoration-none">Se connecter ici</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>