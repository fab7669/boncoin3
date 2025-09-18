<?php 
$title = "Annonces";
include 'views/layout/header.php'; 
?>

<div class="container">
    <!-- BARRE DE RECHERCHE -->
    <div class="search-section">
        <form method="GET" action="" class="search-form">
            <!-- Ligne principale de recherche -->
            <div class="search-row">
                <div class="search-input">
                    <input type="text" name="search" placeholder="Que recherchez-vous ?" 
                           value="<?= htmlspecialchars($filters['search']) ?>">
                </div>
                <div class="search-location">
                    <input type="text" name="location" placeholder="Où ?" 
                           value="<?= htmlspecialchars($filters['location']) ?>">
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </div>
            
            <!-- Filtres avancés -->
            <div class="filters-row">
               
            
            <!-- Sélection de catégorie -->
                <select name="category">
                    <option value="">Toutes catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['slug'] ?>" 
                                <?= $filters['category'] === $category['slug'] ? 'selected' : '' ?>>
                             <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                

                
                <!-- Filtres de prix -->
                <input type="number" name="price_min" placeholder="Prix min" 
                       value="<?= htmlspecialchars($filters['price_min']) ?>">
                <input type="number" name="price_max" placeholder="Prix max" 
                       value="<?= htmlspecialchars($filters['price_max']) ?>">
            </div>
        </form>
    </div>

    <!-- RÉSULTATS -->
    <div class="results-section">
        <h2>
            <?= count($annonces) ?> annonce<?= count($annonces) > 1 ? 's' : '' ?> trouvée<?= count($annonces) > 1 ? 's' : '' ?>
        </h2>
        
        <?php if (empty($annonces)): ?>
            <!-- Aucun résultat -->
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Aucune annonce trouvée</h3>
                <p>Essayez de modifier vos critères de recherche</p>
            </div>
        <?php else: ?>
            <!-- Grille des annonces -->
            <div class="annonces-grid">
                <?php foreach ($annonces as $annonce): ?>
                    <div class="annonce-card" onclick="window.location.href='<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>'" style="cursor: pointer;">
                        <!-- Image de l'annonce -->
                        <div class="annonce-image">
                            <?php if ($annonce['image']): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= $annonce['image'] ?>" 
                                     alt="<?= htmlspecialchars($annonce['title']) ?>">
                            <?php else: ?>
                                <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" 
                                     alt="Pas d'image">
                            <?php endif; ?>
                        </div>
                        
                        <!-- Contenu de l'annonce -->
                        <div class="annonce-content">
                            <h3 class="annonce-title">
                                <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>" onclick="event.stopPropagation();">
                                    <?= htmlspecialchars($annonce['title']) ?>
                                </a>
                            </h3>
                            
                            <p class="annonce-price"><?= number_format($annonce['price'], 2) ?>€</p>
                            
                            <!-- Métadonnées -->
                            <div class="annonce-meta">
                                <span class="category">
                                     <?= htmlspecialchars($annonce['category_name']) ?>
                                </span>
                                <span class="location">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($annonce['location']) ?>
                                </span>
                                <span class="date">
                                    <i class="fas fa-clock"></i> <?= date('d/m/Y', strtotime($annonce['created_at'])) ?>
                                </span>
                            </div>
                            
                            <!-- Aperçu de la description -->
                            <p class="annonce-description">
                                <?= substr(htmlspecialchars($annonce['description']), 0, 100) ?>...
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>