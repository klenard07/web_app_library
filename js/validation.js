/** Εμφανίζει μήνυμα σφάλματος στη φόρμα και κρύβει τυχόν παλιό μήνυμα. */
function showError(message) {
    const oldAlerts = document.querySelectorAll(".auth-container .alert-error");
    oldAlerts.forEach(function (box) {
        if (box.id !== "jsError") {
            box.style.display = "none";
        }
    });

    const errorBox = document.getElementById("jsError");
    if (errorBox) {
        errorBox.textContent = message;
        errorBox.style.display = "block";
    }
}
/** Ελέγχει αν το email έχει βασική έγκυρη μορφή. */
function isValidEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
}
// Έλεγχος φόρμας εγγραφής
const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;
        const role = document.querySelector('input[name="role"]:checked');
        const regCode = document.getElementById("reg_code").value.trim();

        if (username === "" || email === "" || password === "" || !role || regCode === "") {
            event.preventDefault();
            showError("Παρακαλώ συμπληρώστε όλα τα πεδία.");
            return;
        }

        const usernamePattern = /^[a-zA-Z0-9_]{4,50}$/;
        if (!usernamePattern.test(username)) {
            event.preventDefault();
            showError("Το username πρέπει να έχει 4 έως 50 χαρακτήρες (αγγλικά γράμματα, αριθμούς ή _).");
            return;
        }

        if (!isValidEmail(email)) {
            event.preventDefault();
            showError("Παρακαλώ εισάγετε ένα έγκυρο email.");
            return;
        }

        if (password.length < 6) {
            event.preventDefault();
            showError("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
            return;
        }
    });
}
// Έλεγχος φόρμας σύνδεσης
const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        if (email === "" || password === "") {
            event.preventDefault();
            showError("Παρακαλώ συμπληρώστε το email και τον κωδικό πρόσβασης.");
            return;
        }
        if (!isValidEmail(email)) {
            event.preventDefault();
            showError("Παρακαλώ εισάγετε ένα έγκυρο email.");
            return;
        }
    });
}