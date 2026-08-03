<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password, $role) {
        $sql = "SELECT * FROM users WHERE email=? AND password=? AND role=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $email, $password, $role);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>