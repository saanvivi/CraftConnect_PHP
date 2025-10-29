<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0;max-width:800px">
  <h2 class="section-title">Add Product</h2>
  <form class="form-grid two">
    <div>
      <label class="label">Name</label>
      <input class="input" />
    </div>
    <div>
      <label class="label">Category</label>
      <select class="input"><option>Handloom</option><option>Pottery</option><option>Jewellery</option><option>Bamboo</option></select>
    </div>
    <div>
      <label class="label">Price (₹)</label>
      <input class="input" type="number" />
    </div>
    <div>
      <label class="label">Stock</label>
      <input class="input" type="number" />
    </div>
    <div>
      <label class="label">Region</label>
      <input class="input" placeholder="e.g., Kutch, Gujarat" />
    </div>
    <div>
      <label class="label">Image URL</label>
      <input class="input" placeholder="https://…" />
    </div>
    <div style="grid-column:1/-1">
      <label class="label">Description</label>
      <textarea class="input" rows="6"></textarea>
    </div>
    <button class="btn" type="submit">Publish</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>