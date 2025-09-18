<?php
require_once 'config/config.php';

/**
 * Contrôleur User
 * Gère l'inscription, connexion, profil utilisateur
 */
class UserController {
    private $userModel;
    private $annonceModel;
    
    public function __construct($userModel, $annonceModel = null) {
        $this->userModel = $userModel;
        $this->annonceModel = $annonceModel;
    }
    
    /**
     * Page d'inscription
     */
    public function register() {
        $errors = [];
        
        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération et nettoyage des données
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $phone = sanitize($_POST['phone']);
            
            // VALIDATION DES DONNÉES
            if (empty($username)) {
                $errors[] = "Le nom d'utilisateur est requis";
            } elseif ($this->userModel->usernameExists($username)) {
                $errors[] = "Ce nom d'utilisateur existe déjà";
            }
            
            if (empty($email)) {
                $errors[] = "L'email est requis";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format d'email invalide";
            } elseif ($this->userModel->emailExists($email)) {
                $errors[] = "Cet email existe déjà";
            }
            
            if (empty($password)) {
                $errors[] = "Le mot de passe est requis";
            } elseif (strlen($password) < 6) {
                $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
            }
            
            if ($password !== $confirm_password) {
                $errors[] = "Les mots de passe ne correspondent pas";
            }
            
            // Si pas d'erreur, créer l'utilisateur
            if (empty($errors)) {
                if ($this->userModel->register($username, $email, $password, $phone)) {
                    redirect('/login?success=1');
                } else {
                    $errors[] = "Erreur lors de l'inscription";
                }
            }
        }
        
        // Afficher la vue d'inscription
        require_once 'views/users/register.php';
    }
    
    /**
     * Page de connexion
     */
    public function login() {
        $errors = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            
            if (empty($email) || empty($password)) {
                $errors[] = "Tous les champs sont requis";
            } else {
                // Tentative de connexion
                $user = $this->userModel->login($email, $password);
                if ($user) {
                    // Stocker l'utilisateur en session
                    $_SESSION['user'] = $user;
                    redirect('/');
                } else {
                    $errors[] = "Email ou mot de passe incorrect";
                }
            }
        }
        
        require_once 'views/users/login.php';
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        redirect('/');
    }
    
    /**
     * Page de profil utilisateur
     */
    public function profile() {
        // Vérifier que l'utilisateur est connecté
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $currentUser = getCurrentUser();
        
        // CORRECTION : Récupérer les informations complètes depuis la base
        $user = $this->userModel->getUserById($currentUser['id']);
        
        // Vérifier que l'utilisateur existe toujours en base
        if (!$user) {
            // Utilisateur supprimé, déconnecter
            session_destroy();
            redirect('/login');
        }
        
        // Récupérer les annonces de l'utilisateur
        $annonces = $this->annonceModel ? $this->annonceModel->getUserAnnonces($user['id']) : [];
        
        require_once 'views/users/profile.php';
    }
    
    
}
?>