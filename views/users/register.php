<?php 
$title = "Inscription";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="auth-container">
        <div class="auth-card">
            <h1><i class="fas fa-user-plus"></i> Inscription</h1>
            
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

            <!-- FORMULAIRE D'INSCRIPTION -->
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur *</label>
                    <input type="text" id="username" name="username" required
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="Votre nom d'utilisateur">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="votre@email.com">
                </div>
                
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                           placeholder="06 12 34 56 78">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe *</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Au moins 6 caractères">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                           placeholder="Répétez votre mot de passe">
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-user-plus"></i> S'inscrire
                </button>
            </form>
            
            <!-- LIEN VERS CONNEXION -->
            <div class="auth-links">
                <p>Déjà un compte ? 
                   <a href="<?= BASE_URL ?>/login">Connectez-vous</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>