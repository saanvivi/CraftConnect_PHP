<?php 
session_start();
// Security check
if (empty($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../auth/login.php");
    exit();
}

include __DIR__.'/../includes/db_connect.php';
include __DIR__.'/../includes/header.php';

// 🔑 FIX 1: Initialize $error and $products
$error = ''; 
$userEmail = $_SESSION['user_email'];
$products = []; 

// --- FETCH SELLER'S PRODUCTS ---
if ($manager) {
    $dbName = "craftconnect";
    $collection = "products";

    // Query products belonging to the current seller
    $query = new MongoDB\Driver\Query(['seller_email' => $userEmail]);
    try {
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $products = $cursor->toArray();
    } catch (MongoDB\Driver\Exception\Exception $e) {
        // Handle potential query errors
        $error = "Could not fetch products: " . $e->getMessage();
    }
} else {
    $error = "Database connection failed.";
}
?>

<section style="margin:2rem 0">
    <h2 class="section-title">Manage Products</h2>
    
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="add_product.php" class="btn-add-product">➕ Add New Product</a>
    </div>
    
    <?php if (!empty($error)) echo "<p style='color:red;'>❌ $error</p>"; ?>
    
    <?php if (empty($products)): ?>
        <p>You currently have no products listed. Click "Add New Product" to get started!</p>
    <?php else: ?>

    <table class="table">
        <colgroup>
            <col style="width: 10%;"> 
            <col style="width: 35%;">
            <col style="width: 15%;">
            <col style="width: 10%;">
            <col style="width: 10%;">
            <col style="width: 20%;">
        </colgroup>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td>
                    <?php if (!empty($product->image_path)): ?>
                        <img src="<?php echo htmlspecialchars($product->image_path); ?>" 
                             alt="<?php echo htmlspecialchars($product->name ?? ''); ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td style="font-weight: 600;">
                    <?php echo htmlspecialchars($product->name ?? 'N/A'); ?>
                </td>
                <td><?php echo htmlspecialchars($product->category ?? 'N/A'); ?></td>
                <td>₹ <?php echo number_format($product->price ?? 0, 2); ?></td> 
                <td><?php echo htmlspecialchars($product->stock ?? 0); ?></td>
                <td class="table-actions">
                    <a href="edit_product.php?id=<?php echo $product->_id; ?>" class="btn-action secondary">Edit</a>
                    <form method="POST" action="delete_product.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo $product->_id; ?>">
                        <button class="btn-action danger" type="submit" onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>