<?php
require_once("../config/database.php");

$error = "";

// Traitement de la soumission du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validation
    if (empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        // Rechercher l'utilisateur correspondant à l'adresse email saisie
        $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Authentifier l'utilisateur si le mot de passe correspond au hash en BDD
        if ($user && password_verify($password, $user["mot_de_passe"])) {
            $_SESSION["user_id"] = $user["id"];
            header("Location: ../index.php");
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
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
    <div class="col-md-5 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">🔐 Connexion</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo esc($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? esc($_POST['email']) : ''; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">🔑 Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Se connecter</button>
                </form>

                <div class="text-center">
                    <p class="text-muted">Pas de compte ? <a href="register.php" class="text-decoration-none">S'inscrire ici</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
