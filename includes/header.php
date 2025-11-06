<?php
// 1. MUST BE THE FIRST THING: Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Shared header + navbar */ 
// ⚠️ SUGGESTION: REMOVE THIS LINE IF db_connect.php IS NOT NEEDED BY THE HEADER
// Including it here opens a DB connection on every page load, which is inefficient.
// include __DIR__ . '/db_connect.php'; 
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CraftConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Martel:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/CraftConnect_PHP/assets/css/style.css" />
</head>
<body>
<header class="header">
    <div class="container nav">
        <a class="brand" href="/index.php">
            <div class="logo">क</div><span>CraftConnect</span>
        </a>
        <nav class="navlinks">
            <a href="/CraftConnect_PHP/map/store_locator.php">Find Local Stores</a>
            <a href="/CraftConnect_PHP/about.php">About</a>
            <a href="/CraftConnect_PHP/contact.php">Contact</a>
            
            <?php if (!empty($_SESSION['logged_in'])): ?>
                
                <?php 
                // 🔑 THE FIX: Safely retrieve the role. If 'user_role' isn't set, 
                // default to a value ('guest') that won't match 'seller' or 'buyer'.
                $userRole = $_SESSION['user_role'] ?? 'guest'; 
                ?>

                <?php if ($userRole === 'seller'): ?>
                    <a class="nav-link" href="/CraftConnect_PHP/seller/products_manage.php">Manage Products</a>
                    <a class="nav-link" href="/CraftConnect_PHP/seller/profile_manage.php">Profile</a>
                
                <?php elseif ($userRole === 'buyer'): ?>
                    <a href="/CraftConnect_PHP/buyer/browse.php">Shop</a>
                    <a class="btn secondary" href="/CraftConnect_PHP/buyer/cart.php">Cart <span class="cart-bubble" style="margin-left:.4rem"></span></a>
                
                <?php endif; ?>
                
                <a class="btn" href="/CraftConnect_PHP/auth/logout.php">Logout</a>

            <?php else: ?>
                <a class="btn secondary" href="/CraftConnect_PHP/auth/login.php">Login</a>
                <a class="btn" href="/CraftConnect_PHP/auth/register.php">Sign Up</a>
            <?php endif; ?>
            
        </nav>
    </div>
</header>
<main class="container">