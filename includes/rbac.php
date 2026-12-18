<?php
// Έναρξη session αν δεν έχει ξεκινήσει ήδη
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Έλεγχος ότι ο χρήστης είναι συνδεδεμένος
function requireLogin($basePath = "") {
    if (!isset($_SESSION["user_id"])) {
        header("Location: " . $basePath . "login.php");
        exit();
    }
}
// Έλεγχος ότι ο χρήστης έχει τον σωστό ρόλο
function requireRole($requiredRoleId, $basePath = "") {
    requireLogin($basePath);

    if (!isset($_SESSION["role_id"]) || (int)$_SESSION["role_id"] !== (int)$requiredRoleId) {
        http_response_code(403);
        echo "Forbidden Action";
        exit();
    }
}
?>