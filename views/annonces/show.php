<?php 
$title = htmlspecialchars($annonce['title']);
include 'views/layout/header.php'; 
?>

<div class="container">
    <!-- MESSAGE DE SUCCÈS -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Annonce modifiée avec succès !
        </div>
    <?php endif; ?>

    <div class="annonce-detail">
        <!-- EN-TÊTE DE L'ANNONCE -->
        <div class="annonce-header">
            <!-- Fil d'Ariane -->
            <div class="breadcrumb">
                <a href="<?= BASE_URL ?>/">Accueil</a> > 
                <a href="<?= BASE_URL ?>/?category=<?= strtolower($annonce['category_name']) ?>">
                    <?= htmlspecialchars($annonce['category_name']) ?>
                </a> > 
                <span><?= htmlspecialchars($annonce['title']) ?></span>
            </div>
            
            <!-- ACTIONS PROPRIÉTAIRE (si c'est son annonce) -->
            <?php if (isLoggedIn() && getCurrentUser()['id'] == $annonce['user_id']): ?>
                <div class="owner-actions">
                    <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>/edit" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>/delete" 
                       class="btn btn-danger" 
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- CONTENU PRINCIPAL -->
        <div class="annonce-content-detail">
            <!-- PARTIE GAUCHE : Image + Description -->
            <div class="annonce-left">
                <!-- IMAGE PRINCIPALE -->
                <div class="annonce-image-large">
                    <?php if ($annonce['image']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= $annonce['image'] ?>" 
                             alt="<?= htmlspecialchars($annonce['title']) ?>">
                    <?php else: ?>
                        <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" 
                             alt="Pas d'image">
                    <?php endif; ?>
                </div>
                
                <!-- DESCRIPTION COMPLÈTE -->
                <div class="annonce-description-full">
                    <h2>Description</h2>
                    <p><?= nl2br(htmlspecialchars($annonce['description'])) ?></p>
                </div>
            </div>
            
            <!-- PARTIE DROITE : Infos + Contact -->
            <div class="annonce-right">
                <!-- CARTE INFORMATIONS -->
                <div class="annonce-info-card">
                    <h1><?= htmlspecialchars($annonce['title']) ?></h1>
                    <div class="price-large"><?= number_format($annonce['price'], 2) ?>€</div>
                    
                    <!-- MÉTADONNÉES -->
                    <div class="annonce-meta-detail">
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= htmlspecialchars($annonce['location']) ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Publié le <?= date('d/m/Y à H:i', strtotime($annonce['created_at'])) ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            <span><?= htmlspecialchars($annonce['category_name']) ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- CARTE CONTACT -->
                <div class="contact-card">
                    <h3>Contacter le vendeur</h3>
                    
                    <!-- INFOS VENDEUR -->
                    <div class="seller-info">
                        <i class="fas fa-user"></i>
                        <span><?= htmlspecialchars($annonce['username']) ?></span>
                    </div>
                    
                    <!-- TÉLÉPHONE (si renseigné) -->
                    <?php if ($annonce['phone']): ?>
                        <div class="contact-phone">
                            <i class="fas fa-phone"></i>
                            <span><?= htmlspecialchars($annonce['phone']) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <!-- BOUTON CONTACT -->
                    <?php if (isLoggedIn() && getCurrentUser()['id'] != $annonce['user_id']): ?>
                        <button class="btn btn-primary btn-full" onclick="showContactForm()">
                            <i class="fas fa-envelope"></i> Envoyer un message
                        </button>
                    <?php elseif (!isLoggedIn()): ?>
                        <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-full">
                            <i class="fas fa-sign-in-alt"></i> Se connecter pour contacter
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE CONTACT -->
<div id="contactModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="hideContactForm()">&times;</span>
        <h3>Envoyer un message à <?= htmlspecialchars($annonce['username']) ?></h3>
        <form id="contactForm">
            <textarea placeholder="Votre message..." required rows="5"></textarea>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>