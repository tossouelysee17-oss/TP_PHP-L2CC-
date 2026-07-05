<?php
// On s'assure qu'une session est active avant de vérifier
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si l'utilisateur n'est pas connecté, on le jette immédiatement
if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"])) {
    // Redirection vers la page de connexion (on remonte d'un dossier puis auth/)
    header("Location: ../auth/login.php");
    exit;
}
?>