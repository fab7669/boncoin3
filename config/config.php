<?php
/**
 * Configuration générale de l'application
 */

// URL de base du site - À MODIFIER selon votre environnement
define('BASE_URL', 'http://localhost/boncoin3');

// Dossier d'upload des images
define('UPLOAD_PATH', 'uploads');

// Taille maximale des fichiers (5MB)
define('MAX_FILE_SIZE', 5000000);

// Démarrage de session si pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * FONCTIONS UTILITAIRES
 */

/**
 * Vérifier si un utilisateur est connecté
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user']);
}

/**
 * Récupérer l'utilisateur connecté
 * @return array|null
 */
function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Rediriger vers une URL
 * @param string $url
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

/**
 * Nettoyer les données utilisateur (sécurité)
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * NOUVELLE FONCTION : Affichage sécurisé d'une valeur
 * @param array $array
 * @param string $key
 * @param string $default
 * @return string
 */
function safeDisplay($array, $key, $default = '') {
    return isset($array[$key]) && !empty($array[$key]) ? htmlspecialchars($array[$key]) : $default;
}

/**
 * NOUVELLE FONCTION : Vérifier qu'une clé existe et n'est pas vide
 * @param array $array
 * @param string $key
 * @return bool
 */
function hasValue($array, $key) {
    return isset($array[$key]) && !empty($array[$key]);
}
?>