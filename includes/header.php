<?php
// Έναρξη session αν δεν έχει ξεκινήσει ήδη
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Προεπιλεγμένες τιμές αν δεν έχουν οριστεί από τη σελίδα
if (!isset($basePath)) {
    $basePath = "";
}
if (!isset($pageTitle)) {
    $pageTitle = "Δημοτική Βιβλιοθήκη";
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="site-logo" href="<?php echo $basePath; ?>index.php">Δημοτική Βιβλιοθήκη</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo $basePath; ?>index.php">Αρχική</a></li>

                    <?php if (isset($_SESSION["user_id"])): ?>
                        <?php
                        // Όνομα ρόλου για εμφάνιση στο μενού
                        $roleLabel = "Μέλος";
                        if (isset($_SESSION["role_id"]) && (int)$_SESSION["role_id"] === 2) {
                            $roleLabel = "Βιβλιοθηκονόμος";
                        }
                        ?>
                        <li><a href="<?php echo $basePath; ?>dashboard.php">Πίνακας Ελέγχου</a></li>
                        <li class="nav-user">
                            <?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo $roleLabel; ?>)
                        </li>
                        <li><a href="<?php echo $basePath; ?>logout.php">Αποσύνδεση</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $basePath; ?>login.php">Σύνδεση</a></li>
                        <li><a href="<?php echo $basePath; ?>register.php">Εγγραφή</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>