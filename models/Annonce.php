<?php
/**
 * Modèle Annonce - Gestion des annonces
 * CRUD complet : Create, Read, Update, Delete
 */
class Annonce {
    private $conn;
    private $table_name = "annonces";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Créer une nouvelle annonce
     * @param array $data - Données de l'annonce
     * @return bool
     */
    public function createAnnonce($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, category_id, title, description, price, location, image) 
                  VALUES (:user_id, :category_id, :title, :description, :price, :location, :image)";
        
        $stmt = $this->conn->prepare($query);
        
        // Liaison de tous les paramètres
        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":category_id", $data['category_id']);
        $stmt->bindParam(":title", $data['title']);
        $stmt->bindParam(":description", $data['description']);
        $stmt->bindParam(":price", $data['price']);
        $stmt->bindParam(":location", $data['location']);
        $stmt->bindParam(":image", $data['image']);
        
        return $stmt->execute();
    }

    /**
     * Récupérer toutes les annonces avec filtres
     * @param array $filters - Critères de recherche
     * @return array
     */
    
public function getAllAnnonces($filters = []) {
        try {
            
            $query = "SELECT a.*, c.name as category_name 
                     FROM annonces a 
                     LEFT JOIN categories c ON a.category_id = c.id 
                     WHERE a.status = 'active'";
            
            $params = [];
            
            // Filtres
            if (!empty($filters['category_id'])) {
                $query .= " AND a.category_id = :category_id";
                $params[':category_id'] = $filters['category_id'];
            }
            
            if (!empty($filters['search'])) {
                $query .= " AND (a.title LIKE :search OR a.description LIKE :search)";
                $params[':search'] = '%' . $filters['search'] . '%';
            }
            
            if (!empty($filters['price_min'])) {
                $query .= " AND a.price >= :price_min";
                $params[':price_min'] = $filters['price_min'];
            }
            
            if (!empty($filters['price_max'])) {
                $query .= " AND a.price <= :price_max";
                $params[':price_max'] = $filters['price_max'];
            }
            
            if (!empty($filters['location'])) {
                $query .= " AND a.location LIKE :location";
                $params[':location'] = '%' . $filters['location'] . '%';
            }
            
            $query .= " ORDER BY a.created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            
            // Lier les paramètres
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Erreur getAllAnnonces: " . $e->getMessage());
            return [];
        }
    }



    public function getAnnonceById($id) {
        $query = "SELECT a.*, u.username, u.phone, c.name as category_name
                  FROM " . $this->table_name . " a
                  LEFT JOIN users u ON a.user_id = u.id
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE a.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les annonces d'un utilisateur
     * @param int $user_id
     * @return array
     */
    public function getUserAnnonces($user_id) {
        $query = "SELECT a.*, c.name as category_name
                  FROM " . $this->table_name . " a
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE a.user_id = :user_id
                  ORDER BY a.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mettre à jour une annonce
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateAnnonce($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, description = :description, price = :price, 
                      location = :location, category_id = :category_id";
        
        // Ajouter l'image seulement si fournie
        if (!empty($data['image'])) {
            $query .= ", image = :image";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":title", $data['title']);
        $stmt->bindParam(":description", $data['description']);
        $stmt->bindParam(":price", $data['price']);
        $stmt->bindParam(":location", $data['location']);
        $stmt->bindParam(":category_id", $data['category_id']);
        
        if (!empty($data['image'])) {
            $stmt->bindParam(":image", $data['image']);
        }
        
        return $stmt->execute();
    }

    /**
     * Supprimer une annonce
     * @param int $id
     * @return bool
     */
    public function deleteAnnonce($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
}
?>