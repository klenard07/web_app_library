<?php
// Έλεγχος σύνδεσης και φόρτωση βάσης δεδομένων
require_once "includes/rbac.php";
requireLogin("");
require_once "config/Database.php";

$basePath = "";
$pageTitle = "Πίνακας Ελέγχου - Βιβλιοθήκη";
$isDashboardPage = true;

$userId = (int)$_SESSION["user_id"];
$username = $_SESSION["username"];
$roleId = (int)$_SESSION["role_id"];

/** Επιστρέφει το πλήθος εγγραφών για τις κάρτες σύνοψης του πίνακα ελέγχου. */
function getRecordCount($conn, $sql, $status = null, $userId = null) {
    if (!$conn) {
        return 0;
    }
    try {
        $stmt = $conn->prepare($sql);
        if ($status !== null) {
            $stmt->bindParam(":status", $status);
        }
        if ($userId !== null) {
            $stmt->bindParam(":uid", $userId, PDO::PARAM_INT);
        }
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row["total"] : 0;
    } catch (PDOException $e) {
        return 0;
    }
}

$database = new Database();
$db = $database->getConnection();

if ($roleId === 2) {
    $roleTitle = "Βιβλιοθηκονόμος";
    $roleBadgeClass = "badge-role-librarian";
    $roleIcon = "bi-shield-check";

    $booksCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM books");
    $resCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM reservations WHERE status = :status", "active");
    $loansCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM loans WHERE status = :status", "active");

    $statsCards = [
        ["label" => "Σύνολο Αντιτύπων", "value" => $booksCount, "icon" => "bi-journals"],
        ["label" => "Ενεργές Κρατήσεις Μελών", "value" => $resCount, "icon" => "bi-bookmark-star"],
        ["label" => "Ενεργοί Δανεισμοί", "value" => $loansCount, "icon" => "bi-arrow-left-right"]
    ];
    $actionCards = [
        ["title" => "Διαχείριση Βιβλίων", "desc" => "Προσθήκη, επεξεργασία και διαγραφή αντιτύπων βιβλίων.", "link" => "librarian/manage_books.php", "icon" => "bi-journals"],
        ["title" => "Κρατήσεις Μελών", "desc" => "Προβολή ενεργών κρατήσεων και καταχώριση νέου δανεισμού.", "link" => "librarian/all_reservations.php", "icon" => "bi-bookmark-star"],
        ["title" => "Διαχείριση Δανεισμών", "desc" => "Παρακολούθηση δανεισμών και καταχώριση επιστροφών.", "link" => "librarian/manage_loans.php", "icon" => "bi-arrow-left-right"]
    ];
} else {
    $roleTitle = "Μέλος Βιβλιοθήκης";
    $roleBadgeClass = "badge-role-member";
    $roleIcon = "bi-person-badge";

    $booksCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM books WHERE status = :status", "available");
    $resCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM reservations WHERE user_id = :uid AND status = :status", "active", $userId);
    $loansCount = getRecordCount($db, "SELECT COUNT(*) AS total FROM loans WHERE user_id = :uid AND status = :status", "active", $userId);

    $statsCards = [
        ["label" => "Διαθέσιμα Αντίτυπα", "value" => $booksCount, "icon" => "bi-book"],
        ["label" => "Ενεργές Κρατήσεις μου", "value" => $resCount, "icon" => "bi-bookmark-check"],
        ["label" => "Ενεργοί Δανεισμοί μου", "value" => $loansCount, "icon" => "bi-journal-text"]
    ];
    $actionCards = [
        ["title" => "Κατάλογος Βιβλίων", "desc" => "Αναζήτηση βιβλίων και άμεση κράτηση διαθέσιμου αντιτύπου.", "link" => "member/catalog.php", "icon" => "bi-book"],
        ["title" => "Οι Κρατήσεις μου", "desc" => "Προβολή ενεργών κρατήσεων, ακύρωση και ιστορικό.", "link" => "member/my_reservations.php", "icon" => "bi-bookmark-check"],
        ["title" => "Οι Δανεισμοί μου", "desc" => "Έλεγχος ενεργών δανεισμών, ημερομηνιών επιστροφής και ιστορικού.", "link" => "member/my_loans.php", "icon" => "bi-journal-text"]
    ];
}

include "includes/header.php";
?>
<main class="dashboard-container">
    <section class="dashboard-header">
        <div class="dashboard-header-top">
            <h1>Πίνακας Ελέγχου</h1>
            <span class="badge <?php echo $roleBadgeClass; ?>">
                <i class="bi <?php echo $roleIcon; ?>" aria-hidden="true"></i> <?php echo $roleTitle; ?>
            </span>
        </div>
        <p>Καλώς ήρθατε, <strong><?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?></strong>. Επιλέξτε μία από τις λειτουργίες του λογαριασμού σας.</p>
    </section>

    <section class="stats-grid" aria-label="Σύνοψη Στοιχείων">
        <?php foreach ($statsCards as $stat): ?>
            <div class="stat-card">
                <div class="stat-icon"><i class="bi <?php echo $stat["icon"]; ?>" aria-hidden="true"></i></div>
                <div>
                    <span class="stat-value"><?php echo (int)$stat["value"]; ?></span>
                    <span class="stat-label"><?php echo $stat["label"]; ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="dashboard-menu">
        <h2>Διαθέσιμες Επιλογές</h2>
        <div class="dashboard-grid">
            <?php foreach ($actionCards as $card): ?>
                <a class="dashboard-card" href="<?php echo $card["link"]; ?>">
                    <span class="dashboard-card-title"><i class="bi <?php echo $card["icon"]; ?>" aria-hidden="true"></i> <?php echo $card["title"]; ?></span>
                    <p><?php echo $card["desc"]; ?></p>
                </a>
            <?php endforeach; ?>
            <a class="dashboard-card dashboard-card-logout" href="logout.php">
                <span class="dashboard-card-title"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Αποσύνδεση</span>
                <p>Έξοδος από τον λογαριασμό σας και επιστροφή στη δημόσια σελίδα.</p>
            </a>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>
