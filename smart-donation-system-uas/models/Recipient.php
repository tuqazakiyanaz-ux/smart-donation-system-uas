<?php

class Recipient  {

    private $conn;
    private $table = "recipients";

    public function __construct($db) {

        $this->conn = $db;
    }

    public function getAll() {

        $query = "SELECT * FROM " . $this->table;

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    public function create($nik, $name, $address, $phone, $status) {

        $query = "INSERT INTO " . $this->table . "
                (nik,name,address,phone,status)
                VALUES(:nik,:name,:address,:phone,:status)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nik', $nik);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    public function delete($id) {

        $query = "DELETE FROM " . $this->table . "
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function update($id, $nik, $name, $address, $phone, $status) {

    $query = "UPDATE " . $this->table . "
              SET nik=:nik,
                  name=:name,
                  address=:address,
                  phone=:phone,
                  status=:status
              WHERE id=:id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nik', $nik);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':status', $status);

    return $stmt->execute();
}

public function getById($id) {

    $query = "SELECT * FROM " . $this->table . "
              WHERE id=:id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':id', $id);

    $stmt->execute();

    return $stmt;
}
}

?>