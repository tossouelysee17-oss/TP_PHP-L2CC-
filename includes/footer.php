    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">
        <div class="container-lg">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="footer-brand d-flex align-items-center mb-3">
                        <i class="bi bi-mortarboard-fill me-2 brand-logo-gradient"></i>
                        <span>Espace Étudiants</span>
                    </h5>
                    <p class="small text-muted-custom">Une plateforme moderne conçue pour le partage de ressources académiques et de publications entre étudiants.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase mb-3 text-spacing-wide">Liens rapides</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li>
                            <a href="<?php echo isset($_SESSION['user_id']) ? '../index.php' : '../auth/login.php'; ?>" class="footer-link d-inline-flex align-items-center">
                                <i class="bi bi-chevron-right me-1 small"></i> Accueil
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo isset($_SESSION['user_id']) ? '../posts/posts.php' : '../auth/login.php'; ?>" class="footer-link d-inline-flex align-items-center">
                                <i class="bi bi-chevron-right me-1 small"></i> Publications
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase mb-3 text-spacing-wide">À propos</h6>
                    <p class="small text-muted-custom mb-0">Créé pour faciliter le partage académique et simplifier les échanges universitaires.</p>
                </div>
            </div>
            <hr class="footer-divider my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="small text-muted-custom mb-0">&copy; <?php echo date('Y'); ?> Espace Étudiants. Tous droits réservés.</p>
                <div class="d-flex gap-3 social-links">
                    <a href="#" class="social-link" aria-label="Github"><i class="bi bi-github"></i></a>
                    <a href="#" class="social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
