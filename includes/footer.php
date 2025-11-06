</main>
<footer class="footer">
    <div id="cart-notification" style="
        position: fixed; bottom: 20px; right: 20px; 
        background: var(--success); color: white; 
        padding: 12px 20px; border-radius: 8px; 
        box-shadow: var(--shadow); z-index: 1000;
        opacity: 0; visibility: hidden; transition: opacity 0.5s, visibility 0.5s;
    ">
        🛒 Item Added to Cart!
    </div>
</footer>

<<script type="module">
    import { addToCart } from '/CraftConnect_PHP/assets/js/api_cart.js'; 

    document.addEventListener('click', async (e) => {
        // 1. Check if the element clicked OR a parent element matches the selector
        const btn = e.target.closest('[data-add-to-cart]');
        
        if (btn) {
            e.preventDefault(); 
            
            try {
                // 2. Parse the JSON data safely
                const cartData = JSON.parse(btn.getAttribute('data-add-to-cart'));
                
                // 3. Log before fetch (for debugging)
                console.log("Attempting to send data:", cartData); 
                
                btn.disabled = true; 
                await addToCart(cartData._id, cartData.name, cartData.price);
                btn.disabled = false;
                
            } catch (error) {
                // This catch block will now run if JSON parsing fails
                console.error("Cart Handler Failed (Likely JSON Parse Error or Invalid ID):", error); 
                alert("Internal error. Check console for details.");
                btn.disabled = false;
            }
        }
    });
</script>

</body>
</html>