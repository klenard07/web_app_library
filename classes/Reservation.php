<?php
/** Κλάση διαχείρισης κρατήσεων αντιτύπων βιβλίων με PDO Transactions. */
class Reservation {
    private $conn;

    /** Αρχικοποιεί τη σύνδεση PDO με τη βάση δεδομένων. */
    public function __construct($db) {
        $this->conn = $db;
    }

    /** Δημιουργεί νέα κράτηση και ενημερώνει την κατάσταση του αντιτύπου σε reserved. */
    public function createReservation($userId, $bookId) {
        $uid = (int)$userId;
        $bid = (int)$bookId;
        if ($uid <= 0 || $bid <= 0) {
            return ["success" => false, "message" => "Μη έγκυρα στοιχεία κράτησης."];
        }

        try {
            $this->conn->beginTransaction();

            $stmtBook = $this->conn->prepare("SELECT book_id, status FROM books WHERE book_id = :bid FOR UPDATE");
            $stmtBook->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtBook->execute();
            $book = $stmtBook->fetch(PDO::FETCH_ASSOC);

            if (!$book) {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Το αντίτυπο που επιλέξατε δεν βρέθηκε."];
            }
            if ($book["status"] !== "available") {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Το αντίτυπο δεν είναι διαθέσιμο για κράτηση."];
            }

            $activeStatus = "active";
            $stmtRes = $this->conn->prepare("SELECT COUNT(*) AS total FROM reservations WHERE book_id = :bid AND status = :status");
            $stmtRes->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtRes->bindParam(":status", $activeStatus, PDO::PARAM_STR);
            $stmtRes->execute();
            $resRow = $stmtRes->fetch(PDO::FETCH_ASSOC);

            $stmtLoan = $this->conn->prepare("SELECT COUNT(*) AS total FROM loans WHERE book_id = :bid AND status = :status");
            $stmtLoan->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtLoan->bindParam(":status", $activeStatus, PDO::PARAM_STR);
            $stmtLoan->execute();
            $loanRow = $stmtLoan->fetch(PDO::FETCH_ASSOC);

            if ((int)$resRow["total"] > 0 || (int)$loanRow["total"] > 0) {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Το αντίτυπο έχει ήδη ενεργή κράτηση ή δανεισμό."];
            }

            $stmtIns = $this->conn->prepare("INSERT INTO reservations (user_id, book_id, status) VALUES (:uid, :bid, :status)");
            $stmtIns->bindParam(":uid", $uid, PDO::PARAM_INT);
            $stmtIns->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtIns->bindParam(":status", $activeStatus, PDO::PARAM_STR);
            $stmtIns->execute();

            $reservedStatus = "reserved";
            $stmtUpd = $this->conn->prepare("UPDATE books SET status = :status WHERE book_id = :bid");
            $stmtUpd->bindParam(":status", $reservedStatus, PDO::PARAM_STR);
            $stmtUpd->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtUpd->execute();

            $this->conn->commit();
            return ["success" => true, "message" => "Η κράτηση του αντιτύπου καταχωρήθηκε με επιτυχία."];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ["success" => false, "message" => "Σφάλμα κατά την καταχώριση της κράτησης."];
        }
    }

    /** Ακυρώνει ενεργή κράτηση του μέλους και επαναφέρει το αντίτυπο σε available. */
    public function cancelReservation($reservationId, $userId) {
        $rid = (int)$reservationId;
        $uid = (int)$userId;
        if ($rid <= 0 || $uid <= 0) {
            return ["success" => false, "message" => "Μη έγκυρα στοιχεία ακύρωσης."];
        }

        try {
            $this->conn->beginTransaction();

            $sql = "SELECT reservation_id, book_id, status FROM reservations WHERE reservation_id = :rid AND user_id = :uid FOR UPDATE";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":rid", $rid, PDO::PARAM_INT);
            $stmt->bindParam(":uid", $uid, PDO::PARAM_INT);
            $stmt->execute();
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$reservation) {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Η κράτηση δεν βρέθηκε στον λογαριασμό σας."];
            }
            if ($reservation["status"] !== "active") {
                $this->conn->rollBack();
                return ["success" => false, "message" => "Μόνο οι ενεργές κρατήσεις μπορούν να ακυρωθούν."];
            }

            $cancelledStatus = "cancelled";
            $stmtCancel = $this->conn->prepare("UPDATE reservations SET status = :status WHERE reservation_id = :rid");
            $stmtCancel->bindParam(":status", $cancelledStatus, PDO::PARAM_STR);
            $stmtCancel->bindParam(":rid", $rid, PDO::PARAM_INT);
            $stmtCancel->execute();

            $availableStatus = "available";
            $bid = (int)$reservation["book_id"];
            $stmtBook = $this->conn->prepare("UPDATE books SET status = :status WHERE book_id = :bid");
            $stmtBook->bindParam(":status", $availableStatus, PDO::PARAM_STR);
            $stmtBook->bindParam(":bid", $bid, PDO::PARAM_INT);
            $stmtBook->execute();

            $this->conn->commit();
            return ["success" => true, "message" => "Η κράτηση ακυρώθηκε και το αντίτυπο είναι ξανά διαθέσιμο."];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ["success" => false, "message" => "Σφάλμα κατά την ακύρωση της κράτησης."];
        }
    }

    /** Επιστρέφει όλες τις κρατήσεις του συνδεδεμένου μέλους με στοιχεία βιβλίου. */
    public function getReservationsByUser($userId) {
        $uid = (int)$userId;
        $sql = "SELECT r.reservation_id, r.book_id, r.reservation_date, r.status AS reservation_status,
                       b.title, b.author, b.isbn, b.category
                FROM reservations r
                INNER JOIN books b ON r.book_id = b.book_id
                WHERE r.user_id = :uid
                ORDER BY r.reservation_date DESC, r.reservation_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":uid", $uid, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Επιστρέφει όλες τις κρατήσεις μελών για προβολή από τον βιβλιοθηκονόμο. */
    public function getAllReservations() {
        $sql = "SELECT r.reservation_id, r.user_id, r.book_id, r.reservation_date, r.status AS reservation_status,
                       u.username, u.email, b.title, b.author, b.isbn
                FROM reservations r
                INNER JOIN users u ON r.user_id = u.user_id
                INNER JOIN books b ON r.book_id = b.book_id
                ORDER BY r.reservation_date DESC, r.reservation_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}