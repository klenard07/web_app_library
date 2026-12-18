<?php
// Κλάση σύνδεσης με τη βάση δεδομένων (PDO)
class Database {
    private $host = "localhost";
    private $db_name = "db_library";
    private $username = "root";
    private $password = "";
    public $conn;
    // Δημιουργία και επιστροφή σύνδεσης PDO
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
            echo "Σφάλμα σύνδεσης με τη βάση: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>