<?php 
$title = "Page non trouvée";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="error-page">
        <div class="error-content">
            <h1 class="error-code">404</h1>
            <h2>Page non trouvée</h2>
            <p>Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
            
            <div class="error-actions">
                <a href="<?= BASE_URL ?>/" class="btn btn-primary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Page précédente
                </a>
            </div>
        </div>
        
        <div class="error-illustration">
            <i class="fas fa-search"></i>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>