<?php
/** Διαχειρίζεται την εγγραφή και τη σύνδεση χρηστών. */
class Auth {
    private $conn;
    /** Αποθηκεύει τη σύνδεση PDO. */
    public function __construct($db) {
        $this->conn = $db;
    }
    /** Καταχωρεί νέο χρήστη μετά από έλεγχο ρόλου, κωδικού και διπλοτύπων. */
    public function register($username, $email, $password, $role, $reg_code) {
        // Έλεγχος αντιστοιχίας ρόλου και ειδικού κωδικού
        $role_id = 0;

        if ($role == "member" && $reg_code === "MEMB2026") {
            $role_id = 1;
        } elseif ($role == "librarian" && $reg_code === "LIBR2026") {
            $role_id = 2;
        } else {
            return [
                "success" => false,
                "message" => "Ο ειδικός κωδικός εγγραφής είναι λάθος ή δεν ταιριάζει με τον ρόλο."
            ];
        }

        try {
            // Έλεγχος αν υπάρχει ήδη το username ή το email στη βάση
            $checkSql = "SELECT user_id, username, email FROM users WHERE username = :username OR email = :email";
            $checkStmt = $this->conn->prepare($checkSql);
            $checkStmt->bindParam(":username", $username);
            $checkStmt->bindParam(":email", $email);
            $checkStmt->execute();
            $existingUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($existingUser) {
                if (strtolower($existingUser["email"]) == strtolower($email)) {
                    return [
                        "success" => false,
                        "message" => "Υπάρχει ήδη λογαριασμός με αυτό το email."
                    ];
                }
                return [
                    "success" => false,
                    "message" => "Αυτό το username χρησιμοποιείται ήδη."
                ];
            }
            // Κρυπτογράφηση κωδικού πρόσβασης με hash
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // Εισαγωγή νέου χρήστη στον πίνακα users
            $sql = "INSERT INTO users (username, email, password, role_id)
                    VALUES (:username, :email, :password, :role_id)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $hashed_password);
            $stmt->bindParam(":role_id", $role_id);
            $stmt->execute();

            return [
                "success" => true,
                "message" => "Η εγγραφή ολοκληρώθηκε με επιτυχία."
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => "Παρουσιάστηκε σφάλμα κατά την εγγραφή. Δοκιμάστε ξανά."
            ];
        }
    }
    /** Ελέγχει τα στοιχεία σύνδεσης και επιστρέφει τον χρήστη ή false. */
    public function login($email, $password) {
        try {
            $sql = "SELECT user_id, username, email, password, role_id FROM users WHERE email = :email";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":email", $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            // Έλεγχος αν βρέθηκε ο χρήστης και αν ταιριάζει το password
            if ($user && password_verify($password, $user["password"])) {
                return $user;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>