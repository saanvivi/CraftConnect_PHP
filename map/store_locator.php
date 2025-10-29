<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0">
  <h2 class="section-title">Find Local Stores</h2>
  <p class="section-sub">Discover artisan stores near you. Click a pin for details.</p>
  <div id="map" style="height:600px;width:100%;border-radius:16px;border:1px solid var(--ring);"></div>
</section>
<script>
  async function init() {
    try {
      const res = await fetch('/map/fetch_stores.php');
      const stores = await res.json();
      const map = new google.maps.Map(document.getElementById('map'), {
        zoom: 5,
        center: { lat: 20.5937, lng: 78.9629 }, // India
        mapTypeControl: false,
      });
      stores.forEach(s => {
        const pos = { lat: parseFloat(s.latitude), lng: parseFloat(s.longitude) };
        const marker = new google.maps.Marker({ position: pos, map, title: s.store_name });
        const html = `
          <div style="min-width:220px">
            <strong>${s.store_name}</strong><br/>
            <small>${s.category || ''} • ${s.region || ''}</small><br/>
            <div style="margin-top:.4rem">
              <a class="btn" href="/seller/view_store.php?id=${s._id}" style="font-size:.85rem">View Store</a>
            </div>
          </div>`;
        const iw = new google.maps.InfoWindow({ content: html });
        marker.addListener('click', () => iw.open({ anchor: marker, map }));
      });
    } catch (e) { console.error(e); }
  }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= getenv('GOOGLE_MAPS_API_KEY') ?>&callback=init" async defer></script>
<?php include __DIR__.'/../includes/footer.php'; ?>
