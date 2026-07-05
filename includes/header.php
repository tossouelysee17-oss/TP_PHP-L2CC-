<?php
// S'assurer qu'une session est active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";
// database.php inclut déjà functions.php

// Récupérer les infos utilisateur si connecté
$current_user = null;
if (isset($_SESSION["user_id"])) {
    $stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM etudiants WHERE id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    $current_user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Étudiants - Plateforme Académique</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Inline script to prevent theme flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-lg">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo isset($_SESSION['user_id']) ? '../index.php' : '../auth/login.php'; ?>">
                <span class="brand-icon me-2"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="brand-text">Espace Étudiants</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php if (isset($_SESSION["user_id"]) && $current_user): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../posts/posts.php"><i class="bi bi-journal-text me-1"></i> Publications</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../posts/create_post.php"><i class="bi bi-plus-circle me-1"></i> Créer</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/dashboard.php"><i class="bi bi-person me-1"></i> Profil</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?php echo esc($current_user['prenom']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="../user/dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="../user/edit_profile.php"><i class="bi bi-pencil me-2"></i> Modifier profil</a></li>
                                <li><a class="dropdown-item" href="../user/change_password.php"><i class="bi bi-shield-lock me-2"></i> Mot de passe</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php"><i class="bi bi-person-plus me-1"></i> Inscription</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-3">
                        <button class="btn btn-theme-toggle d-flex align-items-center justify-content-center" id="themeToggleBtn" type="button" aria-label="Changer de thème">
                            <i class="bi bi-sun-fill" id="themeToggleIcon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-lg py-4">
