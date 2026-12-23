<?php
/** Κλάση διαχείρισης αντιτύπων βιβλίων στη βάση δεδομένων. */
class Book {
    private $conn;

    /** Αρχικοποιεί τη σύνδεση PDO με τη βάση δεδομένων. */
    public function __construct($db) {
        $this->conn = $db;
    }

    /** Επιστρέφει όλα τα αντίτυπα βιβλίων με προαιρετική αναζήτηση. */
    public function getAllBooks($search = "") {
        if ($search !== "") {
            $sql = "SELECT * FROM books WHERE title LIKE :t1 OR author LIKE :t2 OR category LIKE :t3 OR isbn LIKE :t4 ORDER BY book_id DESC";
            $stmt = $this->conn->prepare($sql);
            $term = "%" . $search . "%";
            $stmt->bindParam(":t1", $term, PDO::PARAM_STR);
            $stmt->bindParam(":t2", $term, PDO::PARAM_STR);
            $stmt->bindParam(":t3", $term, PDO::PARAM_STR);
            $stmt->bindParam(":t4", $term, PDO::PARAM_STR);
        } else {
            $stmt = $this->conn->prepare("SELECT * FROM books ORDER BY book_id DESC");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Επιστρέφει ένα συγκεκριμένο αντίτυπο με βάση το book_id. */
    public function getBookById($bookId) {
        $id = (int)$bookId;
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE book_id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Προσθέτει νέο διαθέσιμο αντίτυπο βιβλίου στον κατάλογο. */
    public function addBook($title, $author, $isbn, $category, $publishYear) {
        $isbnVal = ($isbn === "") ? null : $isbn;
        $catVal = ($category === "") ? null : $category;
        $yearVal = ($publishYear === "") ? null : (int)$publishYear;
        $status = "available";

        try {
            $sql = "INSERT INTO books (title, author, isbn, category, publish_year, status)
                    VALUES (:title, :author, :isbn, :category, :publish_year, :status)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(":author", $author, PDO::PARAM_STR);
            $stmt->bindParam(":isbn", $isbnVal, $isbnVal === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindParam(":category", $catVal, $catVal === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindParam(":publish_year", $yearVal, $yearVal === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindParam(":status", $status, PDO::PARAM_STR);
            $stmt->execute();
            return ["success" => true, "message" => "Το νέο αντίτυπο προστέθηκε με επιτυχία."];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Σφάλμα κατά την προσθήκη του βιβλίου."];
        }
    }

    /** Ενημερώνει τα στοιχεία ενός αντιτύπου χωρίς αλλαγή της κατάστασης status. */
    public function updateBook($bookId, $title, $author, $isbn, $category, $publishYear) {
        $id = (int)$bookId;
        if (!$this->getBookById($id)) {
            return ["success" => false, "message" => "Το αντίτυπο που επιλέξατε δεν βρέθηκε."];
        }

        $isbnVal = ($isbn === "") ? null : $isbn;
        $catVal = ($category === "") ? null : $category;
        $yearVal = ($publishYear === "") ? null : (int)$publishYear;

        try {
            $sql = "UPDATE books SET title = :title, author = :author, isbn = :isbn,
                    category = :category, publish_year = :publish_year WHERE book_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(":author", $author, PDO::PARAM_STR);
            $stmt->bindParam(":isbn", $isbnVal, $isbnVal === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindParam(":category", $catVal, $catVal === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindParam(":publish_year", $yearVal, $yearVal === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return ["success" => true, "message" => "Τα στοιχεία του αντιτύπου ενημερώθηκαν."];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Σφάλμα κατά την ενημέρωση του βιβλίου."];
        }
    }

    /** Διαγράφει ένα αντίτυπο μόνο αν είναι διαθέσιμο και χωρίς ιστορικό. */
    public function deleteBook($bookId) {
        $id = (int)$bookId;
        $book = $this->getBookById($id);
        if (!$book) {
            return ["success" => false, "message" => "Το αντίτυπο που επιλέξατε δεν βρέθηκε."];
        }
        if ($book["status"] !== "available") {
            return ["success" => false, "message" => "Το αντίτυπο δεν μπορεί να διαγραφεί επειδή έχει ενεργή κράτηση ή δανεισμό."];
        }

        try {
            $stmtRes = $this->conn->prepare("SELECT COUNT(*) AS total FROM reservations WHERE book_id = :id");
            $stmtRes->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtRes->execute();
            $resRow = $stmtRes->fetch(PDO::FETCH_ASSOC);

            $stmtLoan = $this->conn->prepare("SELECT COUNT(*) AS total FROM loans WHERE book_id = :id");
            $stmtLoan->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtLoan->execute();
            $loanRow = $stmtLoan->fetch(PDO::FETCH_ASSOC);

            if ((int)$resRow["total"] > 0 || (int)$loanRow["total"] > 0) {
                return ["success" => false, "message" => "Το αντίτυπο δεν μπορεί να διαγραφεί επειδή συνδέεται με ιστορικό κρατήσεων ή δανεισμών."];
            }

            $stmtDel = $this->conn->prepare("DELETE FROM books WHERE book_id = :id");
            $stmtDel->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtDel->execute();
            return ["success" => true, "message" => "Το αντίτυπο διαγράφηκε με επιτυχία."];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Σφάλμα κατά τη διαγραφή του αντιτύπου."];
        }
    }
}