<?php
session_start();
// Security Check: Ensure the user is logged in
if (empty($_SESSION['logged_in']) || ($_SESSION['user_role'] ?? 'guest') !== 'buyer') {
    header("Location: ../auth/login.php");
    exit();
}

include __DIR__.'/../includes/header.php'; 

// Safely retrieve the total from the URL (already URL-decoded by PHP)
$finalTotal = $_GET['total'] ?? '0.00';

// Generate random order details for a realistic confirmation
$orderId = strtoupper(bin2hex(random_bytes(6))); // Creates a random 12-char ID
$estimatedDeliveryDate = date('F jS, Y', strtotime('+5 days'));
?>

<section style="margin:4rem 0; text-align: center;">
    <div style="
        background: #f9fdf9; 
        border: 2px solid var(--success); 
        border-radius: 12px; 
        padding: 30px; 
        max-width: 600px; 
        margin: 0 auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    ">
        <h1 class="section-title" style="color: var(--success); font-size: 2.5rem; margin-bottom: 0.5rem;">
            Order Placed Successfully!
        </h1>
        <p class="section-sub" style="font-size: 1.1rem; color: var(--muted);">
            Thank you for supporting our artisans.
        </p>

        <hr style="border-top: 1px dashed var(--ring); margin: 20px 0;">

        <div style="text-align: left; line-height: 1.8;">
            <p style="font-size: 1.1rem;">
                <strong>Order ID:</strong> <span style="font-family: monospace; font-weight: 700; color: var(--ink);"><?php echo $orderId; ?></span>
            </p>
            <p style="font-size: 1.1rem;">
                <strong>Order Total:</strong> <span style="font-weight: 800; color: var(--brand);">₹ <?php echo htmlspecialchars($finalTotal); ?></span>
            </p>
            <p style="font-size: 1.1rem;">
                <strong>Payment:</strong> Confirmed (COD/Pending)
            </p>
            <p style="font-size: 1.1rem; color: #0f766e;">
                <strong>Estimated Delivery:</strong> <?php echo $estimatedDeliveryDate; ?>
            </p>
        </div>

        <div style="margin-top: 30px;">
            <a class="btn" href="/CraftConnect_PHP/index.php">Continue Shopping</a>
        </div>
    </div>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>