<?php
/**
 * POINT D'ENTRÉE PRINCIPAL
 * Toutes les requêtes passent par ce fichier grâce au .htaccess
 */

session_start();


// CHARGEMENT DES FICHIERS DE CONFIGURATION
require_once 'config/config.php';
require_once 'config/database.php';

// CHARGEMENT DES MODÈLES
require_once 'models/User.php';
require_once 'models/Annonce.php';
require_once 'models/Category.php';

// CHARGEMENT DES CONTRÔLEURS
require_once 'controllers/UserController.php';
require_once 'controllers/AnnonceController.php';

// INITIALISATION DE LA BASE DE DONNÉES
$database = new Database();
$db = $database->getConnection();

// Vérifier la connexion DB
if (!$db) {
    die("Erreur de connexion à la base de données");
}

// INITIALISATION DES MODÈLES
$userModel = new User($db);
$annonceModel = new Annonce($db);
$categoryModel = new Category($db);

// INITIALISATION DES CONTRÔLEURS
$userController = new UserController($userModel, $annonceModel);
$annonceController = new AnnonceController($annonceModel, $categoryModel);

// ROUTAGE - Analyser l'URL demandée
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Supprimer le chemin de base si votre site est dans un sous-dossier
$basePath = '/boncoin3';  // Modifier selon votre installation
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

// TABLE DE ROUTAGE - Associer URLs aux actions
switch (true) {
    // PAGE D'ACCUEIL
    case $path === '/' || $path === '':
        $annonceController->index();
        break;
        
    // LISTE DES ANNONCES (même chose que l'accueil)
    case $path === '/annonces':
        $annonceController->index();
        break;
        
    // CRÉER UNE ANNONCE
    case $path === '/annonces/create':
        $annonceController->create();
        break;
        
    // AFFICHER UNE ANNONCE (URL: /annonces/123)
    case preg_match('/^\/annonces\/(\d+)$/', $path, $matches):
        $annonceController->show($matches[1]);
        break;
        
    // MODIFIER UNE ANNONCE (URL: /annonces/123/edit)
    case preg_match('/^\/annonces\/(\d+)\/edit$/', $path, $matches):
        $annonceController->edit($matches[1]);
        break;
        
    // SUPPRIMER UNE ANNONCE (URL: /annonces/123/delete)
    case preg_match('/^\/annonces\/(\d+)\/delete$/', $path, $matches):
        $annonceController->delete($matches[1]);
        break;
        
    // INSCRIPTION
    case $path === '/register':
        $userController->register();
        break;
        
    // CONNEXION
    case $path === '/login':
        $userController->login();
        break;
        
    // DÉCONNEXION
    case $path === '/logout':
        $userController->logout();
        break;
        
    // PROFIL UTILISATEUR
    case $path === '/profile':
        $userController->profile();
        break;
        
    // PAGE NON TROUVÉE
    default:
        http_response_code(404);
        $title = "Page non trouvée";
        require_once 'views/errors/404.php';
        break;
}
?>