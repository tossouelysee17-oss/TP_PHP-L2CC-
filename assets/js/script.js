/**
 * Scripts pour la plateforme Espace Étudiants
 * Améliorations d'UX premium, validations côté client et gestion de thème
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // Initialisation & Gestion du Mode Sombre
    // ========================================
    
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const themeToggleIcon = document.getElementById('themeToggleIcon');
    
    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.body.classList.add('dark-mode');
            if (themeToggleIcon) {
                themeToggleIcon.className = 'bi bi-sun-fill';
            }
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            document.body.classList.remove('dark-mode');
            if (themeToggleIcon) {
                themeToggleIcon.className = 'bi bi-moon-stars-fill';
            }
        }
    }

    // Récupérer le thème stocké ou le thème système préféré
    const storedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialTheme = storedTheme || (systemPrefersDark ? 'dark' : 'light');
    applyTheme(initialTheme);

    // Écouteur de clic sur le bouton de thème
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            // Animation du bouton au clic
            themeToggleBtn.classList.add('theme-changing');
            setTimeout(() => {
                themeToggleBtn.classList.remove('theme-changing');
            }, 300);
            
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
        });
    }

    // Effet dynamique sur la Navbar lors du défilement
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    }

    // ========================================
    // Validation des formulaires (Inscription)
    // ========================================
    
    const registerForm = document.querySelector('form[method="POST"]');
    if (registerForm && document.body.innerHTML.includes('Inscription')) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const confirm = document.getElementById('confirm_password') || document.getElementById('confirm');
            
            if (password && confirm && password.value !== confirm.value) {
                e.preventDefault();
                showAlert('Les mots de passe ne correspondent pas.', 'danger');
                resetSubmitBtn(registerForm);
                return false;
            }
            
            if (password && password.value.length < 6) {
                e.preventDefault();
                showAlert('Le mot de passe doit contenir au moins 6 caractères.', 'danger');
                resetSubmitBtn(registerForm);
                return false;
            }
        });
    }
    
    // Réinitialisation du bouton s'il y a eu une erreur interceptée
    function resetSubmitBtn(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || 'Soumettre';
        }
    }
    
    // ========================================
    // Auto-hide des alertes avec fondu
    // ========================================
    
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                alert.classList.add('fade-out');
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500); // Durée de l'animation CSS
            }, 4000);
        }
    });
    
    // ========================================
    // Confirmation stylisée des actions dangereuses
    // ========================================
    
    const deleteButtons = document.querySelectorAll('a[href*="delete"]');
    deleteButtons.forEach(button => {
        if (!button.hasAttribute('onclick')) {
            button.addEventListener('click', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ? Cette opération est irréversible.')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
    
    // ========================================
    // Indicateur de champ requis premium
    // ========================================
    
    const requiredFields = document.querySelectorAll('input[required], textarea[required], select[required]');
    requiredFields.forEach(field => {
        const label = document.querySelector(`label[for="${field.id}"]`);
        if (label && !label.innerHTML.includes('*')) {
            label.innerHTML += ' <span class="required-indicator">*</span>';
        }
    });
    
    // ========================================
    // Compteur de caractères interactif pour textarea
    // ========================================
    
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        const wrapper = document.createElement('div');
        wrapper.className = 'textarea-wrapper-custom mt-2 d-flex justify-content-between align-items-center';
        textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);
        
        const counter = document.createElement('small');
        counter.className = 'character-counter text-muted-custom';
        counter.textContent = `${textarea.value.length} caractère(s)`;
        wrapper.appendChild(counter);
        
        textarea.addEventListener('input', function() {
            counter.textContent = `${this.value.length} caractère(s)`;
            if (this.value.length > 500) {
                counter.classList.add('text-danger');
            } else {
                counter.classList.remove('text-danger');
            }
        });
    });
    
    // ========================================
    // Validation des emails au vol
    // ========================================
    
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const email = this.value.trim();
            if (email && !isValidEmail(email)) {
                this.classList.add('is-invalid-custom');
            } else {
                this.classList.remove('is-invalid-custom');
            }
        });
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid-custom')) {
                const email = this.value.trim();
                if (isValidEmail(email)) {
                    this.classList.remove('is-invalid-custom');
                }
            }
        });
    });
    
    // ========================================
    // Force du mot de passe
    // ========================================
    
    const passwordInputs = document.querySelectorAll('input[name="password"], input[name="new_password"]');
    passwordInputs.forEach(input => {
        const strengthIndicator = document.createElement('div');
        strengthIndicator.className = 'password-strength mt-2';
        strengthIndicator.style.display = 'none';
        
        // Insérer après le texte d'aide s'il existe, sinon juste après l'input
        const sibling = input.nextElementSibling;
        if (sibling && sibling.tagName === 'SMALL') {
            sibling.parentNode.insertBefore(strengthIndicator, sibling.nextSibling);
        } else {
            input.parentNode.insertBefore(strengthIndicator, input.nextSibling);
        }
        
        input.addEventListener('input', function() {
            const strength = getPasswordStrength(this.value);
            updatePasswordStrength(strengthIndicator, strength);
        });
    });
    
    // ========================================
    // Loader moderne sur les soumissions
    // ========================================
    
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                // Stocker le texte original
                submitBtn.setAttribute('data-original-text', submitBtn.innerHTML);
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Traitement...';
            }
        });
    });

    // ========================================
    // Animation d'entrée des cartes (Stagger)
    // ========================================
    
    const cards = document.querySelectorAll('.card, .publication-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(15px)';
        card.style.transition = 'opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 80 * index);
    });
    
});

/**
 * Fonctions utilitaires
 */

function showAlert(message, type = 'info') {
    // Supprimer l'ancienne alerte s'il y en a une
    const oldAlert = document.querySelector('.alert-custom-js');
    if (oldAlert) {
        oldAlert.remove();
    }
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show alert-custom-js mb-4`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi ${type === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill'} me-2"></i>
            <div>${message}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    const container = document.querySelector('main');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function getPasswordStrength(password) {
    if (!password) return 0;
    let strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;
    
    return strength;
}

function updatePasswordStrength(indicator, strength) {
    if (strength === 0) {
        indicator.style.display = 'none';
        return;
    }
    
    indicator.style.display = 'block';
    indicator.innerHTML = '';
    
    const progressContainer = document.createElement('div');
    progressContainer.className = 'progress password-strength-progress';
    
    const fill = document.createElement('div');
    fill.className = 'progress-bar';
    fill.style.width = (strength * 20) + '%';
    
    const label = document.createElement('small');
    label.className = 'd-block mt-1 text-muted-custom';
    
    if (strength <= 1) {
        fill.classList.add('bg-danger');
        label.textContent = 'Force: Très faible';
    } else if (strength === 2) {
        fill.classList.add('bg-danger-custom'); // Custom orange/red
        fill.style.backgroundColor = '#f97316';
        label.textContent = 'Force: Faible';
    } else if (strength === 3) {
        fill.classList.add('bg-warning');
        label.textContent = 'Force: Moyen';
    } else if (strength === 4) {
        fill.classList.add('bg-info');
        label.textContent = 'Force: Bon';
    } else if (strength >= 5) {
        fill.classList.add('bg-success');
        label.textContent = 'Force: Très fort';
    }
    
    progressContainer.appendChild(fill);
    indicator.appendChild(progressContainer);
    indicator.appendChild(label);
}
