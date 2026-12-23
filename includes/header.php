<?php
// Έναρξη session αν δεν έχει ξεκινήσει ήδη
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($basePath)) {
    $basePath = "";
}
if (!isset($pageTitle)) {
    $pageTitle = "Βιβλιοθήκη";
}

$isLoggedIn = isset($_SESSION["user_id"]);
$showDashboardNav = !empty($isDashboardPage) && $isLoggedIn;
$currentPage = basename($_SERVER["PHP_SELF"]);

// Στοιχεία ρόλου και επιλογές πλοήγησης για συνδεδεμένους χρήστες
$roleId = ($isLoggedIn && isset($_SESSION["role_id"])) ? (int)$_SESSION["role_id"] : 1;
$roleLabel = ($roleId === 2) ? "Βιβλιοθηκονόμος" : "Μέλος";
$roleNavItems = [];

if ($isLoggedIn) {
    if ($roleId === 2) {
        $roleNavItems = [
            ["label" => "Πίνακας", "path" => "dashboard.php", "icon" => "bi-grid"],
            ["label" => "Βιβλία", "path" => "librarian/manage_books.php", "icon" => "bi-journals"],
            ["label" => "Κρατήσεις", "path" => "librarian/all_reservations.php", "icon" => "bi-bookmark-star"],
            ["label" => "Δανεισμοί", "path" => "librarian/manage_loans.php", "icon" => "bi-arrow-left-right"]
        ];
    } else {
        $roleNavItems = [
            ["label" => "Πίνακας", "path" => "dashboard.php", "icon" => "bi-grid"],
            ["label" => "Κατάλογος", "path" => "member/catalog.php", "icon" => "bi-book"],
            ["label" => "Κρατήσεις", "path" => "member/my_reservations.php", "icon" => "bi-bookmark-check"],
            ["label" => "Δανεισμοί", "path" => "member/my_loans.php", "icon" => "bi-journal-text"]
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8"); ?></title>
    <?php if (!empty($loadLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
</head>
<body<?php echo $showDashboardNav ? ' class="has-bottom-nav"' : ""; ?>>
    <header class="site-header<?php echo $showDashboardNav ? " is-dashboard-header" : ""; ?>">
        <div class="header-inner">
            <a class="site-logo" href="<?php echo $basePath; ?>index.php">Βιβλιοθήκη</a>

            <?php if (!$showDashboardNav): ?>
                <button type="button" id="menuToggle" class="menu-toggle" aria-expanded="false" aria-controls="mobileNav">
                    <i class="bi bi-list" aria-hidden="true"></i> Μενού
                </button>
                <div id="mobileNav" class="header-collapse">
                    <nav class="main-nav" aria-label="Κύρια Πλοήγηση">
                        <ul>
                            <li><a href="<?php echo $basePath; ?>index.php">Αρχική</a></li>
                            <li><a href="<?php echo $basePath; ?>index.php#spaces">Χώροι</a></li>
                            <li><a href="<?php echo $basePath; ?>index.php#visit">Επικοινωνία</a></li>
                            <?php if ($isLoggedIn): ?>
                                <li><a href="<?php echo $basePath; ?>dashboard.php">Πίνακας Ελέγχου</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
            <?php endif; ?>

                    <div class="header-actions">
                        <?php if ($isLoggedIn): ?>
                            <span class="nav-user">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                <span><?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8"); ?> (<?php echo $roleLabel; ?>)</span>
                            </span>
                            <a class="nav-logout" href="<?php echo $basePath; ?>logout.php">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Αποσύνδεση
                            </a>
                        <?php else: ?>
                            <a href="<?php echo $basePath; ?>login.php">Σύνδεση</a>
                            <a class="nav-cta" href="<?php echo $basePath; ?>register.php">Εγγραφή</a>
                        <?php endif; ?>
                    </div>

            <?php if (!$showDashboardNav): ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($showDashboardNav): ?>
            <nav class="desktop-role-nav" aria-label="Πλοήγηση Ρόλου">
                <ul>
                    <?php foreach ($roleNavItems as $item): ?>
                        <?php $activeClass = (basename($item["path"]) === $currentPage) ? "active" : ""; ?>
                        <li>
                            <a class="<?php echo $activeClass; ?>" href="<?php echo $basePath . $item["path"]; ?>">
                                <i class="bi <?php echo $item["icon"]; ?>" aria-hidden="true"></i> <?php echo $item["label"]; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </header>
