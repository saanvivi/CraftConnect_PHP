<?php
session_start();
// Security Check
if (empty($_SESSION['logged_in']) || ($_SESSION['user_role'] ?? 'guest') !== 'buyer') {
    header("Location: ../auth/login.php");
    exit();
}

include __DIR__.'/../includes/db_connect.php';
include __DIR__.'/../includes/header.php';

$userEmail = $_SESSION['user_email'];
$dbName = "craftconnect";
$error = $success = '';
$cart = [];
$cartTotal = 0;

// --- 1. Fetch User Cart and Total ---
if ($manager) {
    try {
        $query = new MongoDB\Driver\Query(['user_email' => $userEmail]);
        $cursor = $manager->executeQuery("$dbName.carts", $query);
        $cartDocument = current($cursor->toArray());
        
        $cart = (array)($cartDocument->items ?? []);

        if (empty($cart)) {
            $error = "Your cart is empty. Please add items before checking out.";
            // Redirect to cart or shop if cart is empty
            if (empty($_POST)) header("Location: cart.php"); 
        } else {
            $cartTotal = array_sum(array_map(fn($item) => $item->price * $item->qty, $cart));
        }

    } catch (MongoDB\Driver\Exception\Exception $e) {
        $error = "Database error fetching cart data.";
    }
} else {
    $error = "Database connection failed.";
}


// --- 2. Process Order Submission (POST) ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($error) && $cart) {
    // Collect form data
    $address = $_POST['address'] ?? '';
    $paymentMethod = $_POST['payment_method'] ?? 'COD'; // Simulate payment method
    
    // Create the order document
    $orderDocument = [
        'user_email' => $userEmail,
        'shipping_address' => $address,
        'payment_method' => $paymentMethod,
        'items' => $cart,
        'total_amount' => $cartTotal,
        'order_status' => 'Pending',
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulkOrders = new MongoDB\Driver\BulkWrite();
    $bulkCarts = new MongoDB\Driver\BulkWrite();

    // 2.1. Insert into Orders Collection (Permanent Record)
    $bulkOrders->insert($orderDocument);

    // 2.2. Clear the Cart Collection (Cleanup)
    $bulkCarts->delete(['user_email' => $userEmail]);

    try {
        $manager->executeBulkWrite("$dbName.orders", $bulkOrders);
        $manager->executeBulkWrite("$dbName.carts", $bulkCarts);

        $success = "Order placed successfully! Total: ₹ " . number_format($cartTotal, 2);
        
        // Redirect to a success page or dashboard
        header("Location: order_success.php?total=" . urlencode(number_format($cartTotal, 2)));
        exit();

    } catch (MongoDB\Driver\Exception\Exception $e) {
        $error = "Order processing failed: " . $e->getMessage();
    }
}
?>
<section style="margin:2rem 0">
    <h2 class="section-title">Finalize Checkout</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>❌ $error</p>"; ?>
    <?php if (!empty($success)) echo "<p style='color:green;'>✅ $success</p>"; ?>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
    
    <div class="product" style="grid-template-columns: 2fr 1fr; gap: 3rem;">
        
        <div class="form-section">
            <h3 style="margin-top: 0;">Shipping & Payment</h3>
            <form method="POST" class="form-grid two">
                <div style="grid-column:1/-1;">
                    <label class="label">Shipping Address</label>
                    <textarea class="input" name="address" rows="4" required placeholder="Enter full address..."></textarea>
                </div>
                
                <div style="grid-column:1/-1;">
                    <label class="label">Payment Method</label>
                    <select class="input" name="payment_method" required>
                        <option value="COD">Cash On Delivery (COD)</option>
                        <option value="UPI" disabled>UPI (Simulated)</option>
                        <option value="Card" disabled>Card / Netbanking (Simulated)</option>
                    </select>
                </div>

                <div style="grid-column:1/-1; margin-top: 1rem;">
                    <button class="btn" type="submit">Place Order Now</button>
                </div>
            </form>
        </div>

        <div class="summary">
            <h3>Order Summary</h3>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($cart as $item): ?>
                <li style="display:flex; justify-content: space-between; margin-bottom: 5px;">
                    <span><?php echo htmlspecialchars($item->name); ?> (x<?php echo $item->qty; ?>)</span>
                    <span>₹ <?php echo number_format($item->price * $item->qty, 2); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <hr style="border-top: 1px dashed var(--ring); margin: 15px 0;">
            <div style="display:flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700;">
                <span>Grand Total:</span>
                <span style="color: var(--brand);">₹ <?php echo number_format($cartTotal, 2); ?></span>
            </div>
        </div>
    </div>
    
    <?php endif; ?>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>