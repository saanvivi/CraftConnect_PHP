<?php
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. SAFELY COLLECT ALL FORM INPUTS
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $phone = $_POST["phone"] ?? '';       // <-- NEW
    $role = $_POST["role"] ?? 'buyer';    // <-- NEW: Set a default role if somehow missing
    $address = $_POST["address"] ?? '';   // <-- NEW

    if ($manager) {
        $dbName = "craftconnect";
        $collection = "users";

        // 1️⃣ Check if email exists
        $query = new MongoDB\Driver\Query(["email" => $email]);
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $existingUser = current($cursor->toArray());

        if ($existingUser) {
            // NOTE: This logic should ideally be inside the registration_exists.php file 
            // for displaying the form content. Keeping the redirect for now.
            header("Location: registration_exists.php");
            exit();
        } else {
            // 2️⃣ Insert new user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $bulk = new MongoDB\Driver\BulkWrite();
            
            // 🔑 FIX: INSERT ALL FIELDS INCLUDING ROLE
            $bulk->insert([
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword,
                "phone" => $phone,          // <-- ADDED
                "role" => strtolower($role), // <-- ADDED (Storing lowercase for safety)
                "address" => $address,      // <-- ADDED
                "created_at" => new MongoDB\BSON\UTCDateTime()
            ]);

            $manager->executeBulkWrite("$dbName.$collection", $bulk);
            header("Location: registration_success.php");
            exit();
        }
    } else {
        echo "<p>❌ Database connection failed.</p>";
    }
}
?>

<section style="margin:2rem 0;max-width:640px">
  <h2 class="section-title">Create your account</h2>
  <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
  <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

  <form class="form-grid two" method="POST">
    <div><label class="label">Full name</label><input class="input" name="name" /></div>
    <div><label class="label">Phone</label><input class="input" name="phone" /></div>
    <div><label class="label">Email</label><input class="input" type="email" name="email" /></div>
    <div><label class="label">Password</label><input class="input" type="password" name="password" /></div>
    <div><label class="label">Role</label>
      <select class="input" name="role">
        <option value="buyer">buyer</option>
        <option value="seller">seller</option>
      </select>
    </div>
    <div><label class="label">Address</label><input class="input" name="address" /></div>
    <button class="btn" type="submit">Sign up</button>
  </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>