<?php 
session_start();
// Security Check
if (empty($_SESSION['logged_in']) || ($_SESSION['user_role'] ?? 'guest') !== 'buyer') {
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
            <a class="btn" id="checkoutBtn" href="/CraftConnect_PHP/buyer/checkout.php">Checkout</a>
        </div>
    </div>
    
    <p id="cartEmptyMessage" style="text-align: center; margin-top: 2rem; display: none;">
        Your cart is currently empty. <a href="browse.php">Start shopping!</a>
    </p>
</section>

<script type="module">
    // All necessary exports are now defined in api_cart.js
    import { fetchCart, updateCartItem, removeCartItem, calculateCartTotal } from '/CraftConnect_PHP/assets/js/api_cart.js'; 
    
    const tbody = document.querySelector('#cartTable tbody');
    const cartContainer = document.getElementById('cartContainer');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const cartEmptyMessage = document.getElementById('cartEmptyMessage');

    async function render() {
        const cart = await fetchCart(); 
        const total = calculateCartTotal(cart); 
        
        // Use cartContainer visibility for main display control
        if (cart.length === 0) {
            cartContainer.style.display = 'none';
            cartEmptyMessage.style.display = 'block';
            document.getElementById('cartTotal').textContent = `Total: ₹ 0.00`;
            return;
        }

        let rows = '';
        for (const item of cart) {
            const subtotal = item.price * item.qty;
            rows += `
                <tr>
                    <td style="text-align: left;">${item.name || 'N/A'}</td>
                    <td style="text-align: center;">
                        <input type="number" min="1" max="100" value="${item.qty}" 
                               style="width:70px; text-align: center;" data-qty="${item.product_id}"/>
                    </td>
                    <td style="text-align: right;">₹ ${item.price.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
                    <td style="text-align: right;">₹ ${subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
                    <td style="text-align: center;">
                        <button class="btn-action danger" data-remove="${item.product_id}">Remove</button>
                    </td>
                </tr>`;
        }
        
        tbody.innerHTML = rows;
        document.getElementById('cartTotal').textContent = `Total: ₹ ${total.toLocaleString('en-IN', { minimumFractionDigits: 2 })}`;
        
        // Show cart and hide empty message
        cartContainer.style.display = 'block';
        checkoutBtn.style.display = 'block'; 
        cartEmptyMessage.style.display = 'none';
    }
    
    // Listeners updated to call async functions
    tbody.addEventListener('input', async e => {
        if (e.target.matches('[data-qty]')) {
            const id = e.target.getAttribute('data-qty');
            const newQty = Math.max(1, parseInt(e.target.value || '1', 10));
            
            // Check if quantity changed before hitting the server
            // NOTE: This relies on the database update logic being correct.
            await updateCartItem(id, newQty); 
            render(); 
        }
    });

    tbody.addEventListener('click', async e => {
        if (e.target.matches('[data-remove]')) { 
            const id = e.target.getAttribute('data-remove');
            if (confirm("Are you sure you want to remove this item?")) {
                 await removeCartItem(id); 
                 render();
            }
        }
    });
    
    render();
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>