<?php
// Έναρξη session αν δεν έχει ξεκινήσει ήδη
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/** Ανακατευθύνει στο login αν ο χρήστης δεν είναι συνδεδεμένος. */
function requireLogin($basePath = "") {
    if (!isset($_SESSION["user_id"])) {
        header("Location: " . $basePath . "login.php");
        exit();
    }
}
/** Ελέγχει αν ο χρήστης έχει τον απαιτούμενο ρόλο, αλλιώς επιστρέφει 403. */
function requireRole($requiredRoleId, $basePath = "") {
    requireLogin($basePath);

    if (!isset($_SESSION["role_id"]) || (int)$_SESSION["role_id"] !== (int)$requiredRoleId) {
        http_response_code(403);
        echo "Forbidden Action";
        exit();
    }
}
?>