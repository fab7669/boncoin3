/**
 * INITIALISATION AU CHARGEMENT DE LA PAGE
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Le Bon Coin - JavaScript initialisé');
    
    // Initialiser toutes les fonctionnalités
    initImagePreview();
    initFormValidation();
    initSearchFilters();
    initMobileMenu();
    initLazyLoading();
    initAnimations();
    initClickableCards();
    
    // Auto-masquer les alertes après 5 secondes
    autoHideAlerts();
    
    // Initialiser les modals
    initModals();
});

/* ==========================================
   PRÉVISUALISATION D'IMAGES
   ========================================== */

/**
 * Initialiser la prévisualisation d'images pour les formulaires
 */
function initImagePreview() {
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier le type de fichier
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    showAlert('Format de fichier non autorisé. Utilisez JPG, PNG ou GIF.', 'error');
                    this.value = '';
                    return;
                }
                
                // Vérifier la taille (5MB max)
                if (file.size > 5000000) {
                    showAlert('Le fichier est trop volumineux (5MB maximum).', 'error');
                    this.value = '';
                    return;
                }
                
                // Afficher la prévisualisation
                const reader = new FileReader();
                reader.onload = function(e) {
                    showImagePreview(e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

/**
 * Afficher la prévisualisation d'une image
 * @param {string} imageSrc - URL ou data de l'image
 */
function showImagePreview(imageSrc) {
    // Supprimer l'ancienne prévisualisation
    const existingPreview = document.querySelector('.image-preview');
    if (existingPreview) {
        existingPreview.remove();
    }
    
    // Créer la nouvelle prévisualisation
    const preview = document.createElement('div');
    preview.className = 'image-preview';
    preview.style.cssText = `
        margin-top: 1rem;
        padding: 1rem;
        border: 2px dashed #ff6b35;
        border-radius: 8px;
        text-align: center;
        background: #fff5f2;
    `;
    
    const label = document.createElement('label');
    label.textContent = '✅ Aperçu de votre image:';
    label.style.cssText = `
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #ff6b35;
    `;
    
    const img = document.createElement('img');
    img.src = imageSrc;
    img.style.cssText = `
        max-width: 300px;
        max-height: 200px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    `;
    
    preview.appendChild(label);
    preview.appendChild(img);
    
    // Insérer après le champ de fichier
    const imageInput = document.getElementById('image');
    imageInput.parentNode.insertBefore(preview, imageInput.nextSibling);
}

/* ==========================================
   VALIDATION DE FORMULAIRES
   ========================================== */

/**
 * Initialiser la validation des formulaires
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Validation à la soumission
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                showAlert('Veuillez corriger les erreurs dans le formulaire.', 'error');
            }
        });
        
        // Validation en temps réel sur les champs
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(input);
            });
            
            // Validation spéciale pour les mots de passe
            if (input.name === 'confirm_password') {
                input.addEventListener('input', function() {
                    validatePasswordConfirmation(input);
                });
            }
        });
    });
}

/**
 * Valider un formulaire complet
 * @param {HTMLFormElement} form - Le formulaire à valider
 * @returns {boolean} - True si valide
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    // Nettoyer les anciennes erreurs
    clearFormErrors(form);
    
    // Valider chaque champ requis
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    // Validations spécifiques
    
    // Vérification des mots de passe
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');
    
    if (password && confirmPassword) {
        if (password.value !== confirmPassword.value) {
            showFieldError(confirmPassword, 'Les mots de passe ne correspondent pas');
            isValid = false;
        }
    }
    
    // Validation du prix
    const priceInput = form.querySelector('input[name="price"]');
    if (priceInput && priceInput.value && parseFloat(priceInput.value) <= 0) {
        showFieldError(priceInput, 'Le prix doit être supérieur à 0');
        isValid = false;
    }
    
    // Validation de l'email
    const emailInput = form.querySelector('input[type="email"]');
    if (emailInput && emailInput.value && !isValidEmail(emailInput.value)) {
        showFieldError(emailInput, 'Format d\'email invalide');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Valider un champ individuel
 * @param {HTMLInputElement} field - Le champ à valider
 * @returns {boolean} - True si valide
 */
function validateField(field) {
    clearFieldError(field);
    
    // Champ requis vide
    if (field.hasAttribute('required') && !field.value.trim()) {
        showFieldError(field, 'Ce champ est requis');
        return false;
    }
    
    // Validation spécifique par type
    if (field.value) {
        switch (field.type) {
            case 'email':
                if (!isValidEmail(field.value)) {
                    showFieldError(field, 'Format d\'email invalide');
                    return false;
                }
                break;
                
            case 'password':
                if (field.value.length < 6) {
                    showFieldError(field, 'Le mot de passe doit contenir au moins 6 caractères');
                    return false;
                }
                break;
                
            case 'number':
                if (isNaN(field.value) || parseFloat(field.value) < 0) {
                    showFieldError(field, 'Veuillez saisir un nombre valide');
                    return false;
                }
                break;
        }
    }
    
    return true;
}

/**
 * Valider la confirmation de mot de passe
 * @param {HTMLInputElement} confirmField - Champ de confirmation
 */
function validatePasswordConfirmation(confirmField) {
    const passwordField = document.querySelector('input[name="password"]');
    
    if (passwordField && confirmField.value !== passwordField.value) {
        showFieldError(confirmField, 'Les mots de passe ne correspondent pas');
    } else {
        clearFieldError(confirmField);
    }
}

/**
 * Afficher une erreur sur un champ
 * @param {HTMLInputElement} field - Le champ en erreur
 * @param {string} message - Message d'erreur
 */
function showFieldError(field, message) {
    clearFieldError(field);
    
    // Styliser le champ en erreur
    field.style.borderColor = '#dc3545';
    field.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
    
    // Créer le message d'erreur
    const error = document.createElement('div');
    error.className = 'field-error';
    error.style.cssText = `
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    `;
    error.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
    
    // Insérer après le champ
    field.parentNode.appendChild(error);
}

/**
 * Effacer l'erreur d'un champ
 * @param {HTMLInputElement} field - Le champ à nettoyer
 */
function clearFieldError(field) {
    field.style.borderColor = '';
    field.style.boxShadow = '';
    
    const error = field.parentNode.querySelector('.field-error');
    if (error) {
        error.remove();
    }
}

/**
 * Effacer toutes les erreurs d'un formulaire
 * @param {HTMLFormElement} form - Le formulaire à nettoyer
 */
function clearFormErrors(form) {
    const errors = form.querySelectorAll('.field-error');
    errors.forEach(error => error.remove());
    
    const fields = form.querySelectorAll('input, textarea, select');
    fields.forEach(field => {
        field.style.borderColor = '';
        field.style.boxShadow = '';
    });
}

/**
 * Vérifier si un email est valide
 * @param {string} email - L'email à vérifier
 * @returns {boolean}
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/* ==========================================
   FILTRES DE RECHERCHE
   ========================================== */

/**
 * Initialiser les filtres de recherche
 */
function initSearchFilters() {
    const searchForm = document.querySelector('.search-form');
    if (!searchForm) return;
    
    // Soumission automatique lors du changement de filtre
    const selects = searchForm.querySelectorAll('select');
    selects.forEach(select => {
        select.addEventListener('change', function() {
            showLoadingState();
            searchForm.submit();
        });
    });
    
    // Recherche en temps réel avec délai (debounce)
    const searchInput = searchForm.querySelector('input[name="search"]');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            searchTimeout = setTimeout(() => {
                if (searchInput.value.length >= 3 || searchInput.value.length === 0) {
                    showLoadingState();
                    searchForm.submit();
                }
            }, 800); // Attendre 800ms après la dernière frappe
        });
    }
    
    // Géolocalisation automatique
    const locationInput = searchForm.querySelector('input[name="location"]');
    if (locationInput && navigator.geolocation) {
        const geoButton = document.createElement('button');
        geoButton.type = 'button';
        geoButton.innerHTML = '<i class="fas fa-location-arrow"></i>';
        geoButton.className = 'btn-geo';
        geoButton.title = 'Utiliser ma position';
        geoButton.style.cssText = `
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: #ff6b35;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px;
            cursor: pointer;
        `;
        
        locationInput.style.position = 'relative';
        locationInput.parentNode.style.position = 'relative';
        locationInput.parentNode.appendChild(geoButton);
        
        geoButton.addEventListener('click', function() {
            if (navigator.geolocation) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                navigator.geolocation.getCurrentPosition(
                    position => {
                        // Ici vous pourriez utiliser une API de géocodage inverse
                        // Pour cet exemple, on met juste "Ma position"
                        locationInput.value = 'Ma position';
                        this.innerHTML = '<i class="fas fa-check"></i>';
                        setTimeout(() => {
                            this.innerHTML = '<i class="fas fa-location-arrow"></i>';
                        }, 2000);
                    },
                    error => {
                        showAlert('Impossible d\'obtenir votre position', 'error');
                        this.innerHTML = '<i class="fas fa-location-arrow"></i>';
                    }
                );
            }
        });
    }
}

