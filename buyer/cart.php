<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0">
  <h2 class="section-title">Your Cart</h2>
  <table class="table" id="cartTable">
    <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th><th></th></tr></thead>
    <tbody></tbody>
  </table>
  <div style="display:flex;justify-content:flex-end;gap:1rem;margin-top:1rem">
    <strong id="cartTotal" style="font-size:1.2rem"></strong>
    <a class="btn" href="/buyer/checkout.php">Checkout</a>
  </div>
</section>
<script type="module">
  import { getCart, removeFromCart, saveCart, cartTotal } from '/assets/js/script.js';
  const tbody = document.querySelector('#cartTable tbody');
  function render() {
    const cart = getCart();
    tbody.innerHTML = cart.map(i => `
      <tr>
        <td>${i.name}</td>
        <td><input type="number" min="1" value="${i.qty}" style="width:70px" data-qty="${i._id}"/></td>
        <td>₹ ${i.price.toLocaleString('en-IN')}</td>
        <td>₹ ${(i.price*i.qty).toLocaleString('en-IN')}</td>
        <td><button class="btn secondary" data-remove="${i._id}">Remove</button></td>
      </tr>`).join('');
    document.getElementById('cartTotal').textContent = `Total: ₹ ${cartTotal().toLocaleString('en-IN')}`;
  }
  tbody.addEventListener('input', e => {
    if (e.target.matches('[data-qty]')) {
      const id = e.target.getAttribute('data-qty');
      const cart = getCart();
      const it = cart.find(x => x._id === id);
      it.qty = Math.max(1, parseInt(e.target.value || '1', 10));
      saveCart(cart); render();
    }
  });
  tbody.addEventListener('click', e => {
    if (e.target.matches('[data-remove]')) { removeFromCart(e.target.getAttribute('data-remove')); render(); }
  });
  render();
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>