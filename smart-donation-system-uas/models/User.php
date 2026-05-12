<?php

class User {

    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {

        $query = "SELECT * FROM " . $this->table . "
                  WHERE email=:email AND password=:password";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', md5($password));

        $stmt->execute();

        return $stmt;
    }
}
?>