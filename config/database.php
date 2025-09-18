<?php
/**
 * Classe pour gérer la connexion à la base de données
 * Utilise PDO pour une connexion sécurisée
 */
class Database {
    // Paramètres de connexion - À MODIFIER selon votre environnement
    private $host = "localhost";              // Serveur MySQL
    private $db_name = "boncoin3";           // Nom de la base
    private $username = "root";               // Utilisateur MySQL
    private $password = "";                   // Mot de passe MySQL (vide sur WAMP)
    public $conn;                            // Objet de connexion

    /**
     * Créer la connexion PDO
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // Création de la connexion PDO avec options de sécurité
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            
            // Configuration pour UTF-8
            $this->conn->exec("set names utf8");
            
            // Mode d'erreur : exceptions (pour détecter les erreurs SQL)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            echo "Erreur de connexion: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>