/**
 * Afficher un état de chargement
 */
function showLoadingState() {
    const button = document.querySelector('.btn-search');
    if (button) {
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recherche...';
        button.disabled = true;
    }
}

/* ==========================================
   MENU MOBILE 
   ========================================== */

/**
 * Initialiser le menu mobile
 */
function initMobileMenu() {
    const nav = document.querySelector('.main-nav');
    if (!nav) return;
    
    // Créer le bouton hamburger
    const toggleButton = document.createElement('button');
    toggleButton.className = 'mobile-menu-toggle';
    toggleButton.innerHTML = '<i class="fas fa-bars"></i>';
    toggleButton.setAttribute('aria-label', 'Menu');
    toggleButton.setAttribute('aria-expanded', 'false');
    
    // Styles du bouton
    toggleButton.style.cssText = `
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #333;
        cursor: pointer;
        padding: 0.5rem;
        z-index: 1001;
        position: relative;
    `;
    
    // Insérer le bouton avant la navigation
    nav.parentNode.insertBefore(toggleButton, nav);
    
    // État initial du menu
    let isMenuOpen = false;
    
    // Fonction pour ouvrir le menu
    function openMenu() {
        isMenuOpen = true;
        nav.classList.add('mobile-open');
        toggleButton.innerHTML = '<i class="fas fa-times"></i>';
        toggleButton.setAttribute('aria-expanded', 'true');
        
        // Styles pour le menu ouvert
        nav.style.display = 'block';
        nav.style.position = 'fixed';
        nav.style.top = '0';
        nav.style.left = '0';
        nav.style.right = '0';
        nav.style.bottom = '0';
        nav.style.background = 'rgba(255, 255, 255, 0.98)';
        nav.style.zIndex = '1000';
        nav.style.padding = '4rem 2rem 2rem 2rem';
        nav.style.backdropFilter = 'blur(10px)';
        
        // Centrer le menu
        const ul = nav.querySelector('ul');
        if (ul) {
            ul.style.flexDirection = 'column';
            ul.style.alignItems = 'center';
            ul.style.gap = '2rem';
            ul.style.fontSize = '1.2rem';
            ul.style.height = '100%';
            ul.style.justifyContent = 'center';
        }
        
        // Empêcher le scroll du body
        document.body.style.overflow = 'hidden';
        
        console.log('Menu ouvert');
    }
    
    // Fonction pour fermer le menu
    function closeMenu() {
        isMenuOpen = false;
        nav.classList.remove('mobile-open');
        toggleButton.innerHTML = '<i class="fas fa-bars"></i>';
        toggleButton.setAttribute('aria-expanded', 'false');
        
        // Réinitialiser les styles
        nav.style.display = '';
        nav.style.position = '';
        nav.style.top = '';
        nav.style.left = '';
        nav.style.right = '';
        nav.style.bottom = '';
        nav.style.background = '';
        nav.style.zIndex = '';
        nav.style.padding = '';
        nav.style.backdropFilter = '';
        
        const ul = nav.querySelector('ul');
        if (ul) {
            ul.style.flexDirection = '';
            ul.style.alignItems = '';
            ul.style.gap = '';
            ul.style.fontSize = '';
            ul.style.height = '';
            ul.style.justifyContent = '';
        }
        
        // Restaurer le scroll du body
        document.body.style.overflow = '';
        
        console.log('Menu fermé');
    }
    
    // Gérer l'affichage selon la taille d'écran
    function handleResponsive() {
        if (window.innerWidth <= 768) {
            // Mode mobile
            toggleButton.style.display = 'block';
            if (!isMenuOpen) {
                nav.style.display = 'none';
            }
        } else {
            // Mode desktop
            toggleButton.style.display = 'none';
            closeMenu(); // Fermer le menu mobile si ouvert
            nav.style.display = 'block';
        }
    }
    
    // Event listeners
    toggleButton.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (isMenuOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });
    
    // Fermer le menu en cliquant sur un lien
    const menuLinks = nav.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (isMenuOpen && window.innerWidth <= 768) {
                closeMenu();
            }
        });
    });
    
    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (isMenuOpen && 
            !nav.contains(e.target) && 
            !toggleButton.contains(e.target)) {
            closeMenu();
        }
    });
    
    // Fermer avec la touche Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            closeMenu();
        }
    });
    
    // Gérer le redimensionnement de la fenêtre
    window.addEventListener('resize', handleResponsive);
    
    // Appel initial
    handleResponsive();
    
    console.log('✅ Menu mobile initialisé');
}

