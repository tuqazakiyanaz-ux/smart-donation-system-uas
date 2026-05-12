<?php

class Donation {

    private $conn;
    private $table = "donations";

    public function __construct($db) {

        $this->conn = $db;
    }

    public function getAll() {

        $query = "SELECT * FROM " . $this->table;

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    public function create($donor_name, $donation_type, $amount, $date) {

        $query = "INSERT INTO " . $this->table . "
                (donor_name, donation_type, amount, donation_date)
                VALUES(:donor_name,:donation_type,:amount,:donation_date)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':donor_name', $donor_name);
        $stmt->bindParam(':donation_type', $donation_type);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':donation_date', $date);

        return $stmt->execute();
    }

    public function delete($id) {

        $query = "DELETE FROM " . $this->table . "
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function update($id, $donor_name, $donation_type, $amount, $date) {

    $query = "UPDATE " . $this->table . "
              SET donor_name=:donor_name,
                  donation_type=:donation_type,
                  amount=:amount,
                  donation_date=:donation_date
              WHERE id=:id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':donor_name', $donor_name);
    $stmt->bindParam(':donation_type', $donation_type);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':donation_date', $date);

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