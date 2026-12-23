<?php
// Πρόσβαση μόνο για Βιβλιοθηκονόμους (role_id = 2)
require_once "../includes/rbac.php";
requireRole(2, "../");
require_once "../config/Database.php";
require_once "../classes/Validator.php";
require_once "../classes/Book.php";

$basePath = "../";
$pageTitle = "Διαχείριση Βιβλίων - Βιβλιοθήκη";
$isDashboardPage = true;

$database = new Database();
$db = $database->getConnection();
$validator = new Validator();
$bookModel = $db ? new Book($db) : null;

$success = $_SESSION["flash_success"] ?? "";
$error = $_SESSION["flash_error"] ?? "";
unset($_SESSION["flash_success"], $_SESSION["flash_error"]);

$editId = 0;
$form = ["title" => "", "author" => "", "isbn" => "", "category" => "", "publish_year" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if (!$bookModel) {
        $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
    } elseif ($action === "delete") {
        $res = $bookModel->deleteBook((int)($_POST["book_id"] ?? 0));
        $_SESSION[$res["success"] ? "flash_success" : "flash_error"] = $res["message"];
        header("Location: manage_books.php");
        exit();
    } elseif ($action === "add" || $action === "update") {
        $editId = ($action === "update") ? (int)($_POST["book_id"] ?? 0) : 0;
        $form["title"] = $validator->cleanText($_POST["title"] ?? "");
        $form["author"] = $validator->cleanText($_POST["author"] ?? "");
        $form["isbn"] = $validator->cleanText($_POST["isbn"] ?? "");
        $form["category"] = $validator->cleanText($_POST["category"] ?? "");
        $form["publish_year"] = $validator->cleanText($_POST["publish_year"] ?? "");

        if (!$validator->isValidTitle($form["title"])) {
            $error = "Παρακαλώ εισάγετε έγκυρο τίτλο βιβλίου (έως 150 χαρακτήρες).";
        } elseif (!$validator->isValidAuthor($form["author"])) {
            $error = "Παρακαλώ εισάγετε έγκυρο συγγραφέα (έως 100 χαρακτήρες).";
        } elseif (!$validator->isValidIsbn($form["isbn"])) {
            $error = "Το ISBN πρέπει να περιέχει 8 έως 20 ψηφία ή παύλες.";
        } elseif (!$validator->isValidCategory($form["category"])) {
            $error = "Η κατηγορία μπορεί να έχει έως 50 χαρακτήρες.";
        } elseif (!$validator->isValidYear($form["publish_year"])) {
            $error = "Το έτος έκδοσης πρέπει να είναι 4 ψηφία (από 1450 έως " . ((int)date("Y") + 1) . ").";
        } else {
            $res = ($action === "add")
                ? $bookModel->addBook($form["title"], $form["author"], $form["isbn"], $form["category"], $form["publish_year"])
                : $bookModel->updateBook($editId, $form["title"], $form["author"], $form["isbn"], $form["category"], $form["publish_year"]);
            if ($res["success"]) {
                $_SESSION["flash_success"] = $res["message"];
                header("Location: manage_books.php");
                exit();
            }
            $error = $res["message"];
        }
    }
} elseif (isset($_GET["edit"]) && $bookModel) {
    $existing = $bookModel->getBookById((int)$_GET["edit"]);
    if ($existing) {
        $editId = (int)$existing["book_id"];
        $form = [
            "title" => (string)$existing["title"],
            "author" => (string)$existing["author"],
            "isbn" => (string)($existing["isbn"] ?? ""),
            "category" => (string)($existing["category"] ?? ""),
            "publish_year" => (string)($existing["publish_year"] ?? "")
        ];
    } else {
        $error = "Το αντίτυπο που επιλέξατε δεν βρέθηκε.";
    }
}

$search = isset($_GET["search"]) ? $validator->cleanText($_GET["search"]) : "";
$books = $bookModel ? $bookModel->getAllBooks($search) : [];
$statusMap = [
    "available" => ["label" => "Διαθέσιμο", "class" => "badge-available"],
    "reserved" => ["label" => "Σε κράτηση", "class" => "badge-reserved"],
    "borrowed" => ["label" => "Δανεισμένο", "class" => "badge-borrowed"]
];

include "../includes/header.php";
?>

