<?php
// C:\xampp\htdocs\CraftConnect_PHP\api\cart_handler.php
// Ensure this is the first line, with NO characters or spaces before it.

ini_set('display_errors', 0); 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING); 

session_start();
header('Content-Type: application/json');

$userEmail = $_SESSION['user_email'] ?? null;
$dbName = "craftconnect";
$collection = "carts";

// --- 1. SECURITY CHECK ---
if (empty($_SESSION['logged_in']) || ($_SESSION['user_role'] ?? 'guest') !== 'buyer' || !$userEmail) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Authentication required for cart access.']);
    exit();
}

include __DIR__ . '/../includes/db_connect.php';

if (!$manager) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database connection failed.']);
    exit();
}

// ====================================================================
// A. HANDLE FETCH (GET REQUEST)
// ====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = new MongoDB\Driver\Query(['user_email' => $userEmail]);
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $cartDocument = current($cursor->toArray());

        $cartItems = (array)($cartDocument->items ?? []);
        
        $cleanItems = array_map(function($item) {
            $itemArray = (array)$item;
            if (isset($itemArray['product_id']) && is_object($itemArray['product_id'])) {
                $itemArray['product_id'] = $itemArray['product_id']->__toString();
            }
            return $itemArray;
        }, $cartItems);

        echo json_encode(['success' => true, 'cart' => $cleanItems]);
    } catch (MongoDB\Driver\Exception\Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database query failed.']);
    }
    exit();
}

// ====================================================================
// B. HANDLE ADD/UPDATE/REMOVE (POST REQUEST)
// ====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $productId = $data['product_id'] ?? null;
    $name = $data['name'] ?? null;
    $price = (float)($data['price'] ?? 0);
    $qty = (int)($data['qty'] ?? 1); 

    if (!$productId) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing product ID.']);
        exit();
    }
    
    try {
        $bsonProductId = new MongoDB\BSON\ObjectID($productId);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid product ID format.']);
        exit();
    }

    $bulk = new MongoDB\Driver\BulkWrite();
    $filter = ['user_email' => $userEmail];
    $updateSuccessful = false;

    if ($qty < 1) {
        // --- 1. REMOVE ITEM ---
        $update = [
            '$pull' => ['items' => ['product_id' => $bsonProductId]],
            '$set' => ['updated_at' => new MongoDB\BSON\UTCDateTime()]
        ];
        $bulk->update($filter, $update, ['multi' => false]);
        $updateSuccessful = true;

    } else if (isset($data['name']) && $qty === 1) {
        // --- 2. ADD ITEM (Initial Add or Add 1 more) ---
        // $inc increments qty if item exists, $setOnInsert ensures item details are set if it's new
        
        $bulk->update(
            // Filter: Match the user's cart AND the item inside the array
            ['user_email' => $userEmail, 'items.product_id' => $bsonProductId],
            [
                '$inc' => ['items.$.qty' => 1], // Increment quantity of existing item
                '$set' => ['updated_at' => new MongoDB\BSON\UTCDateTime()]
            ],
            ['multi' => false, 'upsert' => false] // Do not upsert, we handle non-existent item next
        );
        
        // If the item did NOT exist, perform an $push operation using $addToSet
        $newCartItem = [
            'product_id' => $bsonProductId,
            'name' => $name,
            'price' => $price,
            'qty' => 1
        ];

        $bulk->update(
            ['user_email' => $userEmail, 'items.product_id' => ['$ne' => $bsonProductId]], // Filter where item doesn't exist
            ['$push' => ['items' => $newCartItem], '$set' => ['updated_at' => new MongoDB\BSON\UTCDateTime()]],
            ['upsert' => true] // Upsert the cart document itself
        );

        $updateSuccessful = true;

    } else if (!isset($data['name']) && $qty > 0) {
        // --- 3. UPDATE QUANTITY (Used by cart.php input boxes) ---
        $update = [
            '$set' => [
                'items.$.qty' => $qty,
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]
        ];
        $filter['items.product_id'] = $bsonProductId;
        $bulk->update($filter, $update, ['multi' => false]);
        $updateSuccessful = true;
    }

    if ($updateSuccessful) {
        try {
            $manager->executeBulkWrite("$dbName.$collection", $bulk);
            echo json_encode(['success' => true, 'message' => 'Cart updated successfully.']);
        } catch (MongoDB\Driver\Exception\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Database update failed: ' . $e->getMessage()]);
        }
    } else {
        // Fallback for requests that didn't match any specific update case
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid cart update parameters.']);
    }
    exit();
}