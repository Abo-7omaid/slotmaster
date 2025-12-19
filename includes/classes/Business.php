<?php
class Business {
    private $conn;
    private $table = 'business_profiles';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Get business profile by user ID
     */
    public function getProfile($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create or Update Business Profile
     */
    public function saveProfile($user_id, $data) {
        // Check if profile exists
        $existing = $this->getProfile($user_id);

        if ($existing) {
            // Update
            $query = "UPDATE " . $this->table . " 
                      SET business_name = :name, 
                          slug = :slug, 
                          description = :desc, 
                          phone = :phone, 
                          address = :address 
                      WHERE user_id = :user_id";
        } else {
            // Create
            $query = "INSERT INTO " . $this->table . " 
                      (user_id, business_name, slug, description, phone, address) 
                      VALUES (:user_id, :name, :slug, :desc, :phone, :address)";
        }

        $stmt = $this->conn->prepare($query);

        // Clean Data
        $name = htmlspecialchars(strip_tags($data['business_name']));
        $slug = $this->createSlug($name); // Auto-generate slug from name
        $desc = htmlspecialchars(strip_tags($data['description']));
        $phone = htmlspecialchars(strip_tags($data['phone']));
        $address = htmlspecialchars(strip_tags($data['address']));

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Profile saved successfully.'];
        }
        return ['status' => false, 'message' => 'Error saving profile.'];
    }

    private function createSlug($string) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        return $slug . '-' . rand(1000, 9999); // Append random number to ensure uniqueness for now
    }
}
