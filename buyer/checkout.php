<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0;max-width:820px">
  <h2 class="section-title">Checkout</h2>
  <div class="grid two">
    <form class="form-grid">
      <div>
        <label class="label">Full name</label>
        <input class="input" />
      </div>
      <div>
        <label class="label">Phone</label>
        <input class="input" />
      </div>
      <div>
        <label class="label">Address</label>
        <input class="input" />
      </div>
      <div>
        <label class="label">City</label>
        <input class="input" />
      </div>
      <div>
        <label class="label">State</label>
        <input class="input" />
      </div>
      <div>
        <label class="label">Pincode</label>
        <input class="input" />
      </div>
      <button class="btn" type="submit">Place Order</button>
    </form>
    <div class="card" style="padding:1rem">
      <h3>Order Summary</h3>
      <div id="summary"></div>
      <strong id="total"></strong>
    </div>
  </div>
</section>
<script type="module">
  import { getCart, cartTotal } from '/assets/js/script.js';
  const list = getCart().map(i => `<div style=\"display:flex;justify-content:space-between\"><span>${i.name} × ${i.qty}</span><span>₹ ${(i.price*i.qty).toLocaleString('en-IN')}</span></div>`).join('');
  document.getElementById('summary').innerHTML = list || 'Cart is empty';
  document.getElementById('total').textContent = `Total: ₹ ${cartTotal().toLocaleString('en-IN')}`;
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>