/* ==========================================
   MODALS
   ========================================== */

/**
 * Initialiser les modals
 */
function initModals() {
    // Fermer les modals avec Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideAllModals();
        }
    });
    
    // Fermer en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            hideModal(e.target);
        }
    });
    
    // Gérer le formulaire de contact
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleContactForm(this);
        });
    }
}

/**
 * Afficher le formulaire de contact
 */
function showContactForm() {
    const modal = document.getElementById('contactModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Animation d'entrée
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.transition = 'opacity 0.3s ease';
            modal.style.opacity = '1';
        }, 10);
        
        // Focus sur le textarea
        const textarea = modal.querySelector('textarea');
        if (textarea) {
            setTimeout(() => textarea.focus(), 300);
        }
    }
}

/**
 * Masquer le formulaire de contact
 */
function hideContactForm() {
    const modal = document.getElementById('contactModal');
    if (modal) {
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
}

/**
 * Masquer un modal spécifique
 * @param {HTMLElement} modal - Le modal à masquer
 */
function hideModal(modal) {
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 300);
}

/**
 * Masquer tous les modals
 */
function hideAllModals() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (modal.style.display !== 'none') {
            hideModal(modal);
        }
    });
}

/**
 * Gérer la soumission du formulaire de contact
 * @param {HTMLFormElement} form - Le formulaire
 */
