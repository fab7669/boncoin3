
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Le Bon Coin</title>
    
    <!-- CSS Bootstrap ou votre CSS personnalisé -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    
    <!-- Font Awesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- HEADER PRINCIPAL -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- LOGO -->
                <div class="logo">
                    <a href="<?= BASE_URL ?>/">
                        <i class="fas fa-store"></i>
                        <span>Le Bon Coin</span>
                    </a>
                </div>
                
                <!-- NAVIGATION -->
                <nav class="main-nav">
                    <ul>
                        <li><a href="<?= BASE_URL ?>/">Accueil</a></li>
                        
                        <?php if (isLoggedIn()): ?>
                            <!-- Menu utilisateur connecté -->
                            <li>
                                <a href="<?= BASE_URL ?>/annonces/create" class="btn-primary">
                                    <i class="fas fa-plus"></i> Publier
                                </a>
                            </li>
                            <li>
                                <a href="<?= BASE_URL ?>/profile">
                                    <i class="fas fa-user"></i> Mon compte
                                </a>
                            </li>
                            <li>
                                <a href="<?= BASE_URL ?>/logout">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </a>
                            </li>
                        <?php else: ?>
                            <!-- Menu utilisateur non connecté -->
                            <li><a href="<?= BASE_URL ?>/login">Connexion</a></li>
                            <li><a href="<?= BASE_URL ?>/register" class="btn-primary">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="main-content"></main>