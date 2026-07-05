
<?php
session_start();
require_once "../config/database.php";
require_once "../includes/auth_check.php";

// Récupérer les informations de l'étudiant connecté
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php include "../includes/header.php"; ?>

<div class="mb-4">
    <h1><i class="bi bi-speedometer2 me-2 text-primary"></i>Mon Tableau de bord</h1>
    <p class="text-muted-custom">Gérez vos informations personnelles et vos publications.</p>
</div>

<div class="row gy-4">
    <!-- Panneau principal : Informations personnelles -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="card-title mb-4 d-flex align-items-center">
                    <span class="me-2">👋</span> Bienvenue, <?php echo esc($user['prenom']); ?> !
                </h3>
                
                <h5 class="mb-3 mt-4 text-uppercase text-spacing-wide fs-6 text-muted-custom">Mes informations</h5>
                <div class="list-group list-group-flush border rounded overflow-hidden">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Nom</strong>
                            <div class="text-muted-custom small">Votre nom de famille enregistré</div>
                        </div>
                        <span class="badge bg-secondary-custom px-3 py-2 text-dark rounded-pill fs-7 fw-normal" style="background-color: var(--bg-tertiary); color: var(--text-primary) !important;"><?php echo esc($user['nom']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Prénom</strong>
                            <div class="text-muted-custom small">Votre prénom enregistré</div>
                        </div>
                        <span class="badge bg-secondary-custom px-3 py-2 text-dark rounded-pill fs-7 fw-normal" style="background-color: var(--bg-tertiary); color: var(--text-primary) !important;"><?php echo esc($user['prenom']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Adresse e-mail</strong>
                            <div class="text-muted-custom small">Utilisée pour vous connecter</div>
                        </div>
                        <span class="badge bg-secondary-custom px-3 py-2 text-dark rounded-pill fs-7 fw-normal" style="background-color: var(--bg-tertiary); color: var(--text-primary) !important;"><?php echo esc($user['email']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre latérale : Actions rapides -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-4"><i class="bi bi-sliders me-2 text-primary"></i>Actions rapides</h5>
                <div class="d-grid gap-2">
                    <a href="edit_profile.php" class="btn btn-primary d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-pencil-square me-2"></i> Modifier mon profil
                    </a>
                    <a href="../posts/create_post.php" class="btn btn-success d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-plus-circle me-2"></i> Créer une publication
                    </a>
                    <a href="../posts/posts.php" class="btn btn-secondary d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-journal-text me-2"></i> Voir les publications
                    </a>
                    <a href="change_password.php" class="btn btn-warning d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-shield-lock me-2"></i> Changer de mot de passe
                    </a>
                    <a href="delete_account.php" class="btn btn-danger d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-trash3 me-2"></i> Supprimer mon compte
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
