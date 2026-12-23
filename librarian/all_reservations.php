<?php
// Πρόσβαση μόνο για Βιβλιοθηκονόμους (role_id = 2)
require_once "../includes/rbac.php";
requireRole(2, "../");
require_once "../config/Database.php";
require_once "../classes/Reservation.php";
require_once "../classes/Loan.php";

$basePath = "../";
$pageTitle = "Κρατήσεις Μελών - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$reservationModel = $db ? new Reservation($db) : null;
$loanModel = $db ? new Loan($db) : null;

$success = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "create_loan") {
    if (!$loanModel) {
        $_SESSION["flash_error"] = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
    } else {
        $res = $loanModel->createLoanFromReservation((int)($_POST["reservation_id"] ?? 0), $_POST["due_date"] ?? "");
        $_SESSION[$res["success"] ? "flash_success" : "flash_error"] = $res["message"];
    }
    header("Location: all_reservations.php");
    exit();
}

$allReservations = $reservationModel ? $reservationModel->getAllReservations() : [];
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

$today = date("Y-m-d");
$defaultDueDate = date("Y-m-d", strtotime("+14 days"));
$historyStatusMap = [
    "fulfilled" => ["label" => "Δανείστηκε", "class" => "badge-returned"],
    "cancelled" => ["label" => "Ακυρώθηκε", "class" => "badge-cancelled"]
];

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-bookmark-star" aria-hidden="true"></i> <span>Κρατήσεις Μελών</span></h1>
        <span class="badge badge-role-librarian">Βιβλιοθηκονόμος</span>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <section class="dashboard-menu">
        <h2>Ενεργές Κρατήσεις Μελών</h2>
        <?php if (empty($activeList)): ?>
            <div class="empty-state">
                <i class="bi bi-bookmark-star" aria-hidden="true"></i>
                <p>Δεν υπάρχουν ενεργές κρατήσεις μελών αυτή τη στιγμή.</p>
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
                            <div><strong>Μέλος:</strong> <?php echo htmlspecialchars($item["username"], ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars($item["email"], ENT_QUOTES, "UTF-8"); ?>)</div>
                            <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></div>
                            <div class="data-card-meta">
                                <span><strong>Κράτηση:</strong> <?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($item["reservation_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>ISBN:</strong> <?php echo htmlspecialchars(!empty($item["isbn"]) ? $item["isbn"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </div>
                        <div class="data-card-actions">
                            <form method="POST" action="all_reservations.php">
                                <input type="hidden" name="action" value="create_loan">
                                <input type="hidden" name="reservation_id" value="<?php echo (int)$item["reservation_id"]; ?>">
                                <div class="form-group">
                                    <label for="due_date_<?php echo (int)$item["reservation_id"]; ?>">Ημερομηνία Επιστροφής</label>
                                    <input type="date" id="due_date_<?php echo (int)$item["reservation_id"]; ?>" name="due_date" min="<?php echo htmlspecialchars($today, ENT_QUOTES, "UTF-8"); ?>" value="<?php echo htmlspecialchars($defaultDueDate, ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                                <button type="submit" class="btn btn-main">
                                    <i class="bi bi-journal-arrow-up" aria-hidden="true"></i>
                                    <span>Καταχώριση Δανεισμού</span>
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
                <p>Δεν υπάρχει ακόμη ιστορικό ολοκληρωμένων ή ακυρωμένων κρατήσεων.</p>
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
                            <div><strong>Μέλος:</strong> <?php echo htmlspecialchars($item["username"], ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars($item["email"], ENT_QUOTES, "UTF-8"); ?>)</div>
                            <div class="data-card-meta">
                                <span><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>Κράτηση:</strong> <?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($item["reservation_date"])), ENT_QUOTES, "UTF-8"); ?></span>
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

<?php include "../includes/footer.php"; ?>