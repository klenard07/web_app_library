/** Εμφανίζει μήνυμα σφάλματος στο πλαίσιο #jsError της φόρμας. */
function showError(message) {
    var serverErrors = document.querySelectorAll(".alert-error");
    for (var i = 0; i < serverErrors.length; i++) {
        if (serverErrors[i].id !== "jsError") {
            serverErrors[i].style.display = "none";
        }
    }
    var errorBox = document.getElementById("jsError");
    if (errorBox) {
        errorBox.textContent = message;
        errorBox.style.display = "block";
    }
}

/** Ελέγχει τη βασική μορφή διεύθυνσης email. */
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

var registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        var username = document.getElementById("username").value.trim();
        var email = document.getElementById("email").value.trim();
        var password = document.getElementById("password").value;
        var role = document.querySelector('input[name="role"]:checked');
        var regCode = document.getElementById("reg_code").value.trim();

        if (username === "" || email === "" || password === "" || !role || regCode === "") {
            event.preventDefault();
            showError("Παρακαλώ συμπληρώστε όλα τα πεδία.");
            return;
        }
        if (!/^[a-zA-Z0-9_]{4,50}$/.test(username)) {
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
        }
    });
}

var loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        var email = document.getElementById("email").value.trim();
        var password = document.getElementById("password").value;

        if (email === "" || password === "") {
            event.preventDefault();
            showError("Παρακαλώ συμπληρώστε το email και τον κωδικό πρόσβασης.");
            return;
        }
        if (!isValidEmail(email)) {
            event.preventDefault();
            showError("Παρακαλώ εισάγετε ένα έγκυρο email.");
        }
    });
}

var bookForm = document.getElementById("bookForm");
if (bookForm) {
    bookForm.addEventListener("submit", function (event) {
        var title = document.getElementById("title").value.trim();
        var author = document.getElementById("author").value.trim();
        var isbn = document.getElementById("isbn").value.trim();
        var category = document.getElementById("category").value.trim();
        var year = document.getElementById("publish_year").value.trim();
        var maxYear = new Date().getFullYear() + 1;

        if (title === "" || author === "") {
            event.preventDefault();
            showError("Παρακαλώ συμπληρώστε υποχρεωτικά τον τίτλο και τον συγγραφέα.");
            return;
        }
        if (title.length > 150 || author.length > 100 || category.length > 50) {
            event.preventDefault();
            showError("Κάποιο πεδίο ξεπερνά το επιτρεπτό όριο χαρακτήρων.");
            return;
        }
        if (isbn !== "" && !/^[0-9\-]{8,20}$/.test(isbn)) {
            event.preventDefault();
            showError("Το ISBN πρέπει να περιέχει 8 έως 20 ψηφία ή παύλες.");
            return;
        }
        if (year !== "" && (!/^[0-9]{4}$/.test(year) || parseInt(year, 10) < 1450 || parseInt(year, 10) > maxYear)) {
            event.preventDefault();
            showError("Το έτος έκδοσης πρέπει να είναι 4 ψηφία μεταξύ 1450 και " + maxYear + ".");
        }
    });
}

var confirmForms = document.querySelectorAll(".confirm-form");
for (var j = 0; j < confirmForms.length; j++) {
    confirmForms[j].addEventListener("submit", function (event) {
        var msg = this.getAttribute("data-confirm") || "Είστε βέβαιοι για αυτή την ενέργεια;";
        if (!window.confirm(msg)) {
            event.preventDefault();
        }
    });
}