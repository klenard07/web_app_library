<?php
// Πρόσβαση μόνο για συνδεδεμένα Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");

$basePath = "../";
$pageTitle = "Οι Κρατήσεις μου - Βιβλιοθήκη";
$isDashboardPage = true;
include "../includes/header.php";
?>
<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-bookmark-check" aria-hidden="true"></i> Οι Κρατήσεις μου</h1>
        <span class="badge badge-role-member">Μέλος</span>
    </div>
    <div class="empty-state">
        <i class="bi bi-bookmark-check" aria-hidden="true"></i>
        <p>Η προβολή και η ακύρωση των κρατήσεών σας θα υλοποιηθούν στο επόμενο στάδιο.</p>
    </div>
    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Επιστροφή στον Πίνακα Ελέγχου</a>
    </div>
</main>
<?php include "../includes/footer.php"; ?>
