<?php
// Πρόσβαση μόνο για συνδεδεμένα Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");

$basePath = "../";
$pageTitle = "Οι Δανεισμοί μου - Δημοτική Βιβλιοθήκη";
include "../includes/header.php";
?>
<main class="page-container">
    <h1>Οι Δανεισμοί μου</h1>
    <p>Η λειτουργία προβολής ενεργών δανεισμών και ιστορικού θα υλοποιηθεί στο Μέρος Β της εργασίας.</p>
    <p><a href="../dashboard.php">Επιστροφή στον Πίνακα Ελέγχου</a></p>
</main>
<?php include "../includes/footer.php"; ?>