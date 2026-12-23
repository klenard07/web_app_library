<?php
/** Κλάση διαχείρισης δανεισμών και επιστροφών με PDO Transactions. */
class Loan {
    private $conn;

    /** Αρχικοποιεί τη σύνδεση PDO με τη βάση δεδομένων. */
    public function __construct($db) {
        $this->conn = $db;
    }

    /** Ελέγχει ότι η ημερομηνία επιστροφής έχει μορφή YYYY-MM-DD και δεν είναι παρελθοντική. */
    public function isValidDueDate($dueDate) {
        $dateStr = trim((string)$dueDate);
        if (preg_match("/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/", $dateStr, $parts) !== 1) {
            return false;
        }
        if (!checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
            return false;
        }
        return $dateStr >= date("Y-m-d");
    }

    /** Καταχωρεί δανεισμό από ενεργή κράτηση και ενημερώνει τους πίνακες ατομικά. */
    public function createLoanFromReservation($reservationId, $dueDate) {
        $rid = (int)$reservationId;
        $dueStr = trim((string)$dueDate);
        if ($rid <= 0 || !$this->isValidDueDate($dueStr)) {
            return ["success" => false, "message" => "Παρακαλώ επιλέξτε έγκυρη ημερομηνία επιστροφής (από σήμερα και μετά)."];
        }

        try {
            $this->conn->beginTransaction();

            $stmtRes = $this->conn->prepare("SELECT reservation_id, user_id, book_id, status FROM reservations WHERE reservation_id = :rid FOR UPDATE");
            $stmtRes->bindParam(":rid", $rid, PDO::PARAM_INT);
            $stmtRes->execute();
            $res = $stmtRes->fetch(PDO::FETCH_ASSOC);
            if (!$res || $res["status"] !== "active") {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Η κράτηση δεν βρέθηκε ή δεν είναι πλέον ενεργή."];
            }

            $uid = (int)$res["user_id"];
            $bid = (int)$res["book_id"];
            $stmtBook = $this->conn->prepare("SELECT book_id, status FROM books WHERE book_id = :bid FOR UPDATE");
            $stmtBook->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtBook->execute();
            $book = $stmtBook->fetch(PDO::FETCH_ASSOC);

            $activeStatus = "active";
            $stmtChk = $this->conn->prepare("SELECT COUNT(*) AS total FROM loans WHERE book_id = :bid AND status = :status");
            $stmtChk->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtChk->bindParam(":status", $activeStatus, PDO::PARAM_STR);
            $stmtChk->execute();
            $loanRow = $stmtChk->fetch(PDO::FETCH_ASSOC);
            if (!$book || $book["status"] === "borrowed" || (int)$loanRow["total"] > 0) {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Το αντίτυπο είναι ήδη δανεισμένο ή δεν βρέθηκε."];
            }

            $today = date("Y-m-d");
            $sqlIns = "INSERT INTO loans (user_id, book_id, reservation_id, loan_date, due_date, return_date, status)
                       VALUES (:uid, :bid, :rid, :loan_date, :due_date, NULL, :status)";
            $stmtIns = $this->conn->prepare($sqlIns);
            $stmtIns->bindParam(":uid", $uid, PDO::PARAM_INT);
            $stmtIns->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtIns->bindParam(":rid", $rid, PDO::PARAM_INT);
            $stmtIns->bindParam(":loan_date", $today, PDO::PARAM_STR);
            $stmtIns->bindParam(":due_date", $dueStr, PDO::PARAM_STR);
            $stmtIns->bindParam(":status", $activeStatus, PDO::PARAM_STR);
            $stmtIns->execute();

            $fulfilledStatus = "fulfilled";
            $stmtUpdRes = $this->conn->prepare("UPDATE reservations SET status = :status WHERE reservation_id = :rid");
            $stmtUpdRes->bindParam(":status", $fulfilledStatus, PDO::PARAM_STR);
            $stmtUpdRes->bindParam(":rid", $rid, PDO::PARAM_INT);
            $stmtUpdRes->execute();

            $borrowedStatus = "borrowed";
            $stmtUpdBook = $this->conn->prepare("UPDATE books SET status = :status WHERE book_id = :bid");
            $stmtUpdBook->bindParam(":status", $borrowedStatus, PDO::PARAM_STR);
            $stmtUpdBook->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtUpdBook->execute();

            $this->conn->commit();
            return ["success" => true, "message" => "Ο δανεισμός καταχωρήθηκε με επιτυχία."];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ["success" => false, "message" => "Σφάλμα κατά την καταχώριση του δανεισμού."];
        }
    }

    /** Καταχωρεί την επιστροφή ενεργού δανεισμού και επαναφέρει το αντίτυπο σε available. */
    public function returnLoan($loanId) {
        $lid = (int)$loanId;
        if ($lid <= 0) {
            return ["success" => false, "message" => "Μη έγκυρος κωδικός δανεισμού."];
        }

        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("SELECT loan_id, book_id, status FROM loans WHERE loan_id = :lid FOR UPDATE");
            $stmt->bindParam(":lid", $lid, PDO::PARAM_INT);
            $stmt->execute();
            $loan = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$loan || $loan["status"] !== "active") {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Ο δανεισμός δεν βρέθηκε ή έχει ήδη επιστραφεί."];
            }

            $today = date("Y-m-d");
            $returnedStatus = "returned";
            $stmtLoan = $this->conn->prepare("UPDATE loans SET return_date = :rdate, status = :status WHERE loan_id = :lid");
            $stmtLoan->bindParam(":rdate", $today, PDO::PARAM_STR);
            $stmtLoan->bindParam(":status", $returnedStatus, PDO::PARAM_STR);
            $stmtLoan->bindParam(":lid", $lid, PDO::PARAM_INT);
            $stmtLoan->execute();

            $bid = (int)$loan["book_id"];
            $availableStatus = "available";
            $stmtBook = $this->conn->prepare("UPDATE books SET status = :status WHERE book_id = :bid");
            $stmtBook->bindParam(":status", $availableStatus, PDO::PARAM_STR);
            $stmtBook->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtBook->execute();

            $this->conn->commit();
            return ["success" => true, "message" => "Η επιστροφή καταχωρήθηκε και το αντίτυπο είναι ξανά διαθέσιμο."];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ["success" => false, "message" => "Σφάλμα κατά την καταχώριση της επιστροφής."];
        }
    }

    /** Επιστρέφει όλους τους δανεισμούς με στοιχεία μελών και βιβλίων. */
    public function getAllLoans() {
        $sql = "SELECT l.loan_id, l.user_id, l.book_id, l.reservation_id, l.loan_date, l.due_date, l.return_date, l.status AS loan_status,
                       u.username, u.email, b.title, b.author, b.isbn
                FROM loans l
                INNER JOIN users u ON l.user_id = u.user_id
                INNER JOIN books b ON l.book_id = b.book_id
                ORDER BY l.loan_date DESC, l.loan_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Επιστρέφει όλους τους δανεισμούς του συνδεδεμένου μέλους. */
    public function getLoansByUser($userId) {
        $uid = (int)$userId;
        $sql = "SELECT l.loan_id, l.book_id, l.reservation_id, l.loan_date, l.due_date, l.return_date, l.status AS loan_status,
                       b.title, b.author, b.isbn, b.category
                FROM loans l
                INNER JOIN books b ON l.book_id = b.book_id
                WHERE l.user_id = :uid
                ORDER BY l.loan_date DESC, l.loan_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":uid", $uid, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}