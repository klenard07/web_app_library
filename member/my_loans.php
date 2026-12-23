<?php
// Πρόσβαση μόνο για συνδεδεμένα Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");

$basePath = "../";
$pageTitle = "Οι Δανεισμοί μου - Βιβλιοθήκη";
$isDashboardPage = true;
include "../includes/header.php";
?>
<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-journal-text" aria-hidden="true"></i> Οι Δανεισμοί μου</h1>
        <span class="badge badge-role-member">Μέλος</span>
    </div>
    <div class="empty-state">
        <i class="bi bi-journal-text" aria-hidden="true"></i>
        <p>Η προβολή ενεργών δανεισμών, ημερομηνιών επιστροφής και ιστορικού θα υλοποιηθεί στο επόμενο στάδιο.</p>
    </div>
    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Επιστροφή στον Πίνακα Ελέγχου</a>
    </div>
</main>
<?php include "../includes/footer.php"; ?>
