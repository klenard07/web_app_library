<?php
// Πρόσβαση μόνο για Μέλη (role_id = 1)
require_once "../includes/rbac.php";
requireRole(1, "../");
require_once "../config/Database.php";
require_once "../classes/Validator.php";
require_once "../classes/Book.php";
require_once "../classes/Reservation.php";

$basePath = "../";
$pageTitle = "Κατάλογος Βιβλίων - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$validator = new Validator();
$bookModel = $db ? new Book($db) : null;
$reservationModel = $db ? new Reservation($db) : null;

$success = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "reserve") {
    if (!$reservationModel) {
        $_SESSION["flash_error"] = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
    } else {
        $result = $reservationModel->createReservation((int)$_SESSION["user_id"], (int)($_POST["book_id"] ?? 0));
        $_SESSION[$result["success"] ? "flash_success" : "flash_error"] = $result["message"];
    }
    header("Location: catalog.php");
    exit();
}

$search = isset($_GET["search"]) ? $validator->cleanText($_GET["search"]) : "";
$books = $bookModel ? $bookModel->getAllBooks($search) : [];
if (!$db && $error === "") {
    $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
}

$statusMap = [
    "available" => ["label" => "Διαθέσιμο", "class" => "badge-available"],
    "reserved" => ["label" => "Σε κράτηση", "class" => "badge-reserved"],
    "borrowed" => ["label" => "Δανεισμένο", "class" => "badge-borrowed"]
];

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-book" aria-hidden="true"></i> <span>Κατάλογος Βιβλίων</span></h1>
        <span class="badge badge-role-member">Μέλος</span>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <form class="search-form" method="GET" action="catalog.php">
        <input type="search" name="search" placeholder="Αναζήτηση σε τίτλο, συγγραφέα, κατηγορία ή ISBN..." value="<?php echo htmlspecialchars($search, ENT_QUOTES, "UTF-8"); ?>">
        <button type="submit" class="btn btn-main"><i class="bi bi-search" aria-hidden="true"></i> <span>Αναζήτηση</span></button>
        <?php if ($search !== ""): ?>
            <a class="btn btn-secondary" href="catalog.php"><i class="bi bi-x-circle" aria-hidden="true"></i> <span>Καθαρισμός</span></a>
        <?php endif; ?>
    </form>

    <?php if (empty($books)): ?>
        <div class="empty-state">
            <i class="bi bi-book" aria-hidden="true"></i>
            <p><?php echo $search !== "" ? "Δεν βρέθηκαν αντίτυπα για την αναζήτησή σας." : "Δεν υπάρχουν καταχωρημένα βιβλία στον κατάλογο."; ?></p>
        </div>
    <?php else: ?>
        <div class="cards-list">
            <?php foreach ($books as $book): ?>
                <?php $st = $statusMap[$book["status"]] ?? ["label" => $book["status"], "class" => "badge-cancelled"]; ?>
                <article class="data-card">
                    <div class="data-card-header">
                        <h3><?php echo htmlspecialchars($book["title"], ENT_QUOTES, "UTF-8"); ?> (#<?php echo (int)$book["book_id"]; ?>)</h3>
                        <span class="badge <?php echo htmlspecialchars($st["class"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($st["label"], ENT_QUOTES, "UTF-8"); ?></span>
                    </div>
                    <div class="data-card-body">
                        <div><strong>Συγγραφέας:</strong> <?php echo htmlspecialchars($book["author"], ENT_QUOTES, "UTF-8"); ?></div>
                        <div class="data-card-meta">
                            <span><strong>Κατηγορία:</strong> <?php echo htmlspecialchars(!empty($book["category"]) ? $book["category"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            <span><strong>Έτος:</strong> <?php echo htmlspecialchars(!empty($book["publish_year"]) ? (string)$book["publish_year"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                            <span><strong>ISBN:</strong> <?php echo htmlspecialchars(!empty($book["isbn"]) ? $book["isbn"] : "-", ENT_QUOTES, "UTF-8"); ?></span>
                        </div>
                    </div>
                    <div class="data-card-actions">
                        <?php if ($book["status"] === "available"): ?>
                            <form method="POST" action="catalog.php">
                                <input type="hidden" name="action" value="reserve">
                                <input type="hidden" name="book_id" value="<?php echo (int)$book["book_id"]; ?>">
                                <button type="submit" class="btn btn-main">
                                    <i class="bi bi-bookmark-plus" aria-hidden="true"></i>
                                    <span>Κράτηση Αντιτύπου</span>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="badge badge-cancelled"><i class="bi bi-lock" aria-hidden="true"></i> <span>Μη διαθέσιμο για κράτηση</span></span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> <span>Επιστροφή στον Πίνακα Ελέγχου</span></a>
    </div>
</main>

<?php include "../includes/footer.php"; ?>