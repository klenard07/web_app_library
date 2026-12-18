<?php
// Κλάση για καθαρισμό και έλεγχο δεδομένων φόρμας
class Validator {
    // Καθαρισμός απλού κειμένου (όχι για password)
    public function testInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    // Έλεγχος username: γράμματα, αριθμοί ή _ (4 έως 50 χαρακτήρες)
    public function isValidUsername($username) {
        return preg_match("/^[a-zA-Z0-9_]{4,50}$/", $username) === 1;
    }
    // Έλεγχος εγκυρότητας email
    public function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    // Έλεγχος ότι ο κωδικός έχει τουλάχιστον 6 χαρακτήρες
    public function isValidPassword($password) {
        return !empty($password) && strlen($password) >= 6;
    }
}
?>