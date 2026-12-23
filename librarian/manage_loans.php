<?php
// Πρόσβαση μόνο για Βιβλιοθηκονόμους (role_id = 2)
require_once "../includes/rbac.php";
requireRole(2, "../");
require_once "../config/Database.php";
require_once "../classes/Loan.php";

$basePath = "../";
$pageTitle = "Διαχείριση Δανεισμών - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$loanModel = $db ? new Loan($db) : null;

$success = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "return_loan") {
    if (!$loanModel) {
        $_SESSION["flash_error"] = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
    } else {
        $res = $loanModel->returnLoan((int)($_POST["loan_id"] ?? 0));
        $_SESSION[$res["success"] ? "flash_success" : "flash_error"] = $res["message"];
    }
    header("Location: manage_loans.php");
    exit();
}

$allLoans = $loanModel ? $loanModel->getAllLoans() : [];
if (!$db && $error === "") {
    $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
}

$activeLoans = [];
$returnedLoans = [];
foreach ($allLoans as $loan) {
    if ($loan["loan_status"] === "active") {
        $activeLoans[] = $loan;
    } else {
        $returnedLoans[] = $loan;
    }
}

$today = date("Y-m-d");

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-arrow-left-right" aria-hidden="true"></i> <span>Διαχείριση Δανεισμών</span></h1>
        <span class="badge badge-role-librarian">Βιβλιοθηκονόμος</span>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <section class="dashboard-menu">
        <h2>Ενεργοί Δανεισμοί</h2>
        <?php if (empty($activeLoans)): ?>
            <div class="empty-state">
                <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                <p>Δεν υπάρχουν ενεργοί δανεισμοί αυτή τη στιγμή.</p>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($activeLoans as $loan): ?>
                    <?php $isOverdue = ($loan["due_date"] < $today); ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($loan["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$loan["book_id"]; ?>)</h3>
                            <span class="badge <?php echo $isOverdue ? "badge-borrowed" : "badge-reserved"; ?>"><?php echo $isOverdue ? "Εκπρόθεσμος" : "Σε δανεισμό"; ?></span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Μέλος:</strong> <?php echo htmlspecialchars($loan["username"], ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars($loan["email"], ENT_QUOTES, "UTF-8"); ?>)</div>
                            <div class="data-card-meta">
                                <span><strong>Δανεισμός:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["loan_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>Προθεσμία:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["due_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </div>
                        <div class="data-card-actions">
                            <form method="POST" action="manage_loans.php" class="confirm-form" data-confirm="Επιβεβαιώνετε την επιστροφή του αντιτύπου #<?php echo (int)$loan["book_id"]; ?>;">
                                <input type="hidden" name="action" value="return_loan">
                                <input type="hidden" name="loan_id" value="<?php echo (int)$loan["loan_id"]; ?>">
                                <button type="submit" class="btn btn-main">
                                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                    <span>Καταχώριση Επιστροφής</span>
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="dashboard-menu">
        <h2>Ιστορικό Επιστροφών</h2>
        <?php if (empty($returnedLoans)): ?>
            <div class="empty-state">
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <p>Δεν έχουν καταχωρηθεί ακόμη επιστροφές βιβλίων.</p>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($returnedLoans as $loan): ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($loan["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$loan["book_id"]; ?>)</h3>
                            <span class="badge badge-available">Επιστράφηκε</span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Μέλος:</strong> <?php echo htmlspecialchars($loan["username"], ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars($loan["email"], ENT_QUOTES, "UTF-8"); ?>)</div>
                            <div class="data-card-meta">
                                <span><strong>Δανεισμός:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["loan_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>Προθεσμία:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["due_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>Επιστροφή:</strong> <?php echo htmlspecialchars(!empty($loan["return_date"]) ? date("d/m/Y", strtotime($loan["return_date"])) : "-", ENT_QUOTES, "UTF-8"); ?></span>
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