function handleContactForm(form) {
    const textarea = form.querySelector('textarea');
    const message = textarea.value.trim();
    
    if (!message) {
        showAlert('Veuillez saisir un message', 'error');
        textarea.focus();
        return;
    }
    
    // Simulation d'envoi (remplacer par un appel AJAX réel)
    const button = form.querySelector('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';
    button.disabled = true;
    
    setTimeout(() => {
        showAlert('Message envoyé avec succès !', 'success');
        hideContactForm();
        textarea.value = '';
        button.innerHTML = originalText;
        button.disabled = false;
    }, 1500);
}

/* ==========================================
   LAZY LOADING
   ========================================== */

/**
 * Initialiser le lazy loading des images
 */
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        // Observer toutes les images lazy
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => imageObserver.observe(img));
    }
}

/* ==========================================
   ANIMATIONS
   ========================================== */

/**
 * Initialiser les animations
 */
function initAnimations() {
    // Animation d'apparition des cartes
    if ('IntersectionObserver' in window) {
        const animationObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });
        
        // Observer les cartes d'annonces
        const cards = document.querySelectorAll('.annonce-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            animationObserver.observe(card);
        });
    }
    
    // Effet parallaxe léger sur le header
    const header = document.querySelector('.main-header');
    if (header) {
        let ticking = false;
        
        function updateParallax() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            header.style.transform = `translateY(${rate}px)`;
            ticking = false;
        }
        
        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', requestTick);
    }
}

