<?php /* Shared header + navbar */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CraftConnect</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Martel:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>
<header class="header">
  <div class="container nav">
    <a class="brand" href="/index.php">
      <div class="logo">क</div><span>CraftConnect</span>
    </a>
    <nav class="navlinks">
      <a href="/buyer/browse.php">Shop</a>
      <a href="/map/store_locator.php">Find Local Stores</a>
      <a href="/about.php">About</a>
      <a href="/contact.php">Contact</a>
      <a class="btn secondary" href="/auth/login.php">Login</a>
      <a class="btn" href="/auth/register.php">Sign up</a>
      <a class="btn secondary" href="/buyer/cart.php">Cart <span class="cart-bubble" style="margin-left:.4rem"></span></a>
    </nav>
  </div>
</header>
<main class="container">