<?php 
$title = "Mon profil";
include 'views/layout/header.php'; 
?>


<div class="container">
    <!-- MESSAGES DE NOTIFICATION -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Annonce publiée avec succès !
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Annonce supprimée avec succès !
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> Une erreur s'est produite.
        </div>
    <?php endif; ?>

    <div class="profile-container">
        <!-- EN-TÊTE DU PROFIL - UNE SEULE FOIS -->
        <div class="profile-header">
            <h1><i class="fas fa-user"></i> Mon profil</h1>
            <div class="profile-info">
                <h2><?= htmlspecialchars($user['username'] ?? 'Utilisateur') ?></h2>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email'] ?? '') ?></p>
                
                <?php if (!empty($user['phone'])): ?>
                    <p><i class="fas fa-phone"></i> <?= htmlspecialchars($user['phone']) ?></p>
                <?php endif; ?>
                
                <?php if (!empty($user['created_at'])): ?>
                    <p><i class="fas fa-calendar"></i> Membre depuis le <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- ACTIONS RAPIDES - UNE SEULE FOIS -->
        <div class="profile-actions">
            <a href="<?= BASE_URL ?>/annonces/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Publier une nouvelle annonce
            </a>
        </div>

        <!-- SECTION MES ANNONCES - UNE SEULE FOIS -->
        <div class="profile-content">
            <h3>Mes annonces (<?= count($annonces ?? []) ?>)</h3>
            
            <?php if (empty($annonces)): ?>
                <div class="no-annonces">
                    <i class="fas fa-inbox"></i>
                    <h4>Aucune annonce publiée</h4>
                    <p>Vous n'avez pas encore publié d'annonce.</p>
                    <a href="<?= BASE_URL ?>/annonces/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Publier ma première annonce
                    </a>
                </div>
            <?php else: ?>
                <div class="profile-annonces">
                    <?php foreach ($annonces as $annonce): ?>
                        <div class="profile-annonce-card">
                            <div class="annonce-image-small">
                                <?php if (!empty($annonce['image'])): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($annonce['image']) ?>" 
                                         alt="<?= htmlspecialchars($annonce['title'] ?? '') ?>">
                                <?php else: ?>
                                    <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" 
                                         alt="Pas d'image">
                                <?php endif; ?>
                            </div>
                            
                            <div class="annonce-info">
                                <h4>
                                    <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>">
                                        <?= htmlspecialchars($annonce['title'] ?? '') ?>
                                    </a>
                                </h4>
                                
                                <div class="annonce-meta-small">
                                    <span class="price"><?= number_format($annonce['price'] ?? 0, 2) ?>€</span>
                                    <span class="category"><?= htmlspecialchars($annonce['category_name'] ?? '') ?></span>
                                    <span class="status status-<?= $annonce['status'] ?? 'active' ?>">
                                        <?php
                                        $status_labels = [
                                            'active' => 'Active',
                                            'sold' => 'Vendue',
                                            'inactive' => 'Inactive'
                                        ];
                                        echo $status_labels[$annonce['status'] ?? 'active'];
                                        ?>
                                    </span>
                                </div>
                                
                                <?php if (!empty($annonce['created_at'])): ?>
                                    <p class="date">
                                        <i class="fas fa-clock"></i> 
                                        Publiée le <?= date('d/m/Y', strtotime($annonce['created_at'])) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="annonce-actions">
                                <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>" 
                                   class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>/edit" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>/delete" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>