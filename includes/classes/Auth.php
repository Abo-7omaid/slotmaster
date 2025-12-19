<?php
class Auth {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Register a new user
     * 
     * @param string $full_name
     * @param string $email
     * @param string $password
     * @param string $role
     * @return array ['status' => bool, 'message' => string]
     */
    public function register($full_name, $email, $password, $role = 'business') {
        // 1. Check if email exists
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['status' => false, 'message' => 'Email already registered.'];
        }

        // 2. Hash password
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // 3. Insert user
        $query = "INSERT INTO " . $this->table . " (full_name, email, password, role) VALUES (:full_name, :email, :password, :role)";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $full_name = htmlspecialchars(strip_tags($full_name));
        $email = htmlspecialchars(strip_tags($email));

        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Registration successful. Please login.'];
        }

        return ['status' => false, 'message' => 'Something went wrong.'];
    }

    /**
     * Login user
     * 
     * @param string $email
     * @param string $password
     * @return array ['status' => bool, 'message' => string]
     */
    public function login($email, $password) {
        $query = "SELECT id, full_name, password, role FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $row['password'])) {
                // Start session if not started
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                // Set session variables
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['full_name'];
                $_SESSION['user_role'] = $row['role'];

                return ['status' => true, 'message' => 'Login successful.'];
            }
        }

        return ['status' => false, 'message' => 'Invalid email or password.'];
    }

    /**
     * Logout user
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
}
