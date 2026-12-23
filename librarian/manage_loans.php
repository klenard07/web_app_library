<?php
// Πρόσβαση μόνο για συνδεδεμένους Βιβλιοθηκονόμους (role_id = 2)
require_once "../includes/rbac.php";
requireRole(2, "../");

$basePath = "../";
$pageTitle = "Διαχείριση Δανεισμών - Βιβλιοθήκη";
$isDashboardPage = true;
include "../includes/header.php";
?>
<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-arrow-left-right" aria-hidden="true"></i> Διαχείριση Δανεισμών</h1>
        <span class="badge badge-role-librarian">Βιβλιοθηκονόμος</span>
    </div>
    <div class="empty-state">
        <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
        <p>Η παρακολούθηση δανεισμών και η καταχώριση επιστροφών θα υλοποιηθούν στο επόμενο στάδιο.</p>
    </div>
    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Επιστροφή στον Πίνακα Ελέγχου</a>
    </div>
</main>
<?php include "../includes/footer.php"; ?>
