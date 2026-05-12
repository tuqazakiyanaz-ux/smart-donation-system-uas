<?php

class Distribution {

    private $conn;
    private $table = "distributions";

    public function __construct($db) {

        $this->conn = $db;
    }

    public function distribute($recipient_id, $donation_id, $date, $notes) {

        $query = "INSERT INTO " . $this->table . "
                (recipient_id, donation_id, distribution_date, notes)
                VALUES(:recipient_id,:donation_id,:distribution_date,:notes)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':recipient_id', $recipient_id);
        $stmt->bindParam(':donation_id', $donation_id);
        $stmt->bindParam(':distribution_date', $date);
        $stmt->bindParam(':notes', $notes);

        return $stmt->execute();
    }

    public function getAll() {

        $query = "SELECT d.id,
                         r.name AS recipient,
                         dn.donor_name,
                         dn.amount,
                         d.distribution_date,
                         d.notes

                  FROM distributions d

                  JOIN recipients r
                  ON d.recipient_id = r.id

                  JOIN donations dn
                  ON d.donation_id = dn.id";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    public function delete($id) {

        $query = "DELETE FROM " . $this->table . "
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}

?>