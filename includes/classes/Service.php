<?php
class Service {
    private $conn;
    private $table = 'services';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Get all services for a user
     */
    public function getAll($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Add a new service
     */
    public function create($user_id, $data) {
        $query = "INSERT INTO " . $this->table . " (user_id, name, description, duration_minutes, price) 
                  VALUES (:user_id, :name, :desc, :duration, :price)";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $name = htmlspecialchars(strip_tags($data['name']));
        $desc = htmlspecialchars(strip_tags($data['description']));
        $duration = (int) $data['duration'];
        $price = (float) $data['price'];

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':price', $price);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Service added successfully.'];
        }
        return ['status' => false, 'message' => 'Error adding service.'];
    }

    /**
     * Delete a service
     */
    public function delete($id, $user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $user_id);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Service deleted.'];
        }
        return ['status' => false, 'message' => 'Error deleting service.'];
    }
}
