<?php
/**
 * Modèle User - Gestion des utilisateurs
 * Contient toutes les méthodes pour manipuler les données utilisateur
 */
class User {
    private $conn;                           // Connexion à la base
    private $table_name = "users";          // Nom de la table

    /**
     * Constructeur - Reçoit la connexion DB
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Inscrire un nouvel utilisateur
     * @param string $username
     * @param string $email  
     * @param string $password
     * @param string $phone
     * @return bool
     */
    public function register($username, $email, $password, $phone = '') {
        // Requête SQL préparée (sécurisée contre injection SQL)
        $query = "INSERT INTO " . $this->table_name . " 
                  (username, email, password, phone) 
                  VALUES (:username, :email, :password, :phone)";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash sécurisé du mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Liaison des paramètres (évite injection SQL)
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":phone", $phone);
        
        // Exécution et retour du résultat
        return $stmt->execute();
    }

    /**
     * Connecter un utilisateur
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function login($email, $password) {
        $query = "SELECT id, username, email, password FROM " . $this->table_name . " 
                  WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Vérification du mot de passe hashé
            if (password_verify($password, $row['password'])) {
                // Retourner les infos utilisateur (sans le mot de passe)
                return [
                    'id' => $row['id'],
                    'username' => $row['username'],
                    'email' => $row['email']
                ];
            }
        }
        return false;
    }

    /**
     * Récupérer un utilisateur par son ID
     * @param int $id
     * @return array|false
     */
    public function getUserById($id) {
        $query = "SELECT id, username, email, phone, created_at FROM " . $this->table_name . " 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Retourner false si aucun utilisateur trouvé
        return $result ? $result : false;
    }

    /**
     * Vérifier si un email existe déjà
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    /**
     * Vérifier si un nom d'utilisateur existe déjà
     * @param string $username
     * @return bool
     */
    public function usernameExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
}
?>