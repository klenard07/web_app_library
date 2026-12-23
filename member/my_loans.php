<?php
// Πρόσβαση μόνο για Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");
require_once "../config/Database.php";
require_once "../classes/Loan.php";

$basePath = "../";
$pageTitle = "Οι Δανεισμοί μου - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$loanModel = $db ? new Loan($db) : null;

$error = "";
$userLoans = $loanModel ? $loanModel->getLoansByUser((int)$_SESSION["user_id"]) : [];
if (!$db) {
    $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
}

$activeLoans = [];
$historyLoans = [];
foreach ($userLoans as $loan) {
    if ($loan["loan_status"] === "active") {
        $activeLoans[] = $loan;
    } else {
        $historyLoans[] = $loan;
    }
}

$today = date("Y-m-d");

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-journal-text" aria-hidden="true"></i> <span>Οι Δανεισμοί μου</span></h1>
        <span class="badge badge-role-member">Μέλος</span>
    </div>

    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <section class="dashboard-menu">
        <h2>Ενεργοί Δανεισμοί</h2>
        <?php if (empty($activeLoans)): ?>
            <div class="empty-state">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                <p>Δεν έχετε ενεργούς δανεισμούς αυτή τη στιγμή.</p>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($activeLoans as $loan): ?>
                    <?php $isOverdue = ($loan["due_date"] < $today); ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($loan["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$loan["book_id"]; ?>)</h3>
                            <span class="badge <?php echo $isOverdue ? "badge-borrowed" : "badge-reserved"; ?>"><?php echo $isOverdue ? "Εκπρόθεσμος" : "Ενεργός"; ?></span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($loan["author"], ENT_QUOTES, "UTF-8"); ?></div>
                            <div><strong>Προθεσμία Επιστροφής:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["due_date"])), ENT_QUOTES, "UTF-8"); ?></div>
                            <div class="data-card-meta">
                                <span><strong>Ημ/νία Δανεισμού:</strong> <?php echo htmlspecialchars(date("d/m/Y", strtotime($loan["loan_date"])), ENT_QUOTES, "UTF-8"); ?></span>
                                <span><strong>ISBN:</strong> <?php echo htmlspecialchars(!empty($loan["isbn"]) ? $loan["isbn"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="dashboard-menu">
        <h2>Ιστορικό Δανεισμών</h2>
        <?php if (empty($historyLoans)): ?>
            <div class="empty-state">
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <p>Δεν υπάρχει ακόμη ιστορικό επιστραμμένων δανεισμών.</p>
            </div>
        <?php else: ?>
            <div class="cards-list">
                <?php foreach ($historyLoans as $loan): ?>
                    <article class="data-card">
                        <div class="data-card-header">
                            <h3><?php echo htmlspecialchars($loan["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$loan["book_id"]; ?>)</h3>
                            <span class="badge badge-available">Επιστράφηκε</span>
                        </div>
                        <div class="data-card-body">
                            <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($loan["author"], ENT_QUOTES, "UTF-8"); ?></div>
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

<?php include "../includes/footer.php"; ?>