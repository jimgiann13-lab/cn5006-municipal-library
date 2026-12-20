document.addEventListener("DOMContentLoaded", function () {
    const mapElement = document.getElementById("library-map");
    if (!mapElement) return;

    // Συντεταγμένες στο κέντρο του Άμστερνταμ (Prins Hendrikkade / Warmoesstraat)
    const libraryCoords = [52.3756, 4.8972];

    const map = L.map("library-map").setView(libraryCoords, 16);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors"
    }).addTo(map);

    L.marker(libraryCoords)
        .addTo(map)
        .bindPopup("<strong>Δημοτική Βιβλιοθήκη Άμστερνταμ</strong><br>Prins Hendrikkade 60, Amsterdam<br>Δευ–Παρ: 09:00 – 20:00")
        .openPopup();
});