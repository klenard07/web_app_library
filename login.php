<?php
session_start();

// Αν ο χρήστης είναι ήδη συνδεδεμένος, πηγαίνει στο dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

require_once "config/Database.php";
require_once "classes/Validator.php";
require_once "classes/Auth.php";

$email = "";
$error = "";
$success = "";

// Μήνυμα επιτυχίας όταν ο χρήστης έρχεται από την εγγραφή
if (isset($_GET["registered"]) && $_GET["registered"] == "1") {
    $success = "Η εγγραφή ολοκληρώθηκε με επιτυχία! Μπορείτε τώρα να συνδεθείτε.";
}

// Έλεγχος αν υποβλήθηκε η φόρμα με POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $validator = new Validator();

    $email = isset($_POST["email"]) ? $validator->testInput($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    // Έλεγχος εγκυρότητας πεδίων στον server
    if (empty($email) || empty($password)) {
        $error = "Παρακαλώ συμπληρώστε το email και τον κωδικό πρόσβασης.";
    } elseif (!$validator->isValidEmail($email)) {
        $error = "Παρακαλώ εισάγετε ένα έγκυρο email.";
    } else {
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            $auth = new Auth($db);
            $user = $auth->login($email, $password);

            if ($user) {
                // Αποθήκευση στοιχείων χρήστη στο PHP Session
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role_id"] = $user["role_id"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Λανθασμένο email ή κωδικός πρόσβασης.";
            }
        } else {
            $error = "Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση Χρήστη - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Σύνδεση Χρήστη</h1>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div id="jsError" class="alert alert-error" style="display: none;"></div>

        <form id="loginForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>">
            </div>

            <div class="form-group">
                <label for="password">Κωδικός Πρόσβασης:</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit">Σύνδεση</button>
        </form>

        <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
        <p><a href="index.php">Επιστροφή στην αρχική σελίδα</a></p>
    </main>

    <script src="js/validation.js"></script>
</body>
</html>