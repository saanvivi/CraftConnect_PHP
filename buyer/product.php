<?php
// Ensure session is started if not already done
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__.'/../includes/db_connect.php';
include __DIR__.'/../includes/header.php';

$error = '';
$product = null;

// 1. Get Product ID from URL
$productId = $_GET['id'] ?? null;

if (empty($productId) || !is_string($productId)) {
    $error = "Product ID not specified.";
} else {
    // MongoDB requires BSON ID object for querying by _id
    try {
        $bsonId = new MongoDB\BSON\ObjectID($productId);
    } catch (Exception $e) {
        $error = "Invalid product ID format.";
    }
}

// 2. FETCH SINGLE PRODUCT DATA
if ($manager && !$error) {
    $dbName = "craftconnect";
    $collection = "products";

    try {
        $query = new MongoDB\Driver\Query(['_id' => $bsonId]);
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $product = current($cursor->toArray());

        if (!$product) {
            $error = "Product not found.";
        }
    } catch (MongoDB\Driver\Exception\Exception $e) {
        $error = "Database error fetching product: " . $e->getMessage();
    }
}

// Check if product was successfully fetched before proceeding to HTML
if ($product) {
    // Safely format data for display
    $productName = htmlspecialchars($product->name ?? 'Untitled Product');
    $productPrice = (float)($product->price ?? 0);
    $productRegion = htmlspecialchars($product->region ?? 'Unknown Region');
    $productCategory = htmlspecialchars($product->category ?? 'N/A');
    $productDescription = htmlspecialchars($product->description ?? 'No description provided.');
    $imagePath = htmlspecialchars($product->image_path ?? '/assets/images/placeholder.jpg');

    // Prepare JSON data for the JavaScript 'Add to cart' button
    $cartData = json_encode([
        "_id" => $product->_id->__toString(),
        "name" => $productName,
        "price" => $productPrice
    ]);
}
?>

<section style="margin:2rem 0">
    <?php if (!empty($error)): ?>
        <h2 class="section-title" style="color:red;">❌ Error</h2>
        <p><?php echo $error; ?></p>
        <p><a href="browse.php">Go back to Shop</a></p>
    <?php elseif ($product): ?>
        
        <div class="product">
            <div class="media">
                <img src="<?php echo $imagePath; ?>" alt="<?php echo $productName; ?>" />
            </div>

            <div class="details">
                <h1 class="section-title" style="font-size: 2.2rem;"><?php echo $productName; ?></h1>
                
                <p class="section-sub">
                    <span style="font-weight: 600; color: var(--ink);"><?php echo $productRegion; ?></span> • 
                    <?php echo $productCategory; ?>
                </p>

                <div class="description" style="margin-bottom: 2rem;">
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Description</h3>
                    <p style="white-space: pre-wrap; color: var(--muted);"><?php echo $productDescription; ?></p>
                </div>

                <div class="buy">
                    <div class="price" style="font-size: 1.8rem; margin-bottom: 1rem;">
                        Price: <span style="font-weight: 800; color: var(--brand);">₹ <?php echo number_format($productPrice, 2); ?></span>
                    </div>
                    
                    <button class="btn" style="width: 100%; justify-content: center;" data-add-to-cart='<?php echo $cartData; ?>'>
                        🛒 Add to cart
                    </button>
                    
                    <p style="text-align: center; font-size: 0.9rem; color: var(--muted); margin-top: 1rem;">
                        (Stock: <?php echo htmlspecialchars($product->stock ?? 0); ?> available)
                    </p>
                </div>
            </div>
        </div>

    <?php endif; ?>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>