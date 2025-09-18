<?php 
$title = "Connexion";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
            
            <!-- MESSAGE DE SUCCÈS INSCRIPTION -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Inscription réussie ! Vous pouvez maintenant vous connecter.
                </div>
            <?php endif; ?>
            
            <!-- ERREURS -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- FORMULAIRE DE CONNEXION -->
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="votre@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Votre mot de passe">
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
            
            <!-- LIEN VERS INSCRIPTION -->
            <div class="auth-links">
                <p>Pas encore de compte ? 
                   <a href="<?= BASE_URL ?>/register">Inscrivez-vous</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>