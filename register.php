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

$username = "";
$email = "";
$role = "";
$error = "";
// Έλεγχος αν υποβλήθηκε η φόρμα με POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $validator = new Validator();
    // Καθαρισμός πεδίων (το password μένει ως έχει)
    $username = isset($_POST["username"]) ? $validator->testInput($_POST["username"]) : "";
    $email = isset($_POST["email"]) ? $validator->testInput($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $role = isset($_POST["role"]) ? $validator->testInput($_POST["role"]) : "";
    $reg_code = isset($_POST["reg_code"]) ? $validator->testInput($_POST["reg_code"]) : "";
    // Έλεγχος εγκυρότητας πεδίων στον server
    if (empty($username) || empty($email) || empty($password) || empty($role) || empty($reg_code)) {
        $error = "Παρακαλώ συμπληρώστε όλα τα πεδία.";
    } elseif (!$validator->isValidUsername($username)) {
        $error = "Το username πρέπει να έχει 4 έως 50 χαρακτήρες (αγγλικά γράμματα, αριθμούς ή _).";
    } elseif (!$validator->isValidEmail($email)) {
        $error = "Παρακαλώ εισάγετε ένα έγκυρο email.";
    } elseif (!$validator->isValidPassword($password)) {
        $error = "Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.";
    } else {
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            $auth = new Auth($db);
            $result = $auth->register($username, $email, $password, $role, $reg_code);

            if ($result["success"]) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = $result["message"];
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
    <title>Εγγραφή Χρήστη - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Εγγραφή Χρήστη</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div id="jsError" class="alert alert-error" style="display: none;"></div>

        <form id="registerForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo $username; ?>">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>">
            </div>

            <div class="form-group">
                <label for="password">Κωδικός Πρόσβασης:</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label>Επιλογή Ρόλου:</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="role" value="member" <?php if ($role == "member") echo "checked"; ?>>
                        Μέλος
                    </label>
                    <label>
                        <input type="radio" name="role" value="librarian" <?php if ($role == "librarian") echo "checked"; ?>>
                        Βιβλιοθηκονόμος
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="reg_code">Ειδικός Κωδικός Εγγραφής:</label>
                <input type="text" id="reg_code" name="reg_code">
            </div>

            <button type="submit">Εγγραφή</button>
        </form>

        <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
        <p><a href="index.php">Επιστροφή στην αρχική σελίδα</a></p>
    </main>

    <script src="js/validation.js"></script>
</body>
</html>