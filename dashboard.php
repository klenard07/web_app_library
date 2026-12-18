<?php
// Έλεγχος ότι ο χρήστης είναι συνδεδεμένος
require_once "includes/rbac.php";
requireLogin("");

$basePath = "";
$pageTitle = "Πίνακας Ελέγχου - Δημοτική Βιβλιοθήκη";
// Προσδιορισμός ρόλου και επιλογών μενού ανάλογα με το role_id
$roleName = "Μέλος";
$menuItems = [
    "Κατάλογος Βιβλίων" => "member/catalog.php",
    "Οι Κρατήσεις μου" => "member/my_reservations.php",
    "Οι Δανεισμοί μου" => "member/my_loans.php"
];

if ((int)$_SESSION["role_id"] === 2) {
    $roleName = "Βιβλιοθηκονόμος";
    $menuItems = [
        "Διαχείριση Βιβλίων" => "librarian/manage_books.php",
        "Όλες οι Κρατήσεις" => "librarian/all_reservations.php",
        "Διαχείριση Δανεισμών" => "librarian/manage_loans.php"
    ];
}

include "includes/header.php";
?>

<main class="dashboard-container">
    <h1>Πίνακας Ελέγχου</h1>
    <p>
        Καλώς ήρθατε, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>!
        Ρόλος: <strong><?php echo $roleName; ?></strong>
    </p>

    <section class="dashboard-menu">
        <h2>Διαθέσιμες Επιλογές</h2>
        <ul>
            <?php foreach ($menuItems as $label => $link): ?>
                <li><a href="<?php echo $link; ?>"><?php echo $label; ?></a></li>
            <?php endforeach; ?>
            <li><a href="logout.php">Αποσύνδεση</a></li>
        </ul>
    </section>
</main>

<?php include "includes/footer.php"; ?>