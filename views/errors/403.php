<?php 
$title = "Accès refusé";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="error-page">
        <div class="error-content">
            <h1 class="error-code">403</h1>
            <h2>Accès refusé</h2>
            <p>Vous n'avez pas l'autorisation d'accéder à cette page.</p>
            
            <div class="error-actions">
                <a href="<?= BASE_URL ?>/" class="btn btn-primary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <?php if (!isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="error-illustration">
            <i class="fas fa-lock"></i>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>