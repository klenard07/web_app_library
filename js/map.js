// Έλεγχος ότι υπάρχει το πλαίσιο του χάρτη και έχει φορτωθεί το Leaflet
const mapElement = document.getElementById("libraryMap");

if (mapElement && typeof L !== "undefined") {
    // Συντεταγμένες της Βιβλιοθήκης (Οδός Αμερικής, Ρόδος)
    const lat = 36.449963;
    const lng = 28.223056;
    // Δημιουργία χάρτη με κέντρο τη βιβλιοθήκη και zoom 16
    const map = L.map("libraryMap").setView([lat, lng], 16);
    // Φόρτωση πλακιδίων χάρτη από το OpenStreetMap
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors"
    }).addTo(map);
    // Προσθήκη marker με popup πληροφοριών
    L.marker([lat, lng])
        .addTo(map)
        .bindPopup("<strong>Βιβλιοθήκη</strong><br>Οδός Αμερικής, Ρόδος<br>Τηλ: 22410 00000")
        .openPopup();
}