<?php 
session_start();
// Security Check (same as before)
if (empty($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../auth/login.php"); 
    exit();
}

include __DIR__.'/../includes/header.php'; 
?>
<section style="margin:2rem 0">
    <h2 class="section-title">Your Cart</h2>
    
    <div id="cartContainer">
        <table class="table" id="cartTable">
            <thead>
                <tr>
                    <th style="text-align: left;">Item</th>
                    <th style="width: 150px; text-align: center;">Quantity</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Subtotal</th>
                    <th style="width: 100px;"></th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
        
        <div style="display:flex;justify-content:flex-end;gap:1rem;margin-top:1.5rem">
            <strong id="cartTotal" style="font-size:1.2rem; align-self: flex-end;"></strong>
            <a class="btn" id="checkoutBtn" href="/buyer/checkout.php">Checkout</a>
        </div>
    </div>
    
    <p id="cartEmptyMessage" style="text-align: center; margin-top: 2rem; display: none;">
        Your cart is currently empty. <a href="browse.php">Start shopping!</a>
    </p>
</section>

<script type="module">
    // IMPORTANT: These functions must be updated to use AJAX!
    import { fetchCart, updateCartItem, removeCartItem, calculateCartTotal } from '/assets/js/api_cart.js'; 
    
    const tbody = document.querySelector('#cartTable tbody');
    const cartContainer = document.getElementById('cartContainer');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const cartEmptyMessage = document.getElementById('cartEmptyMessage');

    async function render() {
    // 🔑 FIX: Await the server response (using the function defined in api_cart.js)
        const cart = await fetchCart(); 
        const total = calculateCartTotal(cart); // Assuming calculateCartTotal is also imported
        const empty = cart.length === 0;
        
        if (!cart || cart.length === 0) {
            cartContainer.style.display = 'none';
            cartEmptyMessage.style.display = 'block';
            return;
        }

        let total = 0;
        
        tbody.innerHTML = cart.map(i => {
            const subtotal = i.price * i.qty;
            total += subtotal;
            
            return `
                <tr>
                    <td style="text-align: left;">${i.name}</td>
                    <td style="text-align: center;">
                        <input type="number" min="1" max="100" value="${i.qty}" 
                               style="width:70px; text-align: center;" data-qty="${i.product_id}"/>
                    </td>
                    <td style="text-align: right;">₹ ${i.price.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
                    <td style="text-align: right;">₹ ${subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
                    <td style="text-align: center;">
                        <button class="btn-action danger" data-remove="${i.product_id}">Remove</button>
                    </td>
                </tr>`;
        }).join('');
        
        document.getElementById('cartTotal').textContent = `Total: ₹ ${total.toLocaleString('en-IN', { minimumFractionDigits: 2 })}`;
        cartContainer.style.display = 'block';
        cartEmptyMessage.style.display = 'none';
    }
    
    // Listeners updated to call async functions
    tbody.addEventListener('input', async e => {
        if (e.target.matches('[data-qty]')) {
            const id = e.target.getAttribute('data-qty');
            const newQty = Math.max(1, parseInt(e.target.value || '1', 10));
            
            // Send update to server
            await updateCartItem(id, newQty); 
            render(); // Re-render after server update
        }
    });

    tbody.addEventListener('click', async e => {
        if (e.target.matches('[data-remove]')) { 
            const id = e.target.getAttribute('data-remove');
            // Send removal request to server
            await removeCartItem(id); 
            render(); // Re-render after server update
        }
    });
    
render();
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>