<?php 
$title = "Publier une annonce";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="form-container">
        <h1><i class="fas fa-plus-circle"></i> Publier une annonce</h1>
        
        <!-- AFFICHAGE DES ERREURS -->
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

        <!-- FORMULAIRE -->
        <form method="POST" action="" enctype="multipart/form-data" class="annonce-form">
            <!-- SECTION 1: Informations générales -->
            <div class="form-section">
                <h3>Informations générales</h3>
                
                <div class="form-group">
                    <label for="title">Titre de l'annonce *</label>
                    <input type="text" id="title" name="title" required 
                           value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                           placeholder="Ex: iPhone 12 en excellent état">
                </div>
                
                <div class="form-group">
                    <label for="category_id">Catégorie *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                    <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>>
                                 <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required rows="6"
                              placeholder="Décrivez votre article en détail..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- SECTION 2: Prix et localisation -->
            <div class="form-section">
                <h3>Prix et localisation</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix (€) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                               placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Ville *</label>
                        <input type="text" id="location" name="location" required
                               value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                               placeholder="Ex: Paris, Lyon, Marseille...">
                    </div>
                </div>
            </div>
            
            <!-- SECTION 3: Photo -->
            <div class="form-section">
                <h3>Photo</h3>
                
                <div class="form-group">
                    <label for="image">Ajouter une photo</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</small>
                </div>
            </div>
            
            <!-- BOUTONS D'ACTION -->
            <div class="form-actions">
                <a href="<?= BASE_URL ?>/" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Publier l'annonce
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>