<main class="page-container">
    <div class="page-header">
        <h1><i class="bi bi-journals" aria-hidden="true"></i> <span>Διαχείριση Βιβλίων</span></h1>
        <span class="badge badge-role-librarian">Βιβλιοθηκονόμος</span>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <div id="jsError" class="alert alert-error" style="display: none;"></div>

    <section class="form-card">
        <h2><?php echo $editId > 0 ? "Επεξεργασία Αντιτύπου #" . $editId : "Προσθήκη Νέου Αντιτύπου"; ?></h2>
        <form id="bookForm" method="POST" action="manage_books.php" novalidate>
            <input type="hidden" name="action" value="<?php echo $editId > 0 ? "update" : "add"; ?>">
            <?php if ($editId > 0): ?>
                <input type="hidden" name="book_id" value="<?php echo $editId; ?>">
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Τίτλος Βιβλίου *</label>
                    <input type="text" id="title" name="title" maxlength="150" value="<?php echo htmlspecialchars($form["title"], ENT_QUOTES, "UTF-8"); ?>">
                </div>
                <div class="form-group">
                    <label for="author">Συγγραφέας *</label>
                    <input type="text" id="author" name="author" maxlength="100" value="<?php echo htmlspecialchars($form["author"], ENT_QUOTES, "UTF-8"); ?>">
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" maxlength="20" value="<?php echo htmlspecialchars($form["isbn"], ENT_QUOTES, "UTF-8"); ?>">
                </div>
                <div class="form-group">
                    <label for="category">Κατηγορία</label>
                    <input type="text" id="category" name="category" maxlength="50" value="<?php echo htmlspecialchars($form["category"], ENT_QUOTES, "UTF-8"); ?>">
                </div>
                <div class="form-group">
                    <label for="publish_year">Έτος Έκδοσης</label>
                    <input type="number" id="publish_year" name="publish_year" min="1450" max="<?php echo (int)date("Y") + 1; ?>" value="<?php echo htmlspecialchars($form["publish_year"], ENT_QUOTES, "UTF-8"); ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-main">
                    <i class="bi <?php echo $editId > 0 ? "bi-check-lg" : "bi-plus-lg"; ?>" aria-hidden="true"></i>
                    <span><?php echo $editId > 0 ? "Αποθήκευση Αλλαγών" : "Προσθήκη Αντιτύπου"; ?></span>
                </button>
                <?php if ($editId > 0): ?>
                    <a class="btn btn-secondary" href="manage_books.php"><i class="bi bi-x-lg" aria-hidden="true"></i> <span>Ακύρωση</span></a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <form class="search-form" method="GET" action="manage_books.php">
        <input type="search" name="search" placeholder="Αναζήτηση σε τίτλο, συγγραφέα, κατηγορία ή ISBN..." value="<?php echo htmlspecialchars($search, ENT_QUOTES, "UTF-8"); ?>">
        <button type="submit" class="btn btn-main"><i class="bi bi-search" aria-hidden="true"></i> <span>Αναζήτηση</span></button>
        <?php if ($search !== ""): ?>
            <a class="btn btn-secondary" href="manage_books.php"><i class="bi bi-x-circle" aria-hidden="true"></i> <span>Καθαρισμός</span></a>
        <?php endif; ?>
    </form>

    <?php if (empty($books)): ?>
        <div class="empty-state">
            <i class="bi bi-journals" aria-hidden="true"></i>
            <p><?php echo $search !== "" ? "Δεν βρέθηκαν αντίτυπα για την αναζήτησή σας." : "Δεν υπάρχουν καταχωρημένα αντίτυπα βιβλίων."; ?></p>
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
                        <a class="btn btn-light" href="manage_books.php?edit=<?php echo (int)$book["book_id"]; ?>"><i class="bi bi-pencil" aria-hidden="true"></i> <span>Επεξεργασία</span></a>
                        <form method="POST" action="manage_books.php" class="confirm-form" data-confirm="Είστε βέβαιοι ότι θέλετε να διαγράψετε το αντίτυπο #<?php echo (int)$book["book_id"]; ?>;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="book_id" value="<?php echo (int)$book["book_id"]; ?>">
                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash" aria-hidden="true"></i> <span>Διαγραφή</span></button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="page-back-wrap">
        <a class="btn btn-secondary" href="../dashboard.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> <span>Επιστροφή στον Πίνακα Ελέγχου</span></a>
    </div>
</main>

<script src="../js/validation.js"></script>
<?php include "../includes/footer.php"; ?>