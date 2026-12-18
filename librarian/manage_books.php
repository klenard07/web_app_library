<?php
// Πρόσβαση μόνο για συνδεδεμένους Βιβλιοθηκονόμους (role_id = 2)
require_once "../includes/rbac.php";
requireRole(2, "../");

$basePath = "../";
$pageTitle = "Διαχείριση Βιβλίων - Δημοτική Βιβλιοθήκη";
include "../includes/header.php";
?>
<main class="page-container">
    <h1>Διαχείριση Βιβλίων</h1>
    <p>Η λειτουργία προσθήκης, επεξεργασίας και διαγραφής βιβλίων θα υλοποιηθεί στο Μέρος Β της εργασίας.</p>
    <p><a href="../dashboard.php">Επιστροφή στον Πίνακα Ελέγχου</a></p>
</main>
<?php include "../includes/footer.php"; ?>