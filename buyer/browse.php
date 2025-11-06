<?php 
// Ensure session is started if not already done in header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__.'/../includes/db_connect.php';
include __DIR__.'/../includes/header.php';

$products = [];
$error = '';

// --- FETCH ALL PRODUCTS ---
if ($manager) {
    $dbName = "craftconnect";
    $collection = "products";

    // Build the query and filters (Placeholder logic, fetching all for now)
    $mongoQuery = [];
    
    // --- Future Filtering Logic (Passive Setup) ---
    // If you add filtering later, you would build $mongoQuery here based on $_GET
    $search = $_GET['search'] ?? '';
    $categoryFilter = $_GET['category'] ?? '';

    if (!empty($categoryFilter)) {
        // Find products where category exactly matches the filter
        $mongoQuery['category'] = $categoryFilter;
    }
    if (!empty($search)) {
        // Simple text search on name or description (requires MongoDB Text Index)
        $mongoQuery['$or'] = [
            ['name' => new MongoDB\BSON\Regex($search, 'i')], // case-insensitive regex
            ['description' => new MongoDB\BSON\Regex($search, 'i')]
        ];
    }
    // --- End Future Filtering Logic ---

    $query = new MongoDB\Driver\Query($mongoQuery);
    
    try {
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $products = $cursor->toArray();
    } catch (MongoDB\Driver\Exception\Exception $e) {
        $error = "Could not fetch products: " . $e->getMessage();
    }
} else {
    $error = "Database connection failed.";
}
?>

<section style="margin:2rem 0">
    <h2 class="section-title">Browse Products</h2>
    <p class="section-sub">Use filters to explore by craft, region or price.</p>
    
    <div class="card" style="padding:1rem; margin-bottom:1rem">
      <form method="GET" action="browse.php" class="form-grid two">
        <input class="input" name="search" placeholder="Search… e.g., \"ikat\"" value="<?php echo htmlspecialchars($search); ?>" />
        
        <select class="input" name="category" onchange="this.form.submit()">
          <option value="">All Categories</option>
          <option value="Handloom" <?php echo ($categoryFilter === 'Handloom') ? 'selected' : ''; ?>>Handloom</option>
          <option value="Pottery" <?php echo ($categoryFilter === 'Pottery') ? 'selected' : ''; ?>>Pottery</option>
          <option value="Jewellery" <?php echo ($categoryFilter === 'Jewellery') ? 'selected' : ''; ?>>Jewellery</option>
          <option value="Bamboo" <?php echo ($categoryFilter === 'Bamboo') ? 'selected' : ''; ?>>Bamboo</option>
        </select>
        <button type="submit" style="display:none;" aria-hidden="true"></button>
      </form>
    </div>
    
    <?php if (!empty($error)) echo "<p style='color:red;'>❌ $error</p>"; ?>

    <div class="cards">
        <?php if (empty($products)): ?>
            <p>No products are currently available in the shop matching your criteria.</p>
        <?php else: ?>
            
            <?php foreach ($products as $product): ?>
            
            <?php
                // Safely extract and format data
                $productId = $product->_id->__toString();
                $productName = htmlspecialchars($product->name ?? 'Untitled Product');
                $productPrice = (float)($product->price ?? 0);
                $productRegion = htmlspecialchars($product->region ?? 'Unknown Region');
                $productCategory = htmlspecialchars($product->category ?? 'N/A');
                // Use a placeholder if image_path is empty
                $imagePath = htmlspecialchars($product->image_path ?? '/assets/images/placeholder.jpg');

                // Prepare JSON data for the JavaScript 'Add to cart' button
                $cartData = json_encode([
                    "_id" => $productId,
                    "name" => $productName,
                    "price" => $productPrice
                ]);
            ?>

            <article class="card">
                <img src="<?php echo $imagePath; ?>" alt="<?php echo $productName; ?>" />
                <div class="body">
                    <a class="title" href="/CraftConnect_PHP/buyer/product.php?id=<?php echo $productId; ?>"><?php echo $productName; ?></a>
                    
                    <div class="meta"><?php echo $productRegion; ?> • <?php echo $productCategory; ?></div>
                    
                    <div class="price">₹ <?php echo number_format($productPrice, 2); ?></div>
                    
                    <button class="btn" data-add-to-cart='<?php echo $cartData; ?>'>Add to cart</button>
                </div>
            </article>
            <?php endforeach; ?>
            
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>