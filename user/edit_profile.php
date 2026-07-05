<?php
require_once "../config/database.php";
require_once "../includes/auth_check.php";

$error = "";
$success = "";

// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM etudiants WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Utilisateur non trouvé.");
}

// Traitement de la modification du profil
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");

    // Validation
    if (empty($nom) || empty($prenom) || empty($email)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'email est invalide.";
    } else {
        // Vérifier si l'adresse email est déjà prise par un autre compte étudiant
        $check = $pdo->prepare("SELECT id FROM etudiants WHERE email = ? AND id != ?");
        $check->execute([$email, $_SESSION["user_id"]]);

        if ($check->rowCount() > 0) {
            $error = "Cet email est déjà utilisé par un autre utilisateur.";
        } else {
            try {
                // Mettre à jour les informations personnelles en base de données
                $update = $pdo->prepare("UPDATE etudiants SET nom = ?, prenom = ?, email = ? WHERE id = ?");
                $update->execute([$nom, $prenom, $email, $_SESSION["user_id"]]);

                $success = "Profil mis à jour avec succès !";
                
                // Actualiser les données locales de l'utilisateur pour l'affichage
                $stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM etudiants WHERE id = ?");
                $stmt->execute([$_SESSION["user_id"]]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $error = "Erreur lors de la mise à jour du profil.";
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
                <h2 class="card-title mb-4"><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier mon profil</h2>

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
                                   value="<?php echo esc($user['nom']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                   value="<?php echo esc($user['prenom']); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo esc($user['email']); ?>" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center"><i class="bi bi-floppy me-2"></i> Enregistrer</button>
                        <a href="dashboard.php" class="btn btn-secondary d-inline-flex align-items-center">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
