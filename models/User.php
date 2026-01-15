<?php
require_once __DIR__ . '/../core/Database.php';

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function create($email, $password, $role_id) {
        $stmt = $this->conn->prepare("INSERT INTO users (email, password, role_id) VALUES (?, ?, ?)");
        return $stmt->execute([$email, $password, $role_id]);
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("
            SELECT u.*, r.name as role 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
