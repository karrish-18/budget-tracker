<?php
// class/user.php
class User {
    private $db;

    public function __construct($db_conn) {
        $this->db = $db_conn;
    }

    // Function to register a new user
    public function register($name, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $email, $hashed_password]);
    }
}
?>