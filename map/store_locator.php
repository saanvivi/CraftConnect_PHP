<?php include __DIR__.'/../includes/header.php'; ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section style="margin:2rem 0">
  <h2 class="section-title">Find Local Stores</h2>
  <p class="section-sub">Discover artisan stores near you. Click a pin for details.</p>
  <div id="map" style="height:600px;width:100%;border-radius:16px;border:1px solid var(--ring);"></div>
</section>

<script>
document.addEventListener('DOMContentLoaded', async () => {
  console.log("Initializing map...");

  // Step 1 — Initialize map
  const map = L.map('map').setView([20.5937, 78.9629], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);
  console.log("Map initialized ✅");

  // Step 2 — Fetch store data
  try {
    const res = await fetch('/map/fetch_stores.php');
    const stores = await res.json();
    console.log("Fetched stores:", stores);

    stores.forEach(s => {
      const lat = parseFloat(s.latitude);
      const lng = parseFloat(s.longitude);
      if (!isNaN(lat) && !isNaN(lng)) {
        L.marker([lat, lng]).addTo(map)
          .bindPopup(`<strong>${s.store_name}</strong><br>${s.category || ''} • ${s.region || ''}`);
      }
    });
  } catch (err) {
    console.error("Error fetching stores:", err);
  }
});
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
