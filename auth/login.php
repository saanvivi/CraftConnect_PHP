<?php
// Start the session at the very beginning
session_start();

include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

$error = '';
$account_exists = true; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    if ($manager) {
        $dbName = "craftconnect";
        $collection = "users";

        // 1️⃣ Find the user by email
        $query = new MongoDB\Driver\Query(["email" => $email]);
        $cursor = $manager->executeQuery("$dbName.$collection", $query);
        $user = current($cursor->toArray());

        if ($user) {
            // 2️⃣ Account exists, now compare hashed passwords
            $hashedPassword = $user->password;

            if (password_verify($password, $hashedPassword)) {
                // Password is correct! Log the user in.
                $_SESSION['logged_in'] = true;
                $_SESSION['user_email'] = $user->email;
                
                // 🔑 THE FIX: Retrieve and safely set the user role.
                $_SESSION['user_role'] = strtolower($user->role ?? 'guest'); 

                // Redirect to the dashboard (ONLY ONE REDIRECT)
                header("Location: /CraftConnect_PHP/index.php"); 
                exit();
            } else {
                // Password does not match
                $error = "Invalid email or password.";
            }
        } else {
            // 3️⃣ Account does not exist
            $account_exists = false;
        }
    } else {
        $error = "Database connection failed.";
    }
}

// HTML Structure for the Login Page
?>

<section style="margin:2rem 0;max-width:400px; padding: 0 1rem;">
    <h2 class="section-title">Log In to Your Account</h2>

    <?php if ($error) : ?>
        <p style='color:red; font-weight: bold;'>❌ <?php echo $error; ?></p>
    <?php endif; ?>

    <?php if (!$account_exists) : ?>
        <div style='background-color: #ffe0e0; border: 1px solid #ff9f9f; padding: 15px; border-radius: 5px; margin-bottom: 15px;'>
            <p style='color: #cc0000; margin-top: 0; font-weight: bold;'>
                Account Not Found.
            </p>
            <p>It looks like there's no account registered with that email. Please sign up first.</p>
            <p><a href="register.php" style="color: blue; text-decoration: underline;">Go to Sign Up Page</a></p>
        </div>
    <?php endif; ?>

    <?php if ($account_exists) : ?>
    <form class="form-grid" method="POST">
        <div><label class="label">Email</label><input class="input" type="email" name="email" required /></div>
        <div><label class="label">Password</label><input class="input" type="password" name="password" required /></div>
        <button class="btn" type="submit">Log In</button>
    </form>
    <p style="margin-top: 1rem;">Don't have an account? <a href="register.php">Sign up here</a>.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<style>
/* existing styles */
.login-container { max-width: 600px; margin: 60px auto; padding: 2rem; background: #fff8f5; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); font-family: 'Poppins', sans-serif; }
.login-container h2 { text-align: center; margin-bottom: 2rem; font-weight: 700; color: #333; }
.form-row { display: flex; align-items: center; margin-bottom: 1.5rem; }
.form-row label { width: 30%; font-weight: 600; color: #555; }
.form-row input { flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #d4d4d4; transition: border-color 0.2s; }
.form-row input:focus { border-color: #b7472a; outline: none; }
.btn-login { display: block; margin: 20px auto; padding: 10px 40px; background: #b7472a; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.2s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.btn-login:hover { background: #a13e24; box-sha


<style>
.login-container {
    max-width: 600px;
    margin: 60px auto;
    padding: 2rem;
    background: #fff8f5;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    font-family: 'Poppins', sans-serif;
}
.login-container h2 {
    text-align: center;
    margin-bottom: 2rem;
    font-weight: 700;
    color: #333;
}
.form-row {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}
.form-row label {
    width: 30%;
    font-weight: 600;
    color: #555;
}
.form-row input {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #d4d4d4;
    transition: border-color 0.2s;
}
.form-row input:focus {
    border-color: #b7472a;
    outline: none;
}
.btn-login {
    display: block;
    margin: 20px auto;
    padding: 10px 40px;
    background: #b7472a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.btn-login:hover {
    background: #a13e24;
    box-shadow: 0 4px 6px rgba(0,0,0,0.15);
}
.error {
    color: #d9534f;
    background-color: #fdd;
    border: 1px solid #d9534f;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-top: 1rem;
}
</style>

