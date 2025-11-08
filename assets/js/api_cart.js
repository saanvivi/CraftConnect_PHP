// C:\xampp\htdocs\CraftConnect_PHP\assets\js\api_cart.js

const CART_API_URL = '/CraftConnect_PHP/api/cart_handler.php'; 

// --- Utilities ---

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

export function calculateCartTotal(cart) {
    // Calculates total from the fetched cart array
    return cart.reduce((total, item) => total + (item.price * item.qty), 0);
}


// --- API Handlers (CRUD) ---

// Used by browse.php (POST)
export async function addToCart(productId, name, price, qty = 1) {
    try {
        const response = await fetch(CART_API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId, name: name, price: price, qty: qty }),
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.error || `Server failed: Status ${response.status}`);
        }
        showCartNotification(); 
        return true;

    } catch (error) {
        console.error("AJAX Error during addToCart:", error); 
        alert(`❌ Failed to Add to Cart. Server Response:\n\n${error.message}`); 
        return false;
    }
}

// Used by cart.php (GET)
export async function fetchCart() {
    try {
        const response = await fetch(CART_API_URL);
        const data = await response.json();

        if (!response.ok || !data.success) {
            console.error("Fetch Cart failed:", data.error);
            return []; 
        }
        return data.cart || []; 
    } catch (error) {
        console.error("Network Error during fetchCart:", error);
        return [];
    }
}

// Used by cart.php quantity input (POST)
export async function updateCartItem(productId, newQty) {
    try {
        const response = await fetch(CART_API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // Note: We don't send name/price, relying on PHP to use section 3 logic
            body: JSON.stringify({ product_id: productId, qty: newQty }), 
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.error || `Update failed: Status ${response.status}`);
        }
        return true;

    } catch (error) {
        console.error("AJAX Error during updateCartItem:", error);
        alert(`❌ Failed to update quantity: ${error.message}`);
        return false;
    }
}

// Used by cart.php remove button (POST)
export async function removeCartItem(productId) {
    try {
        const response = await fetch(CART_API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // Send qty: 0 to trigger the $pull logic in PHP
            body: JSON.stringify({ product_id: productId, qty: 0 }), 
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.error || `Removal failed: Status ${response.status}`);
        }
        return true;

    } catch (error) {
        console.error("AJAX Error during removeCartItem:", error);
        alert(`❌ Failed to remove item: ${error.message}`);
        return false;
    }
}