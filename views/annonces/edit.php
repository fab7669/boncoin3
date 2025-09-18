<?php 
$title = "Modifier l'annonce";
include 'views/layout/header.php'; 
?>

<div class="container">
    <div class="form-container">
        <h1><i class="fas fa-edit"></i> Modifier l'annonce</h1>
        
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

        <!-- FORMULAIRE DE MODIFICATION -->
        <form method="POST" action="" enctype="multipart/form-data" class="annonce-form">
            <!-- SECTION 1: Informations générales -->
            <div class="form-section">
                <h3>Informations générales</h3>
                
                <div class="form-group">
                    <label for="title">Titre de l'annonce *</label>
                    <input type="text" id="title" name="title" required 
                           value="<?= htmlspecialchars($_POST['title'] ?? $annonce['title']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="category_id">Catégorie *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                    <?= (($_POST['category_id'] ?? $annonce['category_id']) == $category['id']) ? 'selected' : '' ?>>
                                 <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required rows="6"><?= htmlspecialchars($_POST['description'] ?? $annonce['description']) ?></textarea>
                </div>
            </div>
            
            <!-- SECTION 2: Prix et localisation -->
            <div class="form-section">
                <h3>Prix et localisation</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix (€) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required
                               value="<?= htmlspecialchars($_POST['price'] ?? $annonce['price']) ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Ville *</label>
                        <input type="text" id="location" name="location" required
                               value="<?= htmlspecialchars($_POST['location'] ?? $annonce['location']) ?>">
                    </div>
                </div>
            </div>
            
            <!-- SECTION 3: Photo -->
            <div class="form-section">
                <h3>Photo</h3>
                
                <!-- PHOTO ACTUELLE -->
                <?php if ($annonce['image']): ?>
                    <div class="current-image">
                        <label>Photo actuelle:</label>
                        <img src="<?= BASE_URL ?>/uploads/<?= $annonce['image'] ?>" 
                             alt="Photo actuelle" style="max-width: 200px; display: block; margin: 0.5rem 0;">
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="image">Changer la photo</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</small>
                </div>
            </div>
            
            <!-- BOUTONS D'ACTION -->
            <div class="form-actions">
                <a href="<?= BASE_URL ?>/annonces/<?= $annonce['id'] ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Sauvegarder les modifications
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>