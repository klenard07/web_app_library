<?php
/** Κλάση επικύρωσης και καθαρισμού δεδομένων φόρμας. */
class Validator {
    /** Καθαρίζει κείμενο εισόδου για φόρμες αυθεντικοποίησης. */
    public function testInput($data) {
        return htmlspecialchars(stripslashes(trim((string)$data)), ENT_QUOTES, "UTF-8");
    }

    /** Ελέγχει ότι το username έχει 4 έως 50 έγκυρους χαρακτήρες. */
    public function isValidUsername($username) {
        return preg_match("/^[a-zA-Z0-9_]{4,50}$/", $username) === 1;
    }

    /** Ελέγχει τη σωστή μορφή διεύθυνσης email. */
    public function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Ελέγχει ότι ο κωδικός πρόσβασης έχει τουλάχιστον 6 χαρακτήρες. */
    public function isValidPassword($password) {
        return !empty($password) && strlen($password) >= 6;
    }

    /** Καθαρίζει κείμενο χωρίς HTML escaping για αποθήκευση στη βάση. */
    public function cleanText($data) {
        return trim(stripslashes((string)$data));
    }

    /** Ελέγχει ότι ο τίτλος βιβλίου δεν είναι κενός και έχει έως 150 χαρακτήρες. */
    public function isValidTitle($title) {
        return $title !== "" && mb_strlen($title, "UTF-8") <= 150;
    }

    /** Ελέγχει ότι ο συγγραφέας δεν είναι κενός και έχει έως 100 χαρακτήρες. */
    public function isValidAuthor($author) {
        return $author !== "" && mb_strlen($author, "UTF-8") <= 100;
    }

    /** Ελέγχει το προαιρετικό πεδίο ISBN (8 έως 20 ψηφία ή παύλες). */
    public function isValidIsbn($isbn) {
        return $isbn === "" || preg_match("/^[0-9\-]{8,20}$/", $isbn) === 1;
    }

    /** Ελέγχει την προαιρετική κατηγορία βιβλίου (έως 50 χαρακτήρες). */
    public function isValidCategory($category) {
        return $category === "" || mb_strlen($category, "UTF-8") <= 50;
    }

    /** Ελέγχει το προαιρετικό έτος έκδοσης (4 ψηφία από 1450 έως επόμενο έτος). */
    public function isValidYear($year) {
        if ($year === "") {
            return true;
        }
        if (preg_match("/^[0-9]{4}$/", $year) !== 1) {
            return false;
        }
        $numYear = (int)$year;
        return $numYear >= 1450 && $numYear <= ((int)date("Y") + 1);
    }
}