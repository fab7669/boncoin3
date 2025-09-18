<?php
require_once 'config/config.php';

/**
 * Contrôleur Annonce
 * Gère l'affichage, création, modification, suppression des annonces
 */
class AnnonceController {
    private $annonceModel;
    private $categoryModel;
    
    public function __construct($annonceModel, $categoryModel) {
        $this->annonceModel = $annonceModel;
        $this->categoryModel = $categoryModel;
    }
    
    /**
     * Page d'accueil - Liste des annonces avec recherche
     */
    public function index() {
        // Récupération des filtres depuis $_GET
        $filters = [
            'search' => $_GET['search'] ?? '',           // Mot-clé de recherche
            'category' => $_GET['category'] ?? '',       // Catégorie sélectionnée
            'location' => $_GET['location'] ?? '',       // Localisation
            'price_min' => $_GET['price_min'] ?? '',     // Prix minimum
            'price_max' => $_GET['price_max'] ?? ''      // Prix maximum
        ];
        
        // Récupération des données
        $annonces = $this->annonceModel->getAllAnnonces($filters);
        $categories = $this->categoryModel->getAllCategories();
        
        // Affichage de la vue
        require_once 'views/annonces/index.php';
    }
    
    /**
     * Affichage détaillé d'une annonce
     * @param int $id - ID de l'annonce
     */
    public function show($id) {
        $annonce = $this->annonceModel->getAnnonceById($id);
        
        // Vérifier que l'annonce existe
        if (!$annonce) {
            http_response_code(404);
            require_once 'views/errors/404.php';
            return;
        }
        
        require_once 'views/annonces/show.php';
    }
    
    /**
     * Création d'une nouvelle annonce
     */
    public function create() {
        // Vérifier que l'utilisateur est connecté
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $errors = [];
        $categories = $this->categoryModel->getAllCategories();
        
        // Traitement du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération des données du formulaire
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $price = floatval($_POST['price']);
            $location = sanitize($_POST['location']);
            $category_id = intval($_POST['category_id']);
            
            // VALIDATION DES DONNÉES
            if (empty($title)) $errors[] = "Le titre est requis";
            if (empty($description)) $errors[] = "La description est requise";
            if ($price <= 0) $errors[] = "Le prix doit être supérieur à 0";
            if (empty($location)) $errors[] = "La localisation est requise";
            if (empty($category_id)) $errors[] = "La catégorie est requise";
            
            // GESTION DE L'UPLOAD D'IMAGE
            $image_name = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image_name = $this->uploadImage($_FILES['image']);
                if (!$image_name) {
                    $errors[] = "Erreur lors de l'upload de l'image";
                }
            }
            
            // Si pas d'erreur, créer l'annonce
            if (empty($errors)) {
                $data = [
                    'user_id' => getCurrentUser()['id'],
                    'category_id' => $category_id,
                    'title' => $title,
                    'description' => $description,
                    'price' => $price,
                    'location' => $location,
                    'image' => $image_name
                ];
                
                if ($this->annonceModel->createAnnonce($data)) {
                    redirect('/profile?success=1');
                } else {
                    $errors[] = "Erreur lors de la création de l'annonce";
                }
            }
        }
        
        require_once 'views/annonces/create.php';
    }
    
    /**
     * Modification d'une annonce existante
     * @param int $id - ID de l'annonce à modifier
     */
    public function edit($id) {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $annonce = $this->annonceModel->getAnnonceById($id);
        $user = getCurrentUser();
        
        // Vérifier que l'annonce existe ET appartient à l'utilisateur connecté
        if (!$annonce || $annonce['user_id'] != $user['id']) {
            http_response_code(403);
            require_once 'views/errors/403.php';
            return;
        }
        
        $errors = [];
        $categories = $this->categoryModel->getAllCategories();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Même validation que pour la création
            $title = sanitize($_POST['title']);
            $description = sanitize($_POST['description']);
            $price = floatval($_POST['price']);
            $location = sanitize($_POST['location']);
            $category_id = intval($_POST['category_id']);
            
            if (empty($title)) $errors[] = "Le titre est requis";
            if (empty($description)) $errors[] = "La description est requise";
            if ($price <= 0) $errors[] = "Le prix doit être supérieur à 0";
            if (empty($location)) $errors[] = "La localisation est requise";
            if (empty($category_id)) $errors[] = "La catégorie est requise";
            
            // Gestion de l'image (optionnelle en modification)
            $image_name = $annonce['image']; // Garder l'ancienne image par défaut
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $new_image = $this->uploadImage($_FILES['image']);
                if ($new_image) {
                    $image_name = $new_image;
                    // TODO: Supprimer l'ancienne image du serveur
                }
            }
            
            if (empty($errors)) {
                $data = [
                    'category_id' => $category_id,
                    'title' => $title,
                    'description' => $description,
                    'price' => $price,
                    'location' => $location,
                    'image' => $image_name
                ];
                
                if ($this->annonceModel->updateAnnonce($id, $data)) {
                    redirect('/annonces/' . $id . '?success=1');
                } else {
                    $errors[] = "Erreur lors de la modification";
                }
            }
        }
        
        require_once 'views/annonces/edit.php';
    }
    
    /**
     * Suppression d'une annonce
     * @param int $id - ID de l'annonce à supprimer
     */
    public function delete($id) {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $annonce = $this->annonceModel->getAnnonceById($id);
        $user = getCurrentUser();
        
        // Vérifier les droits
        if (!$annonce || $annonce['user_id'] != $user['id']) {
            http_response_code(403);
            return;
        }
        
        // Supprimer l'annonce
        if ($this->annonceModel->deleteAnnonce($id)) {
            // TODO: Supprimer aussi l'image du serveur
            redirect('/profile?deleted=1');
        } else {
            redirect('/profile?error=1');
        }
    }
    
    /**
     * Méthode privée pour gérer l'upload d'images
     * @param array $file - Données du fichier $_FILES
     * @return string|false - Nom du fichier uploadé ou false en cas d'erreur
     */
    private function uploadImage($file) {
        $upload_dir = UPLOAD_PATH;
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Types de fichiers autorisés
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        
        // Vérifications de sécurité
        if (!in_array($file['type'], $allowed_types)) {
            return false; // Type non autorisé
        }
        
        if ($file['size'] > MAX_FILE_SIZE) {
            return false; // Fichier trop volumineux
        }
        
        // Générer un nom unique pour éviter les conflits
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $upload_dir . '/'.$filename;
        
        // Déplacer le fichier uploadé
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filename; // Retourner le nom du fichier
        }
        
        return false;
    }
}
?>