<?php
// Connexion à la base de données et vérification de la session
require_once "../config/database.php";
require_once "../includes/auth_check.php";

// Récupérer toutes les publications avec les informations des auteurs, classées par date
$stmt = $pdo->query("
    SELECT publications.*, etudiants.nom, etudiants.prenom
    FROM publications
    INNER JOIN etudiants
    ON publications.etudiant_id = etudiants.id
    ORDER BY publications.date_creation DESC
");

$publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "../includes/header.php"; ?>

<div class="mb-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
        <div>
            <h1 class="mb-1"><i class="bi bi-journal-text me-2 text-primary"></i>Toutes les publications</h1>
            <p class="text-muted-custom mb-0">Découvrez et partagez des publications avec la communauté étudiante.</p>
        </div>
        <div>
            <a href="create_post.php" class="btn btn-primary btn-lg d-inline-flex align-items-center">
                <i class="bi bi-plus-lg me-2"></i> Créer une publication
            </a>
        </div>
    </div>
</div>

<!-- Affichage si aucune publication n'est encore enregistrée -->
<?php if (count($publications) === 0): ?>
    <div class="card p-5 text-center shadow-sm">
        <div class="card-body">
            <i class="bi bi-journal-x text-muted-custom" style="font-size: 3rem;"></i>
            <h5 class="mt-3 mb-2">Aucune publication pour le moment</h5>
            <p class="text-muted-custom mb-4">Soyez le premier à ajouter une publication sur la plateforme !</p>
            <a href="create_post.php" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Créer une publication
            </a>
        </div>
    </div>
<!-- Affichage de la grille des publications existantes -->
<?php else: ?>
    <div class="row">
        <?php foreach ($publications as $publication): ?>
            <div class="col-md-6 mb-4">
                <div class="publication-card">
                    <h5 class="card-title mb-3"><?php echo esc($publication["titre"]); ?></h5>
                    
                    <p class="card-text flex-grow-1">
                        <?php echo nl2br(esc(substr($publication["contenu"], 0, 150))); ?>
                        <?php if (strlen($publication["contenu"]) > 150): ?>
                            ...
                        <?php endif; ?>
                    </p>

                    <div class="publication-meta">
                        <span class="author-badge">
                            <i class="bi bi-person me-1"></i><?php echo esc($publication["prenom"] . " " . $publication["nom"]); ?>
                        </span>
                        <span class="text-muted-custom small">
                            <i class="bi bi-calendar3 me-1"></i><?php echo date('d/m/Y H:i', strtotime($publication["date_creation"])); ?>
                        </span>
                    </div>

                    <!-- Actions de modification/suppression réservées à l'auteur de la publication -->
                    <?php if ($publication["etudiant_id"] == $_SESSION["user_id"]): ?>
                        <div class="d-flex gap-2 mt-3 pt-3 border-top" style="border-color: var(--border-color) !important;">
                            <a href="edit_post.php?id=<?php echo $publication["id"]; ?>" class="btn btn-sm btn-secondary d-inline-flex align-items-center">
                                <i class="bi bi-pencil me-1"></i> Modifier
                            </a>
                            <a href="delete_post.php?id=<?php echo $publication["id"]; ?>" 
                               class="btn btn-sm btn-danger d-inline-flex align-items-center"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ?');">
                               <i class="bi bi-trash me-1"></i> Supprimer
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
