<?php
session_start();
// Security check: Ensure only logged-in sellers can access this page
if (empty($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../auth/login.php");
    exit();
}

include __DIR__.'/../includes/db_connect.php';
include __DIR__.'/../includes/header.php';

$error = $success = '';
$userEmail = $_SESSION['user_email'];

// Initialize variables outside the POST block for the form display on GET/Error
$name = '';
$category = '';
$price = 0.00;
$stock = 0;
$region = '';
$description = '';
$imagePath = null; // Stored path for database


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // --- 1. Collect POST data first ---
    $name = $_POST["name"] ?? '';
    $category = $_POST["category"] ?? '';
    $price = (float)($_POST["price"] ?? 0); 
    $stock = (int)($_POST["stock"] ?? 0);    
    $region = $_POST["region"] ?? '';
    $description = $_POST["description"] ?? '';

    // --- 2. Image Upload Handling (Error sets $error variable) ---
    // ... (Your image upload logic remains the same here) ...
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['product_image']['tmp_name'];
        $fileName = $_FILES['product_image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg'];
        
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadDir = __DIR__ . '/../uploads/products/';
            if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imagePath = '/CraftConnect_PHP/uploads/products/' . $newFileName; 
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
        }
    }  elseif (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    // Show the specific numeric code
    $errorCode = $_FILES['product_image']['error']; 
    $error = "File upload failed with code: " . $errorCode; 
}


    // --- 3. Database Insertion ---
    // Only attempt DB insertion if NO errors occurred during collection/upload
    if ($manager && !$error) { 
        $dbName = "craftconnect";
        $collection = "products";

        $bulk = new MongoDB\Driver\BulkWrite();
        $bulk->insert([
            "seller_email" => $userEmail, 
            "name" => $name,
            "category" => $category,
            "price" => $price,
            "stock" => $stock,
            "region" => $region,
            "image_path" => $imagePath, // Use the path set during upload
            "description" => $description,
            "created_at" => new MongoDB\BSON\UTCDateTime()
        ]);

        try {
            $manager->executeBulkWrite("$dbName.$collection", $bulk);
            $success = "Product added successfully! You can now view it in Manage Products.";
            
            // 🔑 IMPORTANT: Clear variables only on SUCCESSFUL insert
            $name = $category = $price = $stock = $region = $description = '';
            $imagePath = null; 
        } catch (MongoDB\Driver\Exception\Exception $e) {
            $error = "Error adding product to database: " . $e->getMessage();
        }
    } elseif (!$manager) {
        $error = "Database connection failed.";
    }
    // If there was a file or validation error, the variables keep the POST data 
    // and the form displays them to the user.
}
?>
<section style="margin:2rem 0;max-width:800px">
    <h2 class="section-title">Add Product</h2>
    <?php if (!empty($success)) echo "<p style='color:green;'>✅ $success</p>"; ?>
    <?php if (!empty($error)) echo "<p style='color:red;'>❌ $error</p>"; ?>

    <form class="form-grid two" method="POST" enctype="multipart/form-data">
        <div>
            <label class="label">Name</label>
            <input class="input" name="name" value="<?php echo htmlspecialchars($name); ?>" required />
        </div>
        <div>
            <label class="label">Category</label>
            <select class="input" name="category" required>
                <option value="">Select a category</option>
                <option value="Handloom" <?php echo ($category === 'Handloom') ? 'selected' : ''; ?>>Handloom</option>
                <option value="Pottery" <?php echo ($category === 'Pottery') ? 'selected' : ''; ?>>Pottery</option>
                <option value="Jewellery" <?php echo ($category === 'Jewellery') ? 'selected' : ''; ?>>Jewellery</option>
                <option value="Bamboo" <?php echo ($category === 'Bamboo') ? 'selected' : ''; ?>>Bamboo</option>
                </select>
        </div>
        <div>
            <label class="label">Price (₹)</label>
            <input class="input" type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($price); ?>" required />
        </div>
        <div>
            <label class="label">Stock</label>
            <input class="input" type="number" name="stock" min="0" value="<?php echo htmlspecialchars($stock); ?>" required />
        </div>
        <div>
            <label class="label">Region</label>
            <input class="input" name="region" placeholder="e.g., Kutch, Gujarat" value="<?php echo htmlspecialchars($region); ?>" />
        </div>
        <div>
            <label class="label">Product Image</label>
            <input class="input" type="file" name="product_image" accept="image/jpeg,image/png,image/gif" required />
        </div>
        <div style="grid-column:1/-1">
            <label class="label">Description</label>
            <textarea class="input" name="description" rows="6"><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <button class="btn" type="submit">Publish Product</button>
    </form>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>