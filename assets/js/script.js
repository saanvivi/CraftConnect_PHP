/* CraftConnect — vanilla JS helpers (cart + UI) */
const $$ = (sel, ctx = document) => ctx.querySelector(sel);
const $$$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

/* LocalStorage Cart (buyer demo) */
const CART_KEY = 'cc_cart_v1';
export function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch { return []; }
}
export function saveCart(items) { localStorage.setItem(CART_KEY, JSON.stringify(items)); }
export function addToCart(product) {
  const cart = getCart();
  const idx = cart.findIndex(i => i._id === product._id);
  if (idx >= 0) cart[idx].qty += product.qty || 1; else cart.push({ ...product, qty: product.qty || 1 });
  saveCart(cart);
  toast('Added to cart');
  updateCartBubble();
}
export function removeFromCart(id) { saveCart(getCart().filter(i => i._id !== id)); updateCartBubble(); }
export function clearCart() { saveCart([]); updateCartBubble(); }
export function cartTotal() { return getCart().reduce((s, i) => s + i.price * i.qty, 0); }
function updateCartBubble() {
  const n = getCart().reduce((s, i) => s + i.qty, 0);
  const el = $$('.cart-bubble'); if (el) el.textContent = n > 0 ? n : '';
}

/* Simple toast */
function toast(msg) {
  let el = $$('#toast');
  if (!el) {
    el = document.createElement('div');
    el.id = 'toast';
    el.style.cssText = 'position:fixed;bottom:18px;left:50%;transform:translateX(-50%);background:#111;color:#fff;padding:.7rem 1rem;border-radius:10px;box-shadow:0 10px 20px rgba(0,0,0,.2);z-index:99';
    document.body.appendChild(el);
  }
  el.textContent = msg; el.style.opacity = '1';
  setTimeout(() => (el.style.opacity = '0'), 1200);
}

/* On DOM ready: attach data-add-to-cart buttons */
document.addEventListener('DOMContentLoaded', () => {
  updateCartBubble();
  $$$('[data-add-to-cart]').forEach(btn => {
    btn.addEventListener('click', () => {
      const data = JSON.parse(btn.getAttribute('data-add-to-cart'));
      addToCart(data);
    });
  });
});
// Function to show the "Item Added" popup
export function showCartNotification() {
    const notification = document.getElementById('cart-notification');
    if (!notification) return;

    notification.style.opacity = '1';
    notification.style.visibility = 'visible';

    // Hide it after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.visibility = 'hidden';
    }, 3000);
}