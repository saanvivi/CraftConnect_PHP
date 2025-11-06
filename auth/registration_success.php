<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="container" style="display:flex;justify-content:center;align-items:center;height:80vh;">
  <div style="background:var(--card);border:1px solid var(--ring);border-radius:20px;box-shadow:var(--shadow);padding:3rem 2.5rem;text-align:center;max-width:420px;">
    <h2 style="color:var(--success);margin-bottom:.8rem;font-size:1.8rem;">✅ Registration Successful!</h2>
    <p style="color:var(--muted);margin-bottom:1.6rem;font-size:1.05rem;">Your account has been created successfully.</p>
    <a href="login.php" class="btn">Login →</a>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Successful — CraftConnect</title>
  <link rel="stylesheet" href="../styles.css" />
  <style>
    .success-wrap {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: var(--bg);
    }
    .success-card {
      background: var(--card);
      border: 1px solid var(--ring);
      border-radius: 20px;
      box-shadow: var(--shadow);
      padding: 3rem 2.5rem;
      text-align: center;
      max-width: 420px;
      width: 90%;
    }
    .success-card h2 {
      color: var(--success);
      margin-bottom: 0.8rem;
      font-size: 1.8rem;
    }
    .success-card p {
      color: var(--muted);
      margin-bottom: 1.6rem;
      font-size: 1.05rem;
    }
    .success-card .btn {
      background: var(--brand);
      color: #fff;
      border: none;
      font-weight: 600;
      padding: 0.9rem 1.4rem;
      border-radius: 14px;
      box-shadow: var(--shadow);
      transition: background .2s ease, transform .2s ease;
      text-decoration: none;
    }
    .success-card .btn:hover {
      background: var(--brand-700);
      transform: translateY(-1px);
    }
  </style>
</head>
<body>
  <div class="success-wrap">
    <div class="success-card">
      <h2>Registration Successful!</h2>
      <p>Your CraftConnect account has been created successfully.</p>
      <a href="login.php" class="btn">Go to Login →</a>
    </div>
  </div>
</body>
</html>
