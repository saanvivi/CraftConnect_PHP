<?php include __DIR__.'/includes/header.php'; ?>
<section class="hero">
  <div class="wrap">
    <div>
      <span class="tag">Shop Local · Wear Local</span>
      <h1>Discover India’s <span style="color:var(--brand)">handloom</span>, <span style="color:var(--accent)">craft</span> and <span style="color:#7c3aed">art</span>, straight from the makers.</h1>
      <p>From Kanchipuram silks and Pochampally ikat to Channapatna toys and Blue Pottery — explore stories woven by artisans across India.</p>
      <div style="display:flex;gap:.8rem;margin-top:1rem">
        <a class="btn" href="/CraftConnect_PHP/buyer/browse.php">Start Shopping</a>
        <a class="btn secondary" href="/CraftConnect_PHP/map/store_locator.php">Find Nearby Stores</a>
      </div>
      <div style="margin-top:1.2rem" class="cat-row">
        <span class="chip">Handloom</span>
        <span class="chip">Ikat</span>
        <span class="chip">Block Print</span>
        <span class="chip">Pottery</span>
        <span class="chip">Jewellery</span>
        <span class="chip">Bamboo & Cane</span>
      </div>
    </div>
    <div class="card">
      <div class="gallery">
        <img src="/CraftConnect_PHP/assets/images/hero1.jpg" alt="Handloom weaving" />
        <img src="/CraftConnect_PHP/assets/images/hero2.jpg" alt="Block-printed fabric" />
        <img src="/CraftConnect_PHP/assets/images/hero3.jpg" alt="Terracotta pottery" />
        <img src="/CraftConnect_PHP/assets/images/hero4.jpg" alt="Channapatna toys" />
      </div>
    </div>
  </div>
</section>

<section style="margin:2rem 0">
  <h2 class="section-title">Featured Crafts</h2>
  <p class="section-sub">Curated pieces from different regions of India.</p>
  <div class="cards">
    <!-- Example static cards (replace via backend) -->
    <article class="card">
      <img src="/CraftConnect_PHP/assets/images/feat1.jpg" alt="Pochampally Ikat Saree" />
      <div class="body">
        <div class="title">Pochampally Ikat Saree</div>
        <div class="meta">Telangana • Handloom</div>
        <div class="price">₹ 4,950</div>
        <button class="btn" data-add-to-cart='{"_id":"demo1","name":"Pochampally Ikat Saree","price":4950}'>Add to cart</button>
      </div>
    </article>
    <article class="card">
      <img src="/CraftConnect_PHP/assets/images/feat2.jpg" alt="Blue Pottery Vase" />
      <div class="body">
        <div class="title">Jaipur Blue Pottery Vase</div>
        <div class="meta">Rajasthan • Pottery</div>
        <div class="price">₹ 1,250</div>
        <button class="btn" data-add-to-cart='{"_id":"demo2","name":"Blue Pottery Vase","price":1250}'>Add to cart</button>
      </div>
    </article>
    <article class="card">
      <img src="/CraftConnect_PHP/assets/images/feat3.jpg" alt="Bamboo Basket" />
      <div class="body">
        <div class="title">Naga Bamboo Basket</div>
        <div class="meta">Nagaland • Bamboo</div>
        <div class="price">₹ 840</div>
        <button class="btn" data-add-to-cart='{"_id":"demo3","name":"Naga Bamboo Basket","price":840}'>Add to cart</button>
      </div>
    </article>
  </div>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>