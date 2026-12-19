<?php
// Ρυθμίσεις σελίδας και φόρτωση κοινού header (με CSS του Leaflet)
$basePath = "";
$pageTitle = "Αρχική - Βιβλιοθήκη";
$loadLeaflet = true;
include "includes/header.php";
?>
<main>
    <!-- Κεντρική εικόνα και καλωσόρισμα -->
    <section class="welcome-section">
        <div class="welcome-banner">
            <div class="welcome-box">
                <h1>Ένας ιδανικός χώρος μελέτης και δανεισμού βιβλίων για όλους.</h1>
                <p>
                    Δείτε τον κατάλογο της βιβλιοθήκης, κάντε κράτηση του βιβλίου που
                    θέλετε και χρησιμοποιήστε το αναγνωστήριο για μελέτη.
                </p>

                <div class="welcome-buttons">
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <a class="btn btn-main" href="dashboard.php">Πίνακας Ελέγχου</a>
                    <?php else: ?>
                        <a class="btn btn-main" href="register.php">Εγγραφή Μέλους</a>
                        <a class="btn btn-light" href="login.php">Σύνδεση</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Ενότητα 2: Βασικές παροχές -->
    <section class="features-section">
        <div class="features-grid">
            <div class="feature-box">
                <h2>Δανεισμός Βιβλίων</h2>
                <p>Ελληνική και ξένη βιβλιογραφία</p>
            </div>
            <div class="feature-box">
                <h2>Δωρεάν Εγγραφή</h2>
                <p>Ηλεκτρονική κράτηση αντιτύπων</p>
            </div>
            <div class="feature-box">
                <h2>Αναγνωστήριο &amp; Wi-Fi</h2>
                <p>Ήσυχος χώρος μελέτης Δευτ–Σάββατο</p>
            </div>
        </div>
    </section>
    <!-- Ενότητα 3: Οι Χώροι της Βιβλιοθήκης -->
    <section id="spaces" class="spaces-section">
        <div class="section-inner">
            <h2 class="section-title">Οι Χώροι της Βιβλιοθήκης</h2>

            <div class="spaces-grid">
                <article class="space-card">
                    <div class="space-image">
                        <img src="pictures/library_shelves.jpg" alt="Ράφια της δανειστικής συλλογής βιβλίων">
                    </div>
                    <div class="space-body">
                        <h3>Δανειστική Συλλογή</h3>
                        <p>
                            Πλούσια συλλογή λογοτεχνίας, ιστορίας, επιστημών και εκπαιδευτικών
                            βιβλίων διαθέσιμη για δανεισμό στα εγγεγραμμένα μέλη.
                        </p>
                    </div>
                </article>

                <article class="space-card">
                    <div class="space-image">
                        <img src="pictures/reading_room.jpg" alt="Φωτεινό αναγνωστήριο μελέτης της βιβλιοθήκης">
                    </div>
                    <div class="space-body">
                        <h3>Αναγνωστήριο Μελέτης</h3>
                        <p>
                            Άνετες θέσεις ανάγνωσης με φυσικό φως και δωρεάν ασύρματο διαδίκτυο
                            για φοιτητές, μαθητές και επισκέπτες.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <!-- Ενότητα 4: Ωράριο Λειτουργίας & Χάρτης Τοποθεσίας -->
    <section id="visit" class="visit-section">
        <div class="section-inner">
            <h2 class="section-title">Ωράριο &amp; Τοποθεσία</h2>

            <div class="visit-grid">
                <div class="info-card">
                    <h3>Ωράριο Λειτουργίας</h3>
                    <ul class="hours-list">
                        <li><span>Δευτέρα – Παρασκευή</span><strong>09:00 – 20:00</strong></li>
                        <li><span>Σάββατο</span><strong>09:00 – 14:00</strong></li>
                        <li><span>Κυριακή</span><span>Κλειστά</span></li>
                    </ul>

                    <div class="contact-details">
                        <p><strong>Διεύθυνση:</strong> Οδός Αμερικής, 85100 Ρόδος</p>
                        <p><strong>Τηλέφωνο:</strong> 22410 00000</p>
                    </div>
                </div>

                <div class="map-card">
                    <div id="libraryMap"></div>
                </div>
            </div>
        </div>
    </section>
</main>
<!-- Φόρτωση εξωτερικής βιβλιοθήκης Leaflet.js και αρχείου χάρτη -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/map.js"></script>

<?php include "includes/footer.php"; ?>