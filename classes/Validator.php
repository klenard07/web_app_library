<?php
/** Καθαρισμός και έλεγχος πεδίων φόρμας. */
class Validator {
    /** Καθαρίζει απλό κείμενο από κενά και ειδικούς χαρακτήρες. */
    public function testInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    /** Ελέγχει ότι το username έχει 4 έως 50 έγκυρους χαρακτήρες. */
    public function isValidUsername($username) {
        return preg_match("/^[a-zA-Z0-9_]{4,50}$/", $username) === 1;
    }
    /** Ελέγχει αν το email έχει σωστή μορφή. */
    public function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    /** Ελέγχει ότι ο κωδικός έχει τουλάχιστον 6 χαρακτήρες. */
    public function isValidPassword($password) {
        return !empty($password) && strlen($password) >= 6;
    }
}
?>