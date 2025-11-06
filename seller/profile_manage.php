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

// --- 1. FETCH CURRENT USER DATA ---
$currentUser = null;
if ($manager) {
    $dbName = "craftconnect";
    $collection = "users";
    
    $query = new MongoDB\Driver\Query(['email' => $userEmail]);
    $cursor = $manager->executeQuery("$dbName.$collection", $query);
    $currentUser = current($cursor->toArray());

    if (!$currentUser) {
        $error = "User profile data not found.";
    }
} else {
    $error = "Database connection failed.";
}


// --- 2. HANDLE FORM SUBMISSION (Update Profile) ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && $currentUser) {
    $newName = $_POST["name"] ?? $currentUser->name;
    $newPhone = $_POST["phone"] ?? $currentUser->phone;
    $newAddress = $_POST["address"] ?? $currentUser->address;

    if ($manager) {
        $bulk = new MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['email' => $userEmail],
            ['$set' => [
                'name' => $newName,
                'phone' => $newPhone,
                'address' => $newAddress,
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]]
        );
        $manager->executeBulkWrite("$dbName.$collection", $bulk);
        $success = "Profile updated successfully!";
        
        // Refresh the local user object to display the new data
        $currentUser->name = $newName;
        $currentUser->phone = $newPhone;
        $currentUser->address = $newAddress;

    } else {
        $error = "Failed to update profile due to database error.";
    }
}
?>

<section style="margin:2rem 0;max-width:640px">
    <h2 class="section-title">Manage Profile</h2>
    <?php if ($success) echo "<p style='color:green;'>✅ $success</p>"; ?>
    <?php if ($error) echo "<p style='color:red;'>❌ $error</p>"; ?>

    <?php if ($currentUser): ?>
    <form class="form-grid two" method="POST">
        <div>
            <label class="label">Full name</label>
            <input class="input" name="name" value="<?php echo htmlspecialchars($currentUser->name ?? ''); ?>" required />
        </div>
        <div>
            <label class="label">Email (Read Only)</label>
            <input class="input" type="email" value="<?php echo htmlspecialchars($currentUser->email ?? ''); ?>" disabled />
        </div>
        <div>
            <label class="label">Phone</label>
            <input class="input" name="phone" value="<?php echo htmlspecialchars($currentUser->phone ?? ''); ?>" />
        </div>
        <div>
            <label class="label">Role</label>
            <input class="input" value="<?php echo htmlspecialchars(ucwords($currentUser->role ?? '')); ?>" disabled />
        </div>
        <div style="grid-column:1/-1">
            <label class="label">Address</label>
            <input class="input" name="address" value="<?php echo htmlspecialchars($currentUser->address ?? ''); ?>" />
        </div>
        
        <button class="btn" type="submit">Update Profile</button>
    </form>
    <?php endif; ?>
</section>

<?php include __DIR__.'/../includes/footer.php'; ?>