/* ==========================================
   CARTES CLIQUABLES
   ========================================== */

/**
 * Initialiser les cartes cliquables
 */
function initClickableCards() {
    const annonceCards = document.querySelectorAll('.annonce-card');
    
    annonceCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Ne pas rediriger si on clique sur un lien
            if (e.target.tagName === 'A') {
                return;
            }
            
            // Trouver le lien de l'annonce dans la carte
            const link = card.querySelector('.annonce-title a');
            if (link) {
                window.location.href = link.href;
            }
        });
        
        // Ajouter un style de curseur pointer
        card.style.cursor = 'pointer';
    });
}

/* ==========================================
   ALERTES
   ========================================== */

/**
 * Masquer automatiquement les alertes
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        // Ajouter un bouton de fermeture
        const closeButton = document.createElement('button');
        closeButton.innerHTML = '&times;';
        closeButton.style.cssText = `
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            margin-left: auto;
            padding: 0;
            opacity: 0.7;
        `;
        
        closeButton.addEventListener('click', () => {
            hideAlert(alert);
        });
        
        alert.appendChild(closeButton);
        
        // Masquer automatiquement après 5 secondes
        setTimeout(() => {
            hideAlert(alert);
        }, 5000);
    });
}

/**
 * Afficher une alerte
 * @param {string} message - Message à afficher
 * @param {string} type - Type d'alerte (success, error)
 */
function showAlert(message, type = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
        opacity: 0;
        transform: translateX(100%);
        transition: all 0.3s ease;
    `;
    
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
    alert.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
        <button onclick="hideAlert(this.parentNode)" style="background:none;border:none;font-size:1.5rem;cursor:pointer;margin-left:auto;padding:0;opacity:0.7;">&times;</button>
    `;
    
    document.body.appendChild(alert);
    
    // Animation d'entrée
    setTimeout(() => {
        alert.style.opacity = '1';
        alert.style.transform = 'translateX(0)';
    }, 10);
    
    // Masquer automatiquement
    setTimeout(() => {
        hideAlert(alert);
    }, 5000);
}

/**
 * Masquer une alerte
 * @param {HTMLElement} alert - L'alerte à masquer
 */
function hideAlert(alert) {
    if (!alert) return;
    
    alert.style.opacity = '0';
    alert.style.transform = 'translateX(100%)';
    
    setTimeout(() => {
        if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
        }
    }, 300);
}

/* ==========================================
   UTILITAIRES
   ========================================== */

/**
 * Formater un prix
 * @param {number} price - Prix à formater
 * @returns {string}
 */
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(price);
}

/**
 * Formater une date
 * @param {string} dateString - Date à formater
 * @returns {string}
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Confirmation de suppression
 * @param {string} message - Message de confirmation
 * @returns {boolean}
 */
function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
    return confirm(message);
}

/**
 * Copier du texte dans le presse-papier
 * @param {string} text - Texte à copier
 */
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showAlert('Texte copié dans le presse-papier !', 'success');
        });
    } else {
        // Fallback pour les navigateurs plus anciens
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showAlert('Texte copié dans le presse-papier !', 'success');
        } catch (err) {
            showAlert('Impossible de copier le texte', 'error');
        }
        document.body.removeChild(textArea);
    }
}

/**
 * Smooth scroll vers un élément
 * @param {string} targetId - ID de l'élément cible
 */
