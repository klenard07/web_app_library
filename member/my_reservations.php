<?php
// Πρόσβαση μόνο για Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");
require_once "../config/Database.php";
require_once "../classes/Reservation.php";

$basePath = "../";
$pageTitle = "Οι Κρατήσεις μου - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$reservationModel = $db ? new Reservation($db) : null;

$success = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "cancel") {
    if (!$reservationModel) {
        $_SESSION["flash_error"] = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
    } else {
        $result = $reservationModel->cancelReservation((int)($_POST["reservation_id"] ?? 0), (int)$_SESSION["user_id"]);
        $_SESSION[$result["success"] ? "flash_success" : "flash_error"] = $result["message"];
    }
    header("Location: my_reservations.php");
    exit();
}

$allReservations = $reservationModel ? $reservationModel->getReservationsByUser((int)$_SESSION["user_id"]) : [];
if (!$db && $error === "") {
    $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
}

$activeList = [];
$historyList = [];
foreach ($allReservations as $row) {
    if ($row["reservation_status"] === "active") {
        $activeList[] = $row;
    } else {
        $historyList[] = $row;
    }
}

$historyStatusMap = [
    "fulfilled" => ["label" => "Μετατράπηκε σε Δανεισμό", "class" => "badge-returned"],
    "cancelled" => ["label" => "Ακυρώθηκε", "class" => "badge-cancelled"]
];

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-bookmark-check" aria-hidden="true"></i> <span>Οι Κρατήσεις μου</span></h1>
        <span class="badge badge-role-member">Μέλος</span>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <section class="dashboard-menu">
        <h2>Ενεργές Κρατήσεις</h2>
        <?php if (empty($activeList)): ?>
            <div class="empty-state">
                <i class="bi bi-bookmark-check" aria-hidden="true"></i>
                <p>Δεν έχετε ενεργές κρατήσεις αυτή τη στιγμή.</p>
                <div class="page-back-wrap">
                    <a class="btn btn-main" href="catalog.php"><i class="bi bi-book" aria-hidden="true"></i> <span>Κατάλογος Βιβλίων</span></a>
                </div>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($activeList as $item): ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$item["book_id"]; ?>)</h3>
                            <span class="badge badge-reserved">Ενεργή</span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></div>
                            <div class="data-card-meta">
                                <span><strong>Ημερομηνία Κράτησης:</strong> <?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($item["reservation_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>ISBN:</strong> <?php echo htmlspecialchars(!empty($item["isbn"]) ? $item["isbn"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </div>
                        <div class="data-card-actions">
                            <form method="POST" action="my_reservations.php" class="confirm-form" data-confirm="Είστε βέβαιοι ότι θέλετε να ακυρώσετε την κράτηση του αντιτύπου #<?php echo (int)$item["book_id"]; ?>;">
                                <input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="reservation_id" value="<?php echo (int)$item["reservation_id"]; ?>">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-circle" aria-hidden="true"></i>
                                    <span>Ακύρωση Κράτησης</span>
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="dashboard-menu">
        <h2>Ιστορικό Κρατήσεων</h2>
        <?php if (empty($historyList)): ?>
            <div class="empty-state">
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <p>Δεν υπάρχει ακόμη ιστορικό παλαιότερων κρατήσεων.</p>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($historyList as $item): ?>
                    <?php $st = $historyStatusMap[$item["reservation_status"]] ?? ["label" => $item["reservation_status"], "class" => "badge-cancelled"]; ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$item["book_id"]; ?>)</h3>
                            <span class="badge <?php echo htmlspecialchars($st["class"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($st["label"], ENT_QUOTES, "UTF-8"); ?></span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></div>
                            <div class="data-card-meta">
                                <span><strong>Ημερομηνία Κράτησης:</strong> <?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($item["reservation_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>Κατηγορία:</strong> <?php echo htmlspecialchars(!empty($item["category"]) ? $item["category"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> <span>Επιστροφή στον Πίνακα Ελέγχου</span></a>
    </div>
</main>

<script src="../js/validation.js"></script>
<?php include "../includes/footer.php"; ?>