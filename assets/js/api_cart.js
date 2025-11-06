// C:\xampp\htdocs\CraftConnect_PHP\assets\js\api_cart.js

const CART_API_URL = '/CraftConnect_PHP/api/cart_handler.php'; 

export function showCartNotification() {
    const notification = document.getElementById('cart-notification');
    if (!notification) return;

    notification.style.opacity = '1';
    notification.style.visibility = 'visible';

    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.visibility = 'hidden';
    }, 3000);
}

export async function addToCart(productId, name, price, qty = 1) {
    try {
        const response = await fetch(CART_API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_id: productId,
                name: name,
                price: price,
                qty: qty,
            }),
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.error || `Server communication failed: Status ${response.status}`);
        }

        console.log('Item added successfully:', data.message);
        showCartNotification(); 
        return true;

    } catch (error) {
        console.error("AJAX Error during addToCart:", error); 
        // This alert is now robust and will fire for any failure
        alert(`❌ Failed to Add to Cart. Server Response:\n\n${error.message}`); 
        return false;
    }
}

// NOTE: Add your fetchCart, updateCartItem, and removeCartItem functions here as well.
// Example placeholder for fetchCart (essential for cart.php)
export async function fetchCart() {
    const CART_API_URL = '/CraftConnect_PHP/api/cart_handler.php'; 

    try {
        // Fetch using GET method (handled by the PHP file)
        const response = await fetch(CART_API_URL);
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.error || "Failed to fetch cart data from server.");
        }
        
        // This returns the array of items
        return data.cart || []; 
    } catch (error) {
        console.error("Fetch Cart Error:", error);
        return [];
    }
}