function smoothScrollTo(targetId) {
    const target = document.getElementById(targetId);
    if (target) {
        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

/**
 * Débouncer une fonction
 * @param {Function} func - Fonction à débouncer
 * @param {number} wait - Temps d'attente en ms
 * @returns {Function}
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/* ==========================================
   GESTION DES FAVORIS (Extension future)
   ========================================== */

/**
 * Basculer un favori
 * @param {number} annonceId - ID de l'annonce
 */
function toggleFavorite(annonceId) {
    // Cette fonction pourrait être utilisée dans une version future
    // pour gérer un système de favoris
    console.log('Toggle favorite pour annonce:', annonceId);
    
    // Simulation
    const button = event.target;
    if (button.classList.contains('favorited')) {
        button.classList.remove('favorited');
        button.innerHTML = '<i class="far fa-heart"></i>';
        showAlert('Retiré des favoris', 'success');
    } else {
        button.classList.add('favorited');
        button.innerHTML = '<i class="fas fa-heart"></i>';
        showAlert('Ajouté aux favoris', 'success');
    }
}

/* ==========================================
   STATISTIQUES ET ANALYTICS (Optionnel)
   ========================================== */

/**
 * Tracker les événements (pour analytics)
 * @param {string} event - Nom de l'événement
 * @param {object} data - Données supplémentaires
 */
function trackEvent(event, data = {}) {
    // Ici vous pourriez intégrer Google Analytics, Matomo, etc.
    console.log('Event tracked:', event, data);
    
    // Exemple avec Google Analytics (si configuré)
    if (typeof gtag !== 'undefined') {
        gtag('event', event, data);
    }
}

/* ==========================================
   GESTION HORS LIGNE (Progressive Web App)
   ========================================== */

/**
 * Détecter si l'utilisateur est hors ligne
 */
function initOfflineDetection() {
    function updateOnlineStatus() {
        if (navigator.onLine) {
            hideAlert(document.querySelector('.offline-alert'));
        } else {
            const alert = document.createElement('div');
            alert.className = 'alert alert-error offline-alert';
            alert.innerHTML = `
                <i class="fas fa-wifi"></i>
                <span>Vous êtes hors ligne. Certaines fonctionnalités peuvent être limitées.</span>
            `;
            alert.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 10000;
                border-radius: 0;
            `;
            document.body.appendChild(alert);
        }
    }
    
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
}

/* ==========================================
   AMÉLIORATION DE L'ACCESSIBILITÉ
   ========================================== */

/**
 * Améliorer l'accessibilité
 */
function initAccessibility() {
    // Gestion de la navigation au clavier
    document.addEventListener('keydown', function(e) {
        // Fermer les modals avec Escape
        if (e.key === 'Escape') {
            hideAllModals();
        }
        
        // Navigation dans les grilles avec les flèches
        if (e.target.classList.contains('annonce-card')) {
            const cards = Array.from(document.querySelectorAll('.annonce-card'));
            const currentIndex = cards.indexOf(e.target);
            
            let nextIndex = currentIndex;
            
            switch (e.key) {
                case 'ArrowRight':
                    nextIndex = (currentIndex + 1) % cards.length;
                    break;
                case 'ArrowLeft':
                    nextIndex = (currentIndex - 1 + cards.length) % cards.length;
                    break;
                case 'ArrowDown':
                    nextIndex = Math.min(currentIndex + 3, cards.length - 1);
                    break;
                case 'ArrowUp':
                    nextIndex = Math.max(currentIndex - 3, 0);
                    break;
            }
            
            if (nextIndex !== currentIndex) {
                cards[nextIndex].focus();
                e.preventDefault();
            }
        }
    });
    
    // Rendre les cartes focalisables
    const cards = document.querySelectorAll('.annonce-card');
    cards.forEach(card => {
        if (!card.hasAttribute('tabindex')) {
            card.setAttribute('tabindex', '0');
        }
    });
}

// Initialiser la détection hors ligne
initOfflineDetection();

// Initialiser l'accessibilité
initAccessibility();

console.log('✅ JavaScript Le Bon Coin chargé avec succès !');