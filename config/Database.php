<?php
/** Σύνδεση με τη βάση δεδομένων μέσω PDO. */
class Database {
    private $host = "localhost";
    private $db_name = "db_library";
    private $username = "root";
    private $password = "";
    public $conn;
    /** Επιστρέφει τη σύνδεση με τη βάση ή null σε σφάλμα. */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $this->conn = null;
        }
        return $this->conn;
    }
}
?>