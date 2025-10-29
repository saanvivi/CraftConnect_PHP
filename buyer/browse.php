<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0">
  <h2 class="section-title">Browse Products</h2>
  <p class="section-sub">Use filters to explore by craft, region or price.</p>
  <div class="card" style="padding:1rem; margin-bottom:1rem">
    <div class="grid two">
      <input class="input" placeholder="Search… e.g., \"ikat\"" />
      <select class="input">
        <option>All Categories</option><option>Handloom</option><option>Pottery</option><option>Jewellery</option><option>Bamboo</option>
      </select>
    </div>
  </div>
  <div class="cards">
    <!-- Placeholder listing; backend will loop products here. -->
    <article class="card">
      <img src="/assets/images/feat1.jpg" alt="Craft" />
      <div class="body">
        <a class="title" href="/buyer/product.php?id=demo1">Pochampally Ikat Saree</a>
        <div class="meta">Telangana • Handloom</div>
        <div class="price">₹ 4,950</div>
        <button class="btn" data-add-to-cart='{"_id":"demo1","name":"Pochampally Ikat Saree","price":4950}'>Add to cart</button>
      </div>
    </article>
    <article class="card">
      <img src="/assets/images/feat2.jpg" alt="Craft" />
      <div class="body">
        <a class="title" href="/buyer/product.php?id=demo2">Blue Pottery Vase</a>
        <div class="meta">Rajasthan • Pottery</div>
        <div class="price">₹ 1,250</div>
        <button class="btn" data-add-to-cart='{"_id":"demo2","name":"Blue Pottery Vase","price":1250}'>Add to cart</button>
      </div>
    </article